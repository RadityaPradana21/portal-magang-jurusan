#!/usr/bin/env bash
# Kumpulkan keluaran konfigurasi sebagai bukti Indeks KAMI ke folder bertanggal.
#   sudo ./collect-evidence.sh portal.contoh.ac.id
# Hasil: ./docs/bukti/<tanggal>/ (atau EVIDENCE_ROOT). TIDAK ada rahasia yang disalin:
# .env hanya dibaca untuk kunci yang aman; hash password DB dibuang.
set -u

DOMAIN="${1:-}"
APP_DIR="${APP_DIR:-/var/www/portal}"
BACKUP_DIR="${BACKUP_DIR:-/var/backups/portal}"
ROOT="${EVIDENCE_ROOT:-./docs/bukti}"
DIR="$ROOT/$(date +%F)"
umask 077
mkdir -p "$DIR"

have() { command -v "$1" >/dev/null 2>&1; }
# run <berkas> <perintah...> : simpan keluaran; jika perintah tidak ada, tulis catatan
run() {
  local f="$DIR/$1"; shift
  { echo "# $(date -Is)  \$ $*"; if have "$1"; then "$@" 2>&1; else echo "(perintah '$1' tidak tersedia)"; fi; } > "$f"
}

run 01-os.txt           bash -c 'lsb_release -ds; uname -a; uptime'
run 02-ssh.txt          bash -c "sshd -T | grep -Ei '^(permitrootlogin|passwordauthentication|kbdinteractiveauthentication|maxauthtries|allowusers|x11forwarding)'"
run 03-ufw.txt          ufw status verbose
run 04-listening.txt    ss -ltn
run 05-fail2ban.txt     bash -c 'fail2ban-client status; fail2ban-client status sshd; fail2ban-client status nginx-limit-req'
run 06-updates.txt      bash -c 'cat /etc/apt/apt.conf.d/20auto-upgrades; systemctl is-active unattended-upgrades; apt list --upgradable 2>/dev/null | head -20'
run 07-waktu.txt        timedatectl
run 08-antimalware.txt  bash -c 'clamscan --version; systemctl is-active clamav-daemon clamav-freshclam; ls -l /var/lib/clamav/*.c*d 2>/dev/null'
run 09-nginx-config.txt nginx -T
run 10-nginx-test.txt   nginx -t
run 11-timer-sertifikat.txt bash -c 'systemctl list-timers | grep -i certbot; certbot certificates'

if [[ -n "$DOMAIN" ]]; then
  run 12-header-https.txt curl -sI "https://$DOMAIN/"
  run 13-redirect-http.txt curl -sI "http://$DOMAIN/"
  run 14-berkas-sensitif.txt bash -c "for p in .env .git/config; do printf '%s -> ' \"\$p\"; curl -s -o /dev/null -w '%{http_code}\n' https://$DOMAIN/\$p; done"
  { echo "# $(date -Is)"; echo | openssl s_client -servername "$DOMAIN" -connect "$DOMAIN:443" 2>/dev/null | openssl x509 -noout -subject -issuer -dates; } > "$DIR/15-sertifikat.txt" 2>&1
fi

# Hak akses DB: buang hash password
{
  echo "# $(date -Is)  SHOW GRANTS (hash password dibuang)"
  for u in portal_app portal_migrate portal_backup portal_maint; do
    mariadb -N -e "SHOW GRANTS FOR '$u'@'localhost'" 2>&1 | sed -E "s/ IDENTIFIED BY (PASSWORD )?'[^']*'//"
  done
} > "$DIR/16-db-grants.txt"

# Aplikasi: hanya izin berkas dan nilai kunci yang aman, tanpa isi rahasia
{
  echo "# $(date -Is)  .env (hanya kunci aman)"
  if [[ -f "$APP_DIR/.env" ]]; then
    stat -c '%A %U:%G %n' "$APP_DIR/.env"
    grep -E '^(APP_ENV|APP_DEBUG|SESSION_LIFETIME|SESSION_SECURE_COOKIE|SESSION_HTTP_ONLY|SESSION_SAME_SITE|LOG_LEVEL|DB_USERNAME)=' "$APP_DIR/.env"
  else echo "(.env tidak ditemukan di $APP_DIR)"; fi
} > "$DIR/17-env-aman.txt"

# Backup dan restore
{
  echo "# $(date -Is)"; ls -l "$BACKUP_DIR" 2>&1 | tail -15
  echo "--- restore-test.log (10 baris terakhir)"; tail -10 /var/log/portal-restore-test.log 2>&1
  echo "--- cron"; cat /etc/cron.d/portal-maintenance 2>&1
} > "$DIR/18-backup-restore.txt"

# Retensi: umur data tertua (butir 5.6)
{
  echo "# $(date -Is)  umur data tertua"
  mariadb portal -e "SELECT 'login_attempts' t, MIN(created_at) tertua FROM login_attempts UNION ALL SELECT 'audit_logs', MIN(created_at) FROM audit_logs" 2>&1
} > "$DIR/19-retensi.txt"

if have lynis; then lynis audit system --quiet --no-colors > "$DIR/20-lynis.txt" 2>&1; else echo "(lynis belum terpasang: sudo apt install lynis)" > "$DIR/20-lynis.txt"; fi

cat > "$DIR/INDEX.txt" <<'EOF'
Berkas -> butir Indeks KAMI
01-os            6.20, 5.1 (inventaris)       10-nginx-test   6.3
02-ssh           6.16                         11-timer-sert   6.14
03-ufw           6.1, 6.19                    12-header-https 6.1, 6.12
04-listening     6.2                          13-redirect     6.12
05-fail2ban      6.10, 6.17                   14-berkas-sens  6.1
06-updates       6.20                         15-sertifikat   6.12, 6.14
07-waktu         6.25                         16-db-grants    6.1, 5.16, 6.9
08-antimalware   6.21, 6.22                   17-env-aman     6.3, 6.17
09-nginx-config  6.1, 6.3, 6.12               18-backup       5.20, 5.27
19-retensi       5.5, 5.6                     20-lynis        6.5, 6.6
Catatan: berkas ini berisi detail konfigurasi server. Simpan di repo PRIVAT atau drive tim, jangan dipublikasikan.
EOF
chmod -R go-rwx "$DIR"
echo "Bukti tersimpan di: $DIR"
ls -1 "$DIR"
