
#!/usr/bin/env bash

set -e

if [ -z "$1" ]; then

  echo "Gunakan: ./restore_desa.sh /mnt/backups/nama_file.sql.gz"

  exit 1

fi

gunzip -c "$1" | docker exec -i desa_mysql mysql -uroot -proot_desa_password db_desa

echo "Restore berhasil dari: $1"

