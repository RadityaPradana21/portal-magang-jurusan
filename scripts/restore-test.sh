#!/usr/bin/env bash
# Uji restore: pulihkan backup DB terbaru ke database sementara, bandingkan dengan DB hidup,
# tulis hasilnya ke log sebagai bukti (butir 5.20, 5.27). Dijalankan sebagai root (socket MariaDB).
set -euo pipefail

DB="${DB:-portal}"
TESTDB="${TESTDB:-portal_restore_test}"
BACKUP_DIR="${BACKUP_DIR:-/var/backups/portal}"
KEYFILE="${KEYFILE:-/etc/portal/backup.key}"
LOG="${LOG:-/var/log/portal-restore-test.log}"

latest="$(ls -1t "$BACKUP_DIR/${DB}"_2*.sql.gz.enc 2>/dev/null | head -1 || true)"
[[ -n "$latest" ]] || { echo "Tidak ada backup di $BACKUP_DIR" >&2; exit 1; }

note() { echo "$(date -Is) $*" | tee -a "$LOG"; }

( cd "$BACKUP_DIR" && sha256sum -c "$(basename "$latest").sha256" >/dev/null ) \
  || { note "GAGAL checksum: $latest"; exit 1; }

mariadb -e "DROP DATABASE IF EXISTS \`$TESTDB\`; CREATE DATABASE \`$TESTDB\` CHARACTER SET utf8mb4;"
trap 'mariadb -e "DROP DATABASE IF EXISTS \`$TESTDB\`"' EXIT

openssl enc -d -aes-256-cbc -pbkdf2 -pass "file:$KEYFILE" -in "$latest" | gunzip | mariadb "$TESTDB"

count() { mariadb -N -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='$1'"; }
live="$(count "$DB")"; restored="$(count "$TESTDB")"
if [[ "$live" == "$restored" && "$restored" -gt 0 ]]; then
  note "OK restore-test $(basename "$latest"): $restored tabel dipulihkan (DB hidup: $live)"
else
  note "GAGAL restore-test $(basename "$latest"): dipulihkan=$restored, DB hidup=$live"
  exit 1
fi
