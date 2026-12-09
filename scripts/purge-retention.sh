#!/usr/bin/env bash
# Hapus baris log yang melewati masa retensi (butir 5.5, 5.6, 5.17). Angka retensi adalah
# USULAN di docs/02-retensi-penghapusan.md; ubah di sini kalau tim menyepakati angka lain.
#
# /etc/portal/maint.cnf -> [client] user=portal_maint  password=...   (hak 600)
set -euo pipefail

CNF="${CNF:-/etc/portal/maint.cnf}"
DB="${DB:-portal}"
LOGIN_DAYS="${LOGIN_DAYS:-90}"
AUDIT_DAYS="${AUDIT_DAYS:-365}"

[[ -r "$CNF" ]] || { echo "$CNF tidak ada." >&2; exit 1; }
q() { mariadb --defaults-extra-file="$CNF" "$DB" -N -e "$1"; }

n1="$(q "DELETE FROM login_attempts WHERE created_at < NOW() - INTERVAL ${LOGIN_DAYS} DAY; SELECT ROW_COUNT();")"
n2="$(q "DELETE FROM audit_logs WHERE created_at < NOW() - INTERVAL ${AUDIT_DAYS} DAY; SELECT ROW_COUNT();")"
logger -t portal-retention "login_attempts dihapus=${n1}; audit_logs dihapus=${n2}"
echo "login_attempts: ${n1} baris, audit_logs: ${n2} baris dihapus."
