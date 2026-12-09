# 05 — Pengelolaan Perubahan, Konfigurasi, dan Rilis

Memenuhi butir Indeks KAMI: **5.7, 5.8, 5.9, 6.3, 6.4, 6.5, 6.26, 6.27, 6.28, 6.29, 6.32**.
Pemilik: Anggota 5.

## Alur perubahan kode (5.7, 6.28, 6.29)

1. Branch dari `develop`: `feature/<modul>-<hal>`. Tidak ada commit langsung ke `main` atau `develop`.
2. Buka pull request memakai template (`.github/pull_request_template.md`). CI harus hijau (`composer audit`, sintaks, test, pemindai rahasia).
3. **Minimal satu reviewer** dari anggota lain; reviewer mengisi daftar periksa keamanan di PR. Penulis tidak boleh menyetujui PR sendiri.
4. Merge ke `develop` → staging diperbarui. Merge `develop` ke `main` hanya setelah uji di staging dan dilakukan oleh Anggota 5.
5. Pengaturan repo (screenshot sebagai bukti 6.29): branch protection untuk `main` dan `develop` (wajib PR, wajib review, wajib CI lolos, tanpa force-push); akses tulis hanya untuk 5 anggota; 2FA GitHub aktif untuk semua.

## Prinsip secure coding tim (6.26)

1. Otorisasi di server pada setiap aksi: cek role **dan** kepemilikan data (Policy/Gate). Menyembunyikan tombol bukan otorisasi.
2. Query hanya lewat Eloquent/query builder dengan binding; tidak ada penggabungan string ke SQL.
3. Validasi semua input memakai Form Request: tipe, panjang, daftar nilai yang diizinkan. Gunakan whitelist, bukan blacklist.
4. Output di-escape (`{{ }}`); HTML bebas dari pengguna dilarang, atau disaring pustaka sanitasi.
5. Semua form pengubah data dengan CSRF token; tidak ada perubahan data lewat GET.
6. Upload: whitelist ekstensi (`pdf`), cek MIME sebenarnya, batas 5 MB, nama acak, simpan di luar webroot, scan ClamAV sebelum status `clean`, unduh lewat controller berotorisasi.
7. Mass assignment: `$fillable` eksplisit; `role` dan `status` tidak pernah diisi dari request pengguna.
8. Pesan error ke pengguna generik (tidak membedakan "email tidak ada" dan "password salah"); detail masuk log.
9. Rahasia hanya di `.env`/variabel lingkungan; tidak di kode, tidak di repo.
10. Aksi sensitif menulis ke `audit_logs`; data pribadi tidak ditulis ke log aplikasi.

## Perencanaan pengembangan (6.27)

Sebelum membuat fitur baru, penulis menuliskan di issue: data apa yang diproses, siapa yang boleh mengakses, apa penyalahgunaan yang mungkin (satu-dua kalimat). Temuan pentest sebelumnya (`07-template-pentest.md`) ditinjau sebelum merencanakan iterasi berikutnya.

## Konfigurasi standar (6.3, 6.4, 6.5, 8.x)

Baseline konfigurasi server adalah isi repo ini: `scripts/setup-server.sh`, `nginx/*.conf`, `fail2ban/jail.local`, `sql/02_grants.sql`, `.env.production.example`. Perubahan konfigurasi di server **harus** dicerminkan ke berkas repo lewat PR; konfigurasi yang hanya ada di server dianggap penyimpangan.

Tinjau ulang konfigurasi (6.5) tiap dua minggu: jalankan `sudo lynis audit system` dan bandingkan skornya dengan hasil sebelumnya; jalankan `nginx -T | diff - <salinan-baseline>` untuk melihat perubahan; cek `ufw status`, `fail2ban-client status`, `apt list --upgradable`. Simpan keluarannya di `docs/bukti/<tanggal>/`.

## Lingkungan pengembangan dan uji (6.32)

Lokal (dev): data dummy saja, tidak pernah menyalin data produksi. Staging: server terpisah dari produksi, mengikuti baseline yang sama, `APP_DEBUG=false`, akses staging dibatasi (HTTP basic auth atau daftar IP) agar tidak diindeks mesin pencari. Produksi: hanya Anggota 5 yang punya akses SSH.

## Rilis ke produksi (5.9)

1. Pastikan `develop` → `main` sudah lolos CI dan diuji di staging.
2. Backup manual: `sudo /opt/portal/backup.sh`.
3. Di server: `git pull` di `/var/www/portal`; `composer install --no-dev --optimize-autoloader`; `php artisan migrate --force` memakai akun `portal_migrate`; `php artisan config:cache route:cache view:cache`.
4. Smoke test: login tiap role, buka lowongan, unggah CV uji.
5. Perbarui inventaris aset (`01-aset-klasifikasi-akses.md`) jika ada aset/data baru, dan isi log di bawah.
6. Jika gagal: `git checkout <tag-sebelumnya>`, pulihkan DB dari backup langkah 2 bila migrasi sudah jalan.

## Log perubahan

| Tanggal | Versi/tag | Perubahan | Oleh | Backup sebelum rilis |
|---|---|---|---|---|
| `[ISI]` | | | | |
