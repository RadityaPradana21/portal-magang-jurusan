# Implementasi Perlindungan CSRF

## Ruang lingkup

Dokumen ini menjelaskan perlindungan Cross-Site Request Forgery (CSRF) pada Portal Magang Jurusan. Pemeriksaan dilakukan terhadap Laravel 12.72.0, definisi route yang tersedia, middleware aplikasi, dan formulir Blade yang ditemukan. Dokumen ini bukan klaim bahwa pengujian CSRF otomatis telah lulus: eksekusi test khusus belum diizinkan karena koneksi MySQL untuk test belum dapat diverifikasi sebagai database terisolasi.

## Cara kerja

Laravel memvalidasi token CSRF untuk request yang mengubah state, seperti `POST`, `PUT`, `PATCH`, dan `DELETE`, pada middleware grup `web`. Browser mengirimkan token bersama request formulir dan sesi pengguna. Server membandingkan token yang diterima dengan token di sesi. Token hilang atau tidak cocok menyebabkan request ditolak dengan HTTP 419 (Page Expired); aksi controller tidak dijalankan.

Pada konteks pemeriksaan sebelumnya, middleware Laravel `VerifyCsrfToken` memiliki daftar `$except` kosong dan `ValidateCsrfToken` adalah middleware yang dipakai sebagai alias/kelas validasi. Pemeriksaan saat ini melihat bahwa route aplikasi dikelompokkan di `web` melalui [bootstrap/app.php](../../bootstrap/app.php), dan tidak ada konfigurasi pengecualian CSRF khusus pada file bootstrap tersebut. File middleware framework yang mendefinisikan perilaku bawaan tidak dapat dibaca ulang pada sesi ini karena pembatasan akses pemeriksaan.

## Cakupan route

Route autentikasi dan route admin, HR, serta mahasiswa terdaftar dalam grup `web`. Route yang mengubah data menggunakan metode HTTP selain GET. Logout hanya didaftarkan sebagai `POST /logout`; pemanggilan menggunakan GET tidak memiliki route dan semestinya menghasilkan HTTP 405.

Route mutasi yang terdaftar saat `php artisan route:list` dijalankan mencakup:

- Autentikasi: `POST /login`, `POST /register`, `POST /logout`.
- Admin: moderasi Mitra/Lowongan, suspensi/aktivasi akun, dan pencatatan review akses.
- HR: pengelolaan Perusahaan/Lowongan dan perubahan status Pelamar.
- Mahasiswa: pengubahan profil, unggah CV, pengajuan/penarikan Lamaran, persetujuan, serta penghapusan akun.

Daftar route lengkap yang terlihat saat verifikasi berjumlah 52 route. Route tidak dibaca sebagai bukti pengujian middleware; test khusus di bawah memeriksa grup middleware dan perilaku token.

## Formulir

Formulir perubahan data menggunakan `@csrf`. Untuk operasi selain POST, formulir memakai spoofing metode Laravel dengan `@method('PUT')`, `@method('PATCH')`, atau `@method('DELETE')` di dalam form POST. Form pencarian GET tidak mengubah data dan tidak memerlukan token CSRF. Form logout di navigasi menggunakan POST dan `@csrf`.

## Test khusus

`tests/Feature/CsrfProtectionTest.php` menyiapkan endpoint probe yang hanya mengembalikan metode request dan tidak membaca atau mengubah database. Test mengganti binding middleware framework dengan subclass test yang mengembalikan `false` dari `runningUnitTests()`. Dengan demikian, kondisi testing Laravel yang biasanya melewati validasi token tidak digunakan untuk test ini. Endpoint probe tetap memakai grup `web` dan middleware CSRF sebenarnya.

Test yang disiapkan memeriksa:

1. POST tanpa token ditolak dengan HTTP 419.
2. POST dengan token sesi yang cocok diproses endpoint probe.
3. PUT, PATCH, dan DELETE tanpa token ditolak.
4. Token yang tidak cocok ditolak.
5. GET `/logout` ditolak dengan HTTP 405.
6. Route yang mengubah state memakai grup `web` dan daftar pengecualian middleware kosong.

### Cara menjalankan

Konfigurasi [phpunit.xml](../../phpunit.xml) saat ini menyetel SQLite in-memory. Karena proyek menetapkan MySQL dan pengujian tidak boleh menggunakan SQLite maupun database utama, jangan menjalankan test sebelum environment test dipastikan menunjuk ke database MySQL khusus yang terisolasi dan `phpunit.xml` tidak memaksa SQLite. Setelah konfigurasi test yang aman tersedia, jalankan:

```powershell
php artisan test --filter=CsrfProtectionTest
```

Jangan gunakan konfigurasi produksi atau database yang berisi data nyata sebagai target pengujian.

### Hasil yang benar-benar dijalankan pada sesi ini

| Pemeriksaan | Hasil |
| --- | --- |
| `php -l tests\Feature\CsrfProtectionTest.php` | Lulus: `No syntax errors detected in tests\Feature\CsrfProtectionTest.php`. |
| `php vendor\bin\phpunit --no-configuration --bootstrap vendor\autoload.php tests\Feature\CsrfProtectionTest.php` | Tidak dijalankan. Permintaan eksekusi ditolak oleh gerbang keamanan karena target MySQL belum dapat diverifikasi aman. |
| `php artisan route:list` | Lulus; menampilkan 52 route, termasuk logout POST dan route mutasi berbasis POST/PUT/PATCH/DELETE. |
| `git diff --check` | Lulus; tidak mengeluarkan pesan. |

Karena PHPUnit belum dijalankan, perilaku runtime middleware dan hasil assertion CSRF belum terverifikasi pada sesi ini. Test autentikasi/modul yang memakai `RefreshDatabase` juga belum dijalankan: konfigurasi PHPUnit yang ada menunjuk ke SQLite, sedangkan database MySQL test terisolasi belum terverifikasi.
