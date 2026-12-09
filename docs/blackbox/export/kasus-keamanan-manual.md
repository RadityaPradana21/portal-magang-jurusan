# Kasus Keamanan: Otomatisasi dan Pemeriksaan Manual

Dokumen ini mencatat cakupan Fase 6 berdasarkan route dan modul yang tersedia saat pemeriksaan.

## Pemeriksaan otomatis lokal

| Kasus | Cakupan |
|---|---|
| TC-SEC-OTO (route mahasiswa yang ada) | Tes memastikan seluruh route `mahasiswa/*` memakai `auth` dan `role:mahasiswa`; akses dengan role lain mendapat 403 umum. |
| TC-SEC-VAL-02, TC-SEC-SER-03 | Tes pada pencarian mahasiswa memeriksa parameter array dan input SQL-like; route pencarian publik `/lowongan` belum tersedia. |
| TC-SEC-VAL-03 sampai TC-SEC-VAL-05 | Tes memeriksa escaping nama mahasiswa serta judul/deskripsi ketika ditampilkan pada halaman detail yang ada. Route tulis HR/profil bernama yang dimaksud kasus belum tersedia. |
| TC-SEC-UPL-01 sampai TC-SEC-UPL-03 | Tes unggah menolak ekstensi ganda dan berkas PHP/EXE. |
| TC-SEC-UPL-05 | Tes fase mahasiswa memeriksa URL langsung `/storage/cv/`; file CV disimpan di `storage/app/private`. |
| TC-SEC-SER-01, TC-SEC-SER-02 | Tes memeriksa halaman 404 generik untuk alamat tidak tersedia. |
| TC-SEC-SER-04 | Tes memeriksa tampilan 419 generik; simulasi penghapusan cookie tetap memerlukan pemeriksaan browser. |
| Penanganan error | Tes memeriksa respons 403, 404, 419, 429, dan 500 tanpa detail framework/path. |
| Audit dan mass assignment | Tes memeriksa penyamaran field personal, ketiadaan IP/UA pada log, serta penolakan mass assignment `role`/`status`. |

## Pemeriksaan manual atau lingkungan khusus

| Kasus | Alasan |
|---|---|
| TC-SEC-SSN-01 | Tombol Back dan cache halaman harus diverifikasi pada browser sesudah logout. Route logout saat ini belum tersedia. |
| TC-SEC-SSN-03 | Perlu menunggu durasi idle nyata pada sesi browser. Route login belum tersedia. |
| TC-SEC-SSN-04 | Memerlukan dua tab/browser dan pengiriman form setelah logout; route logout belum tersedia. |
| TC-SEC-UPL-04 | Pemindaian EICAR hanya dijalankan pada staging terisolasi dengan ClamAV aktif. |
| TC-SEC-SER-04 | Penghapusan cookie dan pengiriman form dengan CSRF kedaluwarsa perlu diuji di browser; template 419 diuji otomatis. |
| A-20 (di asumsi.md) | Pembatasan laju Nginx hanya dapat diuji terhadap konfigurasi dan layanan staging. `nginx/portal.conf` saat ini tidak memuat aturan rate limit. |

## Belum dapat diuji karena implementasi belum tersedia

Kasus berikut tidak dianggap lulus atau sebagai tes manual yang sudah dilakukan:

- TC-SEC-AUT-01 sampai TC-SEC-AUT-05: route autentikasi/2FA dan rate limiter aplikasi belum tersedia.
- TC-SEC-OTO-01 sampai TC-SEC-OTO-07: route modul Admin/HR, aksi HR, dan unduh CV oleh HR belum tersedia.
- TC-SEC-VAL-01, TC-SEC-VAL-06, TC-SEC-VAL-07: route login dan form Lowongan HR belum tersedia.
- TC-SEC-SSN-02: route terlindungi mengarah ke nama route `login`, tetapi route login belum terdaftar.
- TC-SEC-VAL-02 dan TC-SEC-SER-03 untuk URL publik `/lowongan`: halaman pencarian publik belum tersedia; pengujian otomatis hanya mencakup route pencarian mahasiswa.
- TC-SEC-VAL-03 sampai TC-SEC-VAL-05 untuk alur simpan HR/profil yang disebut persis dalam kasus: form/route penulisannya belum tersedia.

## Kondisi deployment yang tidak tersedia

`nginx/portal.conf` berada dalam keadaan untracked pada worktree dan tidak diubah. Berkas `.env.production.example` tidak ditemukan. Kedua hal ini menghambat verifikasi baseline konfigurasi produksi/staging.

## Penyimpangan implementasi dari asumsi

| Asumsi | Temuan |
|---|---|
| A-02, A-05 | Route autentikasi, pembatasan login, dan 2FA belum tersedia. |
| A-03 | `.env.example` masih menentukan `SESSION_LIFETIME=120` dan fallback `config/session.php` masih 120 menit. Nilai konfigurasi runtime lokal yang diperiksa adalah 30 menit. Perubahan template/fallback ditahan karena izin untuk mengubah konfigurasi sesi tidak diberikan. |
| A-04 | Belum ada route HR atau halaman menunggu verifikasi. |
| A-17 | Route lowongan publik `/lowongan` belum tersedia; daftar lowongan yang ada berada di dalam modul mahasiswa. |
| A-18 | Route mahasiswa memiliki middleware `auth` dan `role:mahasiswa`; route bernama `login` belum terdaftar sehingga redirect tamu ke login belum terintegrasi. |
| A-20 | Konfigurasi Nginx yang tersedia tidak membatasi laju permintaan. |
| A-14, A-23 | Route daftar pelamar HR dan unduh CV oleh HR belum tersedia sehingga penyamaran dan pola nama unduhan tidak dapat diperiksa. |
