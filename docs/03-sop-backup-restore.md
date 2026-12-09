# 03 — SOP Backup dan Restore

Memenuhi butir Indeks KAMI: **5.20, 5.27**. Pemilik: Anggota 5.

## Yang dibackup (5.27)

| Data | Cara | Frekuensi | Lokasi | Simpan |
|---|---|---|---|---|
| Database `portal` | `mysqldump --single-transaction`, gzip, AES-256 | Harian 02:15 | `/var/backups/portal/portal_<tanggal>.sql.gz.enc` | 14 hari |
| Berkas CV | `tar` dari `storage/app/private`, AES-256 | Harian 02:15 | `/var/backups/portal/portal_files_<tanggal>.tar.gz.enc` | 14 hari |
| Konfigurasi server (`/etc/nginx`, `/etc/portal`, `.env`) | Salin manual tiap ada perubahan | Saat berubah | Di luar server `[ISI lokasi]` | 2 versi terakhir |
| Kunci backup (`/etc/portal/backup.key`) dan `APP_KEY` | Salinan di luar server | Sekali, ulangi bila diganti | `[ISI: pengelola password tim]` | Selama proyek |

Skrip: `scripts/backup.sh`. Jadwal: `/etc/cron.d/portal-maintenance` (dipasang `setup-server.sh`).

## Salinan di luar server (wajib)

Backup yang hanya ada di server yang sama hilang bersama server. Minimal seminggu sekali, salin berkas `.enc` terbaru ke lokasi lain `[ISI: laptop Anggota 5 / drive tim / server kedua]`, mis. `scp portal_2026-xx-xx*.enc user@tujuan:/path/`. Catat tanggal penyalinan di tabel bawah.

## Prosedur restore

Kondisi: data rusak/hilang, server baru, atau pemulihan setelah insiden.
1. Pastikan penyebab sudah ditangani (lihat `04-sop-insiden.md`) supaya data tidak rusak lagi.
2. Verifikasi berkas: `sha256sum -c portal_<tanggal>.sql.gz.enc.sha256`.
3. Pulihkan DB ke database kosong:
   `openssl enc -d -aes-256-cbc -pbkdf2 -pass file:/etc/portal/backup.key -in portal_<tanggal>.sql.gz.enc | gunzip | mariadb portal`
4. Pulihkan CV: `openssl enc -d ... -in portal_files_<tanggal>.tar.gz.enc | tar -xz -C /var/www/portal/storage/app/private`
5. Jalankan aplikasi, uji login, buka satu lowongan, unduh satu CV.
6. Catat pemulihan di `audit_logs`/catatan insiden: waktu, backup yang dipakai, data yang hilang (selisih antara waktu backup dan kejadian).

Target (usulan, sesuaikan): kehilangan data maksimal 24 jam, pemulihan selesai dalam 4 jam.

## Uji restore berkala

`scripts/restore-test.sh` jalan otomatis tanggal 1 tiap bulan 04:00: memulihkan backup terbaru ke database sementara, membandingkan jumlah tabel dengan DB hidup, lalu menulis hasil ke `/var/log/portal-restore-test.log`. Satu kali uji manual penuh (langkah 1–5 di server cadangan atau lokal) dilakukan sebelum presentasi akhir. Baris log tersebut adalah bukti untuk 5.20.

## Catatan pelaksanaan

| Tanggal | Jenis (rutin/uji restore/salinan luar) | Hasil | Oleh |
|---|---|---|---|
| `[ISI]` | | | |
