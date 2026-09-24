#!/bin/bash

# Exit immediately if a command exits with a non-zero status
set -e

DOMAIN="nusaerp.com"
EMAIL="admin@nusaerp.com"

echo "=============================================="
echo " NusaERP SSL Certbot Wildcard Automation      "
echo "=============================================="

# 1. Check if running as root
if [ "$EUID" -ne 0 ]; then
  echo "❌ Error: Harap jalankan script ini sebagai root (sudo)."
  exit 1
fi

# 2. Install Certbot
if ! command -v certbot &> /dev/null; then
    echo "⚙️ Installing Certbot..."
    apt-get update
    apt-get install -y certbot python3-certbot-nginx
fi

# 3. Explain DNS-01 Challenge Requirement
echo "----------------------------------------------"
echo " ⚠️ PERHATIAN: Wildcard SSL (*.${DOMAIN}) wajib"
echo " menggunakan verifikasi DNS-01 Challenge."
echo " Anda akan diminta membuat rekaman TXT di DNS."
echo "----------------------------------------------"

# 4. Request Wildcard SSL Certificate
# Menggunakan --manual untuk verifikasi DNS-01 (Dapat diotomatisasi dengan plugin API DNS Cloudflare/Route53)
echo "🚀 Memulai pengajuan sertifikat Let's Encrypt..."
certbot certonly \
    --manual \
    --preferred-challenges=dns \
    --email "$EMAIL" \
    --agree-tos \
    --no-eff-email \
    -d "$DOMAIN" \
    -d "*.$DOMAIN"

# 5. Set Up Automatic Renewal Cron Job
echo "🕒 Menyiapkan cron job perpanjangan otomatis..."
CRON_JOB="0 3 * * * certbot renew --post-hook 'systemctl reload nginx' > /dev/null 2>&1"
(crontab -l 2>/dev/null; echo "$CRON_JOB") | crontab -

echo "=============================================="
echo " ✅ SSL Wildcard Certbot Berhasil Dikonfigurasi!"
echo " Sertifikat disimpan di: /etc/letsencrypt/live/${DOMAIN}/"
echo " Cron job renewal otomatis aktif setiap hari jam 03:00."
echo "=============================================="
