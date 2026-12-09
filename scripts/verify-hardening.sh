#!/usr/bin/env bash
# Pemeriksa baseline hardening: cetak PASS/FAIL/WARN per butir Indeks KAMI.
# Jalankan di server sebagai root:   sudo ./verify-hardening.sh portal.contoh.ac.id
# Opsional: OUT=/path/hasil.txt untuk menyimpan salinan keluaran sebagai bukti.
# Skrip ini HANYA membaca; tidak mengubah konfigurasi apa pun.
set -u

DOMAIN="${1:-}"
APP_DIR="${APP_DIR:-/var/www/portal}"
BACKUP_DIR="${BACKUP_DIR:-/var/backups/portal}"
pass=0; fail=0; warn=0

if [[ -n "${OUT:-}" ]]; then exec > >(tee "$OUT") 2>&1; fi

ok()   { printf 'PASS  %-8s %s\n' "$1" "$2"; pass=$((pass+1)); }
bad()  { printf 'FAIL  %-8s %s\n' "$1" "$2"; fail=$((fail+1)); }
wrn()  { printf 'WARN  %-8s %s\n' "$1" "$2"; warn=$((warn+1)); }
have() { command -v "$1" >/dev/null 2>&1; }

echo "== Pemeriksaan hardening $(date -Is) host=$(hostname) =="

# --- SSH (6.16, 6.19)
if have sshd; then
  s="$(sshd -T 2>/dev/null)"
  grep -qi '^permitrootlogin no' <<<"$s"        && ok 6.16 "SSH: login root dimatikan"        || bad 6.16 "SSH: PermitRootLogin bukan 'no'"
  grep -qi '^passwordauthentication no' <<<"$s" && ok 6.16 "SSH: login password dimatikan"    || bad 6.16 "SSH: PasswordAuthentication masih aktif"
  tries="$(awk 'tolower($1)=="maxauthtries"{print $2}' <<<"$s")"
  [[ -n "$tries" && "$tries" -le 4 ]]           && ok 6.16 "SSH: MaxAuthTries=$tries"         || bad 6.16 "SSH: MaxAuthTries=${tries:-?} (>4)"
else wrn 6.16 "sshd tidak ditemukan"; fi

# --- Firewall (6.1, 6.19)
if have ufw; then
  u="$(ufw status verbose 2>/dev/null)"
  grep -q 'Status: active' <<<"$u"                  && ok 6.19 "ufw aktif"                   || bad 6.19 "ufw tidak aktif"
  grep -q 'deny (incoming)' <<<"$u"                 && ok 6.19 "ufw: default deny incoming"  || bad 6.19 "ufw: default incoming bukan deny"
else wrn 6.19 "ufw tidak terpasang"; fi

# --- Port yang mendengarkan (6.2)
if have ss; then
  extra="$(ss -H -ltn 2>/dev/null | awk '{print $4}' | grep -Ev '^(127\.0\.0\.1|\[::1\]|::1)' | grep -Ev ':(22|80|443)$' || true)"
  [[ -z "$extra" ]] && ok 6.2 "Hanya port 22/80/443 terbuka ke luar" || bad 6.2 "Port tambahan terbuka ke luar: $(tr '\n' ' ' <<<"$extra")"
  ss -H -ltn 2>/dev/null | awk '{print $4}' | grep -Eq '(^|\*|0\.0\.0\.0|\[::\]):3306$' && bad 6.2 "MariaDB/MySQL mendengarkan di semua antarmuka" || ok 6.2 "Database tidak terbuka ke luar"
else wrn 6.2 "ss tidak tersedia"; fi

# --- fail2ban (6.10, 6.17)
if have fail2ban-client; then
  f="$(fail2ban-client status 2>/dev/null)"
  for j in sshd nginx-limit-req; do
    grep -q "$j" <<<"$f" && ok 6.10 "fail2ban jail aktif: $j" || bad 6.10 "fail2ban jail tidak aktif: $j"
  done
else wrn 6.10 "fail2ban tidak terpasang"; fi

# --- Pembaruan, waktu, antimalware (6.20, 6.21, 6.25)
grep -qs 'Unattended-Upgrade "1"' /etc/apt/apt.conf.d/20auto-upgrades && ok 6.20 "unattended-upgrades aktif" || bad 6.20 "unattended-upgrades belum aktif"
if have timedatectl; then
  [[ "$(timedatectl show -p NTPSynchronized --value 2>/dev/null || true)" == "yes" ]] && ok 6.25 "Waktu tersinkron (NTP)" || bad 6.25 "Waktu belum tersinkron"
else wrn 6.25 "timedatectl tidak tersedia"; fi
if have systemctl; then
  systemctl is-active --quiet clamav-daemon 2>/dev/null && ok 6.21 "clamav-daemon berjalan" || bad 6.21 "clamav-daemon tidak berjalan"
  systemctl is-active --quiet clamav-freshclam 2>/dev/null && ok 6.22 "freshclam (pembaruan database) berjalan" || bad 6.22 "freshclam tidak berjalan"
fi

# --- Nginx dan TLS (6.1, 6.3, 6.12)
if have nginx; then
  nginx -t >/dev/null 2>&1 && ok 6.3 "nginx -t lolos" || bad 6.3 "nginx -t gagal"
  t="$(nginx -T 2>/dev/null)"
  grep -q 'ssl_protocols *TLSv1.2 TLSv1.3' <<<"$t" && ok 6.12 "TLS hanya 1.2 dan 1.3" || bad 6.12 "ssl_protocols tidak dibatasi ke 1.2/1.3"
  grep -q 'limit_req_zone' <<<"$t" && ok 6.1 "Rate limit Nginx terkonfigurasi" || bad 6.1 "Rate limit Nginx tidak ditemukan"
else wrn 6.3 "nginx tidak terpasang"; fi

if [[ -n "$DOMAIN" ]] && have curl; then
  h="$(curl -sI --max-time 10 "https://$DOMAIN/" 2>/dev/null)"
  if [[ -z "$h" ]]; then bad 6.12 "https://$DOMAIN tidak dapat diakses"; else
    for hd in strict-transport-security x-content-type-options x-frame-options referrer-policy content-security-policy permissions-policy; do
      grep -qi "^$hd:" <<<"$h" && ok 6.1 "Header ada: $hd" || bad 6.1 "Header hilang: $hd"
    done
    grep -qi '^server: nginx/' <<<"$h" && bad 6.1 "Versi Nginx terlihat di header Server" || ok 6.1 "Versi server disembunyikan"
  fi
  code="$(curl -s -o /dev/null -w '%{http_code}' --max-time 10 "http://$DOMAIN/")"
  [[ "$code" == "301" ]] && ok 6.12 "HTTP dialihkan ke HTTPS (301)" || bad 6.12 "HTTP tidak dialihkan (kode $code)"
  for p in .env .git/config; do
    code="$(curl -s -o /dev/null -w '%{http_code}' --max-time 10 "https://$DOMAIN/$p")"
    [[ "$code" == "404" || "$code" == "403" ]] && ok 6.1 "/$p ditolak ($code)" || bad 6.1 "/$p dapat diakses (kode $code)"
  done
  if have openssl; then
    end="$(echo | openssl s_client -servername "$DOMAIN" -connect "$DOMAIN:443" 2>/dev/null | openssl x509 -noout -enddate 2>/dev/null | cut -d= -f2)"
    if [[ -n "$end" ]]; then
      days=$(( ($(date -d "$end" +%s) - $(date +%s)) / 86400 ))
      [[ $days -gt 14 ]] && ok 6.14 "Sertifikat TLS berlaku $days hari lagi" || bad 6.14 "Sertifikat TLS tinggal $days hari"
    else wrn 6.14 "Tidak bisa membaca sertifikat $DOMAIN"; fi
  fi
else wrn 6.12 "Domain tidak diberikan; pemeriksaan header/HTTPS dilewati"; fi
if have systemctl; then
  systemctl list-timers 2>/dev/null | grep -qi certbot && ok 6.14 "Timer pembaruan sertifikat (certbot) ada" || wrn 6.14 "Timer certbot tidak terlihat; cek pembaruan sertifikat"
fi

# --- Aplikasi (.env) (6.3)
ENVF="$APP_DIR/.env"
if [[ -f "$ENVF" ]]; then
  perm="$(stat -c %a "$ENVF")"
  [[ "${perm: -1}" == "0" ]] && ok 6.3 ".env tidak dapat dibaca 'others' (mode $perm)" || bad 6.3 ".env dapat dibaca 'others' (mode $perm)"
  g() { grep -E "^$1=" "$ENVF" | head -1 | cut -d= -f2-; }
  [[ "$(g APP_DEBUG)" == "false" ]]            && ok 6.3 "APP_DEBUG=false"            || bad 6.3 "APP_DEBUG bukan false"
  [[ "$(g APP_ENV)" == "production" ]]         && ok 6.3 "APP_ENV=production"         || bad 6.3 "APP_ENV bukan production"
  [[ "$(g SESSION_SECURE_COOKIE)" == "true" ]] && ok 6.17 "SESSION_SECURE_COOKIE=true" || bad 6.17 "SESSION_SECURE_COOKIE bukan true"
  [[ "$(g DB_USERNAME)" == "portal_app" ]]     && ok 6.1 "Aplikasi memakai akun DB hak minimum" || bad 6.1 "DB_USERNAME bukan portal_app (root/migrate dipakai?)"
else wrn 6.3 "$ENVF tidak ditemukan (aplikasi belum dideploy?)"; fi

# --- Hak akses database (6.1)
if have mariadb && mariadb -e 'SELECT 1' >/dev/null 2>&1; then
  gr="$(mariadb -N -e "SHOW GRANTS FOR 'portal_app'@'localhost'" 2>/dev/null)"
  if [[ -z "$gr" ]]; then wrn 6.1 "Akun portal_app belum dibuat"; else
    grep -Eqi 'ALL PRIVILEGES|DROP|ALTER|GRANT OPTION' <<<"$gr" && bad 6.1 "portal_app punya hak berlebihan (ALL/DROP/ALTER/GRANT)" || ok 6.1 "portal_app tanpa ALL/DROP/ALTER/GRANT"
    grep -E 'audit_logs' <<<"$gr" | grep -Eqi 'UPDATE|DELETE' && bad 6.9 "portal_app bisa UPDATE/DELETE audit_logs" || ok 6.9 "audit_logs append-only untuk aplikasi"
  fi
else wrn 6.1 "Tidak bisa membaca hak akses DB (jalankan sebagai root di server DB)"; fi

# --- Backup (5.20, 5.27)
if [[ -d "$BACKUP_DIR" ]]; then
  latest="$(ls -1t "$BACKUP_DIR"/*.sql.gz.enc 2>/dev/null | head -1)"
  if [[ -n "$latest" ]]; then
    age=$(( ( $(date +%s) - $(stat -c %Y "$latest") ) / 3600 ))
    [[ $age -le 26 ]] && ok 5.20 "Backup terbaru berumur ${age} jam" || bad 5.20 "Backup terbaru berumur ${age} jam (>26)"
  else bad 5.20 "Tidak ada berkas backup di $BACKUP_DIR"; fi
else bad 5.20 "Folder backup $BACKUP_DIR tidak ada"; fi
if [[ -f /var/log/portal-restore-test.log ]]; then
  last="$(grep ' OK restore-test' /var/log/portal-restore-test.log | tail -1)"
  [[ -n "$last" ]] && ok 5.20 "Uji restore terakhir berhasil: ${last%% *}" || bad 5.20 "Belum ada uji restore yang berhasil"
else wrn 5.20 "Belum ada log uji restore (jalankan restore-test.sh)"; fi
[[ -f /etc/cron.d/portal-maintenance ]] && ok 5.27 "Jadwal backup/retensi ada di cron" || bad 5.27 "/etc/cron.d/portal-maintenance tidak ada"

echo
echo "== Ringkasan: PASS=$pass FAIL=$fail WARN=$warn =="
echo "FAIL harus diperbaiki sebelum status butir ditulis 'Diterapkan'. WARN = belum bisa diperiksa dari sini."
[[ $fail -eq 0 ]]
