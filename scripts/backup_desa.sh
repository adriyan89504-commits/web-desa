
#!/usr/bin/env bash

set -e

BACKUP_DIR="/mnt/backups"

TIMESTAMP=$(date +"%Y%m%d_%H%M%S")

FILE="$BACKUP_DIR/db_desa_$TIMESTAMP.sql.gz"



docker exec desa_mysql mysqldump -uroot -proot_desa_password db_desa | gzip > "$FILE"

find "$BACKUP_DIR" -type f -name "*.sql.gz" -mtime +7 -delete

echo "Backup selesai: $FILE"

