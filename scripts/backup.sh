#!/usr/bin/env bash
# Backup harian DB + berkas CV, terenkripsi AES-256 (butir 5.20, 5.27).
# Jalan dari /etc/cron.d/portal-maintenance (setup-server.sh). Bisa dijalankan manual.
#
# File rahasia (dibuat manual, hak 600, pemilik root):
#   /etc/portal/backup.cnf   -> [client] user=portal_backup  password=...
#   /etc/portal/backup.key   -> teks acak panjang (openssl rand -base64 48). SIMPAN SALINANNYA
#                               di tempat terpisah dari server; tanpa kunci ini backup tak bisa dibuka.
set -euo pipefail

DB="${DB:-portal}"
BACKUP_DIR="${BACKUP_DIR:-/var/backups/portal}"
STORAGE_DIR="${STORAGE_DIR:-/var/www/portal/storage/app/private}"   # lokasi CV (di luar webroot)
CNF="${CNF:-/etc/portal/backup.cnf}"
KEYFILE="${KEYFILE:-/etc/portal/backup.key}"
KEEP_DAYS="${KEEP_DAYS:-14}"

[[ -r "$CNF" && -r "$KEYFILE" ]] || { echo "Berkas rahasia $CNF / $KEYFILE tidak ada." >&2; exit 1; }

umask 077
mkdir -p "$BACKUP_DIR"
ts="$(date +%F_%H%M%S)"
enc() { openssl enc -aes-256-cbc -pbkdf2 -salt -pass "file:$KEYFILE"; }

db_out="$BACKUP_DIR/${DB}_${ts}.sql.gz.enc"
mysqldump --defaults-extra-file="$CNF" --single-transaction --no-tablespaces "$DB" \
  | gzip -9 | enc > "$db_out"
sha256sum "$db_out" > "$db_out.sha256"

if [[ -d "$STORAGE_DIR" ]]; then
  files_out="$BACKUP_DIR/${DB}_files_${ts}.tar.gz.enc"
  tar -czf - -C "$STORAGE_DIR" . | enc > "$files_out"
  sha256sum "$files_out" > "$files_out.sha256"
fi

# Hapus backup yang lebih tua dari KEEP_DAYS (juga memenuhi aturan retensi backup)
find "$BACKUP_DIR" -type f \( -name "${DB}_*.enc" -o -name "${DB}_*.sha256" \) -mtime +"$KEEP_DAYS" -delete

logger -t portal-backup "OK: $(basename "$db_out")"
echo "Backup selesai: $db_out"
echo "Ingat: salin ke lokasi LAIN (laptop/drive/server kedua). Backup di server yang sama tidak menolong kalau server hilang."
