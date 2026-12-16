# Audit Keamanan OWASP Top 10:2025

## Ringkasan

Audit dan hardening ini mencakup kode Laravel, konfigurasi, route, dependensi terkunci, dan pengujian yang dapat dijalankan tanpa menyentuh database aplikasi. Tidak ada skema atau data database yang diubah. Tidak ada dependensi yang diperbarui.

| Kategori | Status | Ringkasan |
|---|---|---|
| A01 Broken Access Control | PARTIAL | Kelompok route memakai middleware role; otorisasi kepemilikan diperiksa melalui policy. Route penyajian disk lokal dinonaktifkan. Tes akses berbasis database belum dijalankan. |
| A02 Security Misconfiguration | PARTIAL | Header keamanan, konfigurasi cookie produksi, dan pengabaian berkas environment ditambahkan. Konfigurasi server produksi belum tersedia untuk diperiksa. |
| A03 Software Supply Chain Failures | PARTIAL | `composer audit` menemukan 41 advisory pada 9 package, termasuk 3 HIGH. Package belum diperbarui. |
| A04 Cryptographic Failures | PARTIAL | Password memakai hashing Laravel; field profil sensitif dienkripsi. TLS, `APP_KEY`, dan konfigurasi deployment belum diverifikasi. |
| A05 Injection | PARTIAL | Validasi Form Request, query builder, dan output Blade ter-escape digunakan. Pemeriksaan statis tidak menemukan raw output Blade atau query mentah dinamis; tes penuh belum berjalan. |
| A06 Insecure Design | PARTIAL | Policy dan validasi server membatasi perubahan status serta akses data. Alur bisnis belum diverifikasi melalui keseluruhan suite. |
| A07 Authentication Failures | PARTIAL | Login memeriksa status dan role dari database, memakai rate limit, pesan generik, serta regenerasi session. Suite autentikasi berbasis database belum dijalankan. |
| A08 Software or Data Integrity Failures | PARTIAL | CV divalidasi, diberi nama acak, disimpan privat, dan ditolak jika scanner bukan `CLEAN`. Ketersediaan ClamAV di deployment dan tes database belum diverifikasi. |
| A09 Security Logging & Alerting Failures | PARTIAL | Aktivitas autentikasi dan administratif dicatat serta field sensitif disamarkan. Retensi, alerting, dan tata kelola metadata log belum diverifikasi. |
| A10 Mishandling of Exceptional Conditions | PARTIAL | Header keamanan juga diterapkan pada response exception. Baru response 404 yang diuji; konfigurasi error produksi dan status lain belum diuji menyeluruh. |

Status PARTIAL berarti kontrol telah ditemukan atau ditambahkan, tetapi belum ada bukti yang cukup untuk menyatakan kategori selesai. Audit ini bukan jaminan bahwa aplikasi aman sepenuhnya.

## A01 — Broken Access Control

**Risiko:** akses langsung ke route role lain, IDOR pada Lamaran/CV, atau penyajian berkas privat melalui route filesystem.

**Implementasi dan bukti:**
- Route Admin, HR, dan Mahasiswa terdaftar dalam kelompok `auth` dan `role` masing-masing. Route HR juga mewajibkan status perusahaan terverifikasi, dengan pengecualian route dashboard/profil yang memang diperlukan untuk proses verifikasi.
- `ApplicationPolicy` memeriksa pemilik Lamaran untuk Mahasiswa dan perusahaan pemilik Lowongan untuk HR. Pengunduhan CV HR mensyaratkan CV milik pelamar, berstatus `clean`, dan belum dihapus.
- Disk `local` menggunakan root `storage/app/private`. Opsi `serve` dinonaktifkan agar Laravel tidak mendaftarkan endpoint serving/upload bertanda tangan untuk disk privat. Tidak ditemukan pemanggilan aplikasi untuk URL temporer disk lokal.
- `SecurityHeadersTest` memastikan route `storage.local` dan `storage.local.upload` tidak tersedia serta path `/storage/cv/...` menghasilkan 404.
- `route:list -vv` menunjukkan middleware `web`, `private.no-cache`, `auth`, dan role pada route privat. Jumlah route yang diperiksa: Admin 14, HR 16, Mahasiswa 15.

**File terdampak:** `config/filesystems.php`, `bootstrap/app.php`, `app/Policies/ApplicationPolicy.php`, `app/Http/Controllers/Hr/HrController.php`, `tests/Feature/SecurityHeadersTest.php`.

**Risiko tersisa:** tes akses silang dan IDOR yang memakai database belum dijalankan karena koneksi MySQL uji terisolasi belum dikonfirmasi.

## A02 — Security Misconfiguration

**Risiko:** header browser tidak cukup ketat, cookie produksi tidak aman, atau file internal ikut disajikan web server.

**Implementasi dan bukti:**
- Middleware menambahkan `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, dan `Permissions-Policy`. CSP diterapkan hanya pada `production`; HSTS hanya pada request HTTPS.
- Callback exception memasang header yang sama pada response error, termasuk 404.
- Cookie session default menjadi `Secure` ketika `APP_ENV=production`, tanpa mengubah default development.
- `.gitignore` mengabaikan `.env.*` sambil tetap mengizinkan `.env.example`.
- Simulasi konfigurasi production dengan `APP_ENV=production` dan `APP_DEBUG=false` menghasilkan `app.debug=false`, `session.secure=true`, dan `filesystems.disks.local.serve=false`.

**File terdampak:** `.gitignore`, `app/Http/Middleware/SecurityHeaders.php`, `bootstrap/app.php`, `config/session.php`, `config/filesystems.php`, `tests/Feature/SecurityHeadersTest.php`.

**Risiko tersisa:** konfigurasi reverse proxy/web server produksi tidak tersedia. Deployment wajib menggunakan `public/` sebagai document root, memblokir dotfile, mengaktifkan HTTPS, dan mengatur trusted proxy dengan benar. `APP_DEBUG` pada deployment harus ditetapkan `false`; nilai lokal pada `.env.example` ditujukan untuk development. CORS tidak ditemukan sebagai konfigurasi aktif dalam cakupan pemeriksaan.

## A03 — Software Supply Chain Failures

**Risiko:** kode rentan dalam dependency terkunci.

**Hasil pemeriksaan:**
- Perintah `composer audit --no-interaction` gagal dengan status 1 dan melaporkan **41 advisory pada 9 package: 3 HIGH, 32 MEDIUM, 6 LOW**.
- Advisory HIGH yang teridentifikasi:
  - `laravel/framework` `v12.72.0`, CVE-2026-142610: validasi numerik dapat menghabiskan sumber daya melalui eksponen ekstrem; audit menyatakan versi terdampak `<12.74.0`.
  - `laravel/framework` `v12.72.0`, CVE-2026-142612: denial of service melalui body JSON yang dibuat khusus; audit menyatakan versi terdampak `<12.74.0`.
  - `symfony/http-kernel` `v7.4.23`, CVE-2026-133743: header forwarded yang tidak tepercaya dapat mengubah URL `asset()` dan `absolute_url()`; audit menyatakan versi 7.4 terdampak `<7.4.24`.
- Advisory juga mencakup `guzzlehttp/guzzle`, `guzzlehttp/psr7`, `laravel/pint`, `league/commonmark`, `nesbot/carbon`, `symfony/mailer`, dan `symfony/routing`.

**File terdampak:** `composer.lock` (hasil audit; tidak diubah).

**Risiko tersisa:** dependency belum diperbarui sesuai batasan tugas. Jangan deploy sebelum versi perbaikan dalam major version yang kompatibel ditinjau dan dipasang, lalu seluruh suite regresi dijalankan. Composer juga melaporkan versi Composer yang digunakan sudah usang.

## A04 — Cryptographic Failures

**Risiko:** password atau data profil sensitif tersimpan tanpa perlindungan, atau transport/cookie produksi tidak aman.

**Kontrol yang diperiksa:** model `User` memakai cast `hashed` untuk password dan tidak memasukkan `role`/`status` ke `$fillable`. Field NIM dan telepon profil memakai cast enkripsi. Session Secure diaktifkan secara default pada production; HSTS hanya dikirim melalui HTTPS.

**File terkait:** `app/Models/User.php`, `app/Models/StudentProfile.php`, `config/session.php`, `app/Http/Middleware/SecurityHeaders.php`.

**Risiko tersisa:** nilai `APP_KEY`, sertifikat/TLS, terminasi HTTPS, rotasi kunci, dan cookie pada lingkungan deployment tidak diperiksa. Variabel `SESSION_SECURE_COOKIE` eksplisit dapat mengganti default production.

## A05 — Injection

**Risiko:** SQL injection, XSS, atau input yang diproses tanpa validasi.

**Kontrol dan bukti:** query aplikasi yang diperiksa menggunakan Eloquent/query builder dan binding. Satu pemakaian `DB::raw('COUNT(*) as total')` berisi ekspresi tetap, bukan input pengguna. Validasi request dilakukan melalui Form Request. Pemeriksaan view tidak menemukan `{!! !!}`, `<script>`, atau `onclick`; output Blade menggunakan escaping standar. Upload CV memeriksa ekstensi, MIME, ukuran, dan signature `%PDF-`.

**File terkait:** `app/Http/Requests/UploadCvRequest.php`, `app/Http/Controllers/Mahasiswa/MahasiswaController.php`, `app/Http/Controllers/Admin/AdminController.php`, view Blade yang diperiksa.

**Risiko tersisa:** pengujian dinamis belum dijalankan secara penuh. `resources/views/welcome.blade.php` lama memiliki aset/font eksternal dan style inline menurut pemeriksaan sebelumnya; route beranda aktif menggunakan view publik lain. Jangan mengaktifkan kembali view lama tanpa menyesuaikannya dengan CSP.

## A06 — Insecure Design

**Risiko:** perubahan status Lamaran melompati alur bisnis atau HR mengakses Lamaran di luar Perusahaannya.

**Kontrol yang diperiksa:** `ChangeApplicationStatusRequest` menentukan transisi status yang valid berdasarkan status saat ini. `ApplicationPolicy` membatasi perubahan dan pembacaan HR ke Lamaran untuk Lowongan Perusahaan milik HR. Aksi administratif dan perubahan status mencatat event audit.

**File terkait:** `app/Http/Requests/Hr/ChangeApplicationStatusRequest.php`, `app/Policies/ApplicationPolicy.php`, `app/Policies/JobPostingPolicy.php`, `app/Http/Controllers/Hr/HrController.php`, `app/Http/Controllers/Admin/AdminController.php`.

**Risiko tersisa:** transisi dan akses kepemilikan perlu dibuktikan ulang melalui Feature Test berbasis database MySQL.

## A07 — Authentication Failures

**Risiko:** role dari request dipercaya, akun nonaktif dapat masuk, brute force, atau session lama tetap digunakan setelah autentikasi/logout.

**Kontrol yang diperiksa:** login memeriksa email/password dan status aktif; role dashboard dipilih dari record pengguna di database dan role tak dikenal ditolak dengan pesan generik. Rate limiter membatasi lima percobaan per kunci email/IP selama 15 menit. Session diregenerasi setelah login. Logout mengakhiri autentikasi, menginvalidasi session, dan meregenerasi token CSRF. Registrasi membatasi role pada `mahasiswa` dan `hr`; akun Admin tidak dapat didaftarkan publik.

**File terkait:** `app/Http/Controllers/Auth/AuthController.php`, `app/Http/Requests/Auth/LoginRequest.php`, `app/Http/Requests/Auth/RegisterRequest.php`, `app/Http/Middleware/EnsureRole.php`, `app/Http/Middleware/PreventBackHistory.php`, `app/Models/User.php`.

**Risiko tersisa:** tes login, registrasi, akun nonaktif, manipulasi role, dan akses silang berbasis database belum dijalankan pada MySQL uji terisolasi.

## A08 — Software or Data Integrity Failures

**Risiko:** CV palsu/berbahaya diterima, nama/path file dapat dikendalikan pengguna, atau file privat dapat diambil tanpa otorisasi.

**Implementasi dan bukti:**
- Validasi CV membatasi PDF dan ukuran maksimal 5 MB; konten diperiksa dengan signature `%PDF-`.
- Nama file penyimpanan dibuat acak di server. Nama asli dibatasi/sanitasi dan hanya disimpan sebagai metadata.
- Berkas hanya diterima jika `UploadScanner` menghasilkan `CLEAN`; status scanner `ERROR` atau `INFECTED` ditolak, file sementara dihapus, dan event penolakan dicatat.
- CV disimpan di `storage/app/private/cv`, dan route serving generik untuk disk lokal dinonaktifkan.
- Route unduh HR mensyaratkan policy pemilik Perusahaan/Lamaran dan CV yang bersih.
- Tes upload ditambahkan untuk ekstensi palsu serta kegagalan scanner; keduanya belum dijalankan karena membutuhkan database.

**File terdampak:** `app/Http/Requests/UploadCvRequest.php`, `app/Http/Controllers/Mahasiswa/MahasiswaController.php`, `app/Services/UploadScanner.php`, `app/Http/Controllers/Hr/HrController.php`, `config/filesystems.php`, `tests/Feature/MahasiswaPhase5Test.php`, `tests/Feature/SecurityHeadersTest.php`.

**Risiko tersisa:** ketersediaan dan konfigurasi `clamdscan` pada setiap environment belum diverifikasi. Jika scanner tidak tersedia, upload akan ditolak (fail-closed), sehingga operator perlu menyiapkan scanner sebelum fitur upload digunakan.

## A09 — Security Logging & Alerting Failures

**Kontrol yang diperiksa:** audit event mencakup autentikasi, registrasi, logout, unduh/penolakan CV, perubahan status dan tindakan administratif. `AuditLogger` menyamarkan field seperti password, token, NIM, dan telepon; kegagalan pencatatan dilaporkan ke log aplikasi tanpa password/token.

**File terkait:** `app/Services/AuditLogger.php`, `app/Http/Controllers/Auth/AuthController.php`, `app/Http/Controllers/Admin/AdminController.php`, `app/Http/Controllers/Hr/HrController.php`, `app/Http/Controllers/Mahasiswa/MahasiswaController.php`.

**Risiko tersisa:** audit log masih menyimpan IP dan user-agent. Retensi, kontrol akses operasional, pengiriman ke sistem terpusat, alerting, dan prosedur respons insiden belum diverifikasi. Terapkan kebijakan retensi dan akses yang sesuai sebelum produksi.

## A10 — Mishandling of Exceptional Conditions

**Kontrol dan bukti:** header keamanan diterapkan pada response exception melalui konfigurasi handler Laravel. Tes Feature menghasilkan 404 dengan header keamanan. Login untuk role database tidak dikenal gagal secara generik, bukan melempar error mapping yang tidak tertangani.

**File terdampak:** `bootstrap/app.php`, `app/Http/Middleware/SecurityHeaders.php`, `app/Http/Controllers/Auth/AuthController.php`, `tests/Feature/SecurityHeadersTest.php`.

**Risiko tersisa:** response 403, 419, 422, 429, dan 500 belum diuji menyeluruh; halaman error khusus belum diverifikasi. Production wajib memakai `APP_DEBUG=false` agar detail exception tidak ditampilkan.

## Pengujian dan hasil

| Perintah/pemeriksaan | Hasil |
|---|---|
| `php artisan test --filter=SecurityHeadersTest` dengan `DB_CONNECTION=mysql` dan database kosong bernama `security_headers_no_db` | PASS — 4 tes, 17 assertion. Tes ini tidak mengakses database. |
| `php artisan route:list` | PASS sebelum route serving disk lokal dinonaktifkan; daftar menampilkan 54 route. Pemeriksaan ulang terfilter menunjukkan 14 route Admin, 16 HR, 15 Mahasiswa, dan tidak ada route `storage.local`. |
| `php -l` pada middleware, request, controller, konfigurasi, dan tes yang diubah | PASS — tidak ada syntax error. |
| `git diff --check` | PASS. |
| `npm run build` | PASS — Vite menghasilkan asset produksi. |
| `composer audit --no-interaction` | FAIL dengan exit code 1 — 41 advisory pada 9 package. Tidak ada dependency yang diperbarui. |
| `bash scripts/check-ui-consistency.sh` | Tidak berjalan: `bash` tidak tersedia pada PATH. Eksekusi melalui Git Bash memerlukan izin yang ditolak; tidak dicoba ulang. |
| `php artisan test` seluruh suite | Belum dijalankan. `phpunit.xml` menetapkan SQLite in-memory, sementara tidak ada database MySQL khusus pengujian yang telah dikonfirmasi aman. |

Tes berbasis database hanya boleh dijalankan setelah database MySQL yang terisolasi untuk pengujian dikonfirmasi. Tidak ada `migrate:fresh`, migrasi, atau perubahan database yang dijalankan dalam audit ini.
