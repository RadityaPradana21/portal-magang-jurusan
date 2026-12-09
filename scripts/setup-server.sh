#!/usr/bin/env bash
# Hardening dasar server Portal (Ubuntu 22.04/24.04, VPS baru).
# Pemakaian:  sudo ./scripts/setup-server.sh <domain> <email-certbot> <user-admin>
#   <user-admin> = user non-root yang SUDAH punya SSH key di ~/.ssh/authorized_keys.
#
# PENTING: skrip ini mematikan login password SSH. Jangan tutup sesi SSH yang sedang
# berjalan sebelum kamu berhasil login dari terminal KEDUA memakai key.
set -euo pipefail

DOMAIN="${1:?domain}"
EMAIL="${2:?email}"
ADMIN_USER="${3:?user-admin}"
KIT_DIR="$(cd "$(dirname "$0")/.." && pwd)"

[[ $EUID -eq 0 ]] || { echo "Jalankan dengan sudo/root." >&2; exit 1; }
id "$ADMIN_USER" >/dev/null 2>&1 || { echo "User $ADMIN_USER tidak ada." >&2; exit 1; }
KEYS="$(getent passwd "$ADMIN_USER" | cut -d: -f6)/.ssh/authorized_keys"
[[ -s "$KEYS" ]] || { echo "Tidak ada SSH key di $KEYS. Batal supaya tidak terkunci." >&2; exit 1; }

export DEBIAN_FRONTEND=noninteractive
log() { printf '\n==> %s\n' "$*"; }

log "1/9 Update paket"
apt-get update -qq
apt-get upgrade -y -qq

log "2/9 Pasang paket (6.20 OS terbaru, 6.21 antimalware, 6.25 sinkron waktu)"
apt-get install -y -qq ufw fail2ban unattended-upgrades chrony nginx certbot \
  clamav clamav-daemon mariadb-server \
  php-fpm php-mysql php-xml php-mbstring php-curl php-zip php-bcmath php-intl

log "3/9 Update keamanan otomatis"
cat > /etc/apt/apt.conf.d/20auto-upgrades <<'EOF'
APT::Periodic::Update-Package-Lists "1";
APT::Periodic::Unattended-Upgrade "1";
APT::Periodic::AutocleanInterval "7";
EOF
systemctl enable --now chrony

log "4/9 Firewall (hanya 22, 80, 443)"
ufw default deny incoming
ufw default allow outgoing
ufw limit 22/tcp
ufw allow 80/tcp
ufw allow 443/tcp
ufw --force enable

log "5/9 SSH hardening (6.16)"
cat > /etc/ssh/sshd_config.d/00-portal-hardening.conf <<EOF
PermitRootLogin no
PasswordAuthentication no
KbdInteractiveAuthentication no
PubkeyAuthentication yes
MaxAuthTries 3
LoginGraceTime 30
X11Forwarding no
AllowUsers ${ADMIN_USER}
EOF
sshd -t   # batal otomatis (set -e) kalau konfigurasi salah
systemctl reload ssh 2>/dev/null || systemctl reload sshd

log "6/9 fail2ban"
install -m 644 "$KIT_DIR/fail2ban/jail.local" /etc/fail2ban/jail.local
systemctl enable fail2ban
systemctl restart fail2ban

log "7/9 ClamAV (6.21-6.23)"
systemctl stop clamav-freshclam 2>/dev/null || true
freshclam || echo "freshclam gagal (rate limit?). Coba lagi nanti: sudo freshclam"
systemctl enable --now clamav-freshclam clamav-daemon || true

log "8/9 MariaDB: buang akun anonim & database test"
mariadb <<'SQL'
DELETE FROM mysql.global_priv WHERE User='';
DROP DATABASE IF EXISTS test;
FLUSH PRIVILEGES;
SQL
grep -rqs '^bind-address *= *127.0.0.1' /etc/mysql/ || \
  echo "PERIKSA: pastikan bind-address = 127.0.0.1 di /etc/mysql/mariadb.conf.d/50-server.cnf"

log "9/9 Nginx + sertifikat TLS (6.12, 6.14)"
PHP_SOCK="$(ls /run/php/php*-fpm.sock | head -1)"
install -m 644 "$KIT_DIR/nginx/00-portal-ratelimit.conf" /etc/nginx/conf.d/00-portal-ratelimit.conf
sed "s#__DOMAIN__#${DOMAIN}#g; s#__PHP_SOCK__#${PHP_SOCK}#g" "$KIT_DIR/nginx/portal.conf" \
  > /etc/nginx/sites-available/portal.conf
rm -f /etc/nginx/sites-enabled/default
systemctl stop nginx
certbot certonly --standalone -d "$DOMAIN" -m "$EMAIL" --agree-tos --no-eff-email -n \
  --pre-hook "systemctl stop nginx" --post-hook "systemctl start nginx"
ln -sf /etc/nginx/sites-available/portal.conf /etc/nginx/sites-enabled/portal.conf
nginx -t
systemctl enable --now nginx

# Jadwal backup, uji restore, dan pembersihan retensi
install -d -m 755 /opt/portal
install -m 750 "$KIT_DIR"/scripts/{backup.sh,restore-test.sh,purge-retention.sh,verify-hardening.sh,collect-evidence.sh} /opt/portal/
install -d -m 700 /etc/portal
cat > /etc/cron.d/portal-maintenance <<'EOF'
# m h dom mon dow user command
15 2 * * *  root /opt/portal/backup.sh
30 2 * * *  root /opt/portal/purge-retention.sh
0  4 1 * *  root /opt/portal/restore-test.sh
EOF

log "SELESAI. Yang masih harus kamu kerjakan manual:"
cat <<EOF
  1. Dari terminal BARU, tes login SSH memakai key sebelum menutup sesi ini.
  2. Jalankan sql/01_schema.sql lalu sql/02_grants.sql (password sudah diganti).
  3. Buat /etc/portal/backup.cnf, /etc/portal/maint.cnf, /etc/portal/backup.key
     (lihat README bagian "File rahasia").
  4. Deploy aplikasi ke /var/www/portal, lalu isi .env dari .env.production.example.
  5. Cek: curl -I https://${DOMAIN}   dan   fail2ban-client status
EOF
