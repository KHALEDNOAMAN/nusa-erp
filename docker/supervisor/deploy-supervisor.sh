#!/bin/bash

# Exit immediately if a command exits with a non-zero status
set -e

# Define variables
SOURCE_CONF="./docker/supervisor/nusaerp-worker.conf"
TARGET_CONF="/etc/supervisor/conf.d/nusaerp-worker.conf"
LOG_DIR="/var/www/project-ERP/storage/logs"
LOG_FILE="${LOG_DIR}/worker.log"

echo "=============================================="
echo " NusaERP Supervisor Deployment Script         "
echo "=============================================="

# 1. Check if running as root
if [ "$EUID" -ne 0 ]; then
  echo "❌ Error: Harap jalankan script ini sebagai root (sudo)."
  exit 1
fi

# 2. Check if supervisor is installed
if ! command -v supervisorctl &> /dev/null; then
    echo "⚙️ Installing Supervisor..."
    apt-get update
    apt-get install -y supervisor
fi

# 3. Create log directory & file if not exists
if [ ! -d "$LOG_DIR" ]; then
    echo "📁 Creating log directory..."
    mkdir -p "$LOG_DIR"
fi

if [ ! -f "$LOG_FILE" ]; then
    echo "📄 Creating log file..."
    touch "$LOG_FILE"
fi

# Set ownership of the logs to www-data (the user running Laravel and Queue worker)
chown -R www-data:www-data "$LOG_DIR"
chmod -R 775 "$LOG_DIR"

# 4. Copy configuration file to supervisor folder
if [ -f "$SOURCE_CONF" ]; then
    echo "📝 Copying Supervisor config to target folder..."
    cp "$SOURCE_CONF" "$TARGET_CONF"
else
    echo "❌ Error: Berkas konfigurasi sumber ${SOURCE_CONF} tidak ditemukan."
    exit 1
fi

# 5. Enable and start Supervisor service
echo "🔄 Enabling Supervisor system service on boot..."
systemctl enable supervisor

# 6. Reread and update supervisor
echo "🔄 Reloading Supervisor configurations..."
supervisorctl reread
supervisorctl update

# 7. Check worker status
echo "📊 Checking NusaERP worker status..."
supervisorctl status nusaerp-worker:*

echo "=============================================="
echo " ✅ Supervisor Worker Berhasil Dideploy!"
echo " Log file aktif di: ${LOG_FILE}"
echo "=============================================="
