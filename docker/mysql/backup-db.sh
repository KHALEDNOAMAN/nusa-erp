#!/bin/bash

# Exit immediately if a command exits with a non-zero status
set -e

# Load Laravel environment variables
ENV_FILE="/var/www/project-ERP/.env"
BACKUP_DIR="/var/backups/nusaerp"
DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_FILE="${BACKUP_DIR}/nusaerp_backup_${DATE}.sql.gz"

echo "=============================================="
echo " NusaERP Database Backup Automation           "
echo "=============================================="

# 1. Check if .env file exists
if [ -f "$ENV_FILE" ]; then
    # Load variables from .env
    export $(grep -v '^#' "$ENV_FILE" | xargs)
else
    echo "❌ Error: Berkas environment .env tidak ditemukan di ${ENV_FILE}"
    exit 1
fi

# Set database connection parameters from loaded .env variables
DB_HOST=${DB_HOST:-"127.0.0.1"}
DB_PORT=${DB_PORT:-"3306"}
DB_NAME=${DB_DATABASE:-"nusaerp"}
DB_USER=${DB_USERNAME:-"root"}
DB_PASS=${DB_PASSWORD:-""}

# 2. Create backup directory if not exists
if [ ! -d "$BACKUP_DIR" ]; then
    echo "📁 Creating backup directory at ${BACKUP_DIR}..."
    mkdir -p "$BACKUP_DIR"
    chmod 750 "$BACKUP_DIR"
fi

# 3. Execute mysqldump
echo "📥 Backing up database '${DB_NAME}'..."
if [ -z "$DB_PASS" ]; then
    # Backup without password
    mysqldump -h "$DB_HOST" -P "$DB_PORT" -u "$DB_USER" "$DB_NAME" | gzip > "$BACKUP_FILE"
else
    # Backup with password
    MYSQL_PWD="$DB_PASS" mysqldump -h "$DB_HOST" -P "$DB_PORT" -u "$DB_USER" "$DB_NAME" | gzip > "$BACKUP_FILE"
fi

echo "✅ Backup successfully created at: ${BACKUP_FILE}"

# 4. Clean up old backups (older than 30 days)
echo "🧹 Cleaning up backups older than 30 days..."
find "$BACKUP_DIR" -type f -name "nusaerp_backup_*.sql.gz" -mtime +30 -exec rm {} \;

echo "=============================================="
echo " ✅ Database Backup Operation Completed!"
echo "=============================================="
