# Bukti Pengujian Keamanan

## Ruang lingkup dan lingkungan

Pengujian ini mencakup 32 kasus pada `docs/blackbox/export/kasus-keamanan.csv` dan test tambahan untuk error internal serta pencatatan audit. Status pada daftar kasus menunjukkan bukti otomatis historis sebelum Task 6B, setelah re-klasifikasi hasil review; bukan hasil eksekusi setelah perubahan Task 6B. Tidak ada sesi uji manual atau staging yang dilakukan.

Konfigurasi `phpunit.xml` memakai SQLite in-memory (`DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:`), bukan MySQL testing terisolasi. Suite terdahulu pernah dijalankan dengan konfigurasi tersebut. Test Task 6B belum dijalankan ulang karena lingkungan ini belum menyediakan database MySQL testing yang telah diverifikasi; konfigurasi tidak diubah dan tidak ada koneksi ke MySQL development.

## Rekap

| Ukuran | Hasil |
| --- | ---: |
| Kasus keamanan dari CSV | 32 |
| Bukti historis yang diklasifikasikan PASS | 25 |
| Bukti historis yang FAIL | 0 |
| Kasus historis BLOCKED / belum diuji tuntas | 7 |
| Pengujian manual yang dilakukan | 0 |
| Laravel test suite terdahulu | 65 lulus, 433 assertion (sebelum perubahan Task 6B) |

Angka rekap CSV hanya menghitung 32 `TC-SEC-*` di bawah. Suite penuh juga memuat test fungsional yang bukan kasus `TC-SEC-*`.
Status 25/0/7 adalah klasifikasi bukti historis setelah review; dua skenario autentikasi yang sebelumnya dilaporkan PASS telah direklasifikasi BLOCKED karena fixture sebelumnya tidak menguji akun yang benar.

### Eksekusi setelah perubahan Task 6B

| Ukuran | Hasil |
| --- | ---: |
| Feature test Task 6B dijalankan | 0 |
| PASS / FAIL Task 6B | 0 / 0 |
| Skenario belum diverifikasi ulang | 32 |
| Pengujian manual Task 6B | 0 |

Semua perubahan test dan implementasi Task 6B belum memperoleh hasil eksekusi. PHPUnit tidak dijalankan karena konfigurasi aktif menunjuk SQLite dan belum tersedia MySQL testing terisolasi. Tabel per skenario berikut berisi hasil aktual historis, atau alasan BLOCKED jika skenario tersebut memang tidak pernah diuji.

## Bukti otomatis

### Autentikasi

#### TC-SEC-AUT-01
- **Tujuan:** Memastikan percobaan masuk yang salah dibatasi setelah lima kali.
- **Prasyarat:** Akun mahasiswa aktif dan limiter bersih.
- **Langkah pengujian:** Kirim lima kata sandi salah, lalu coba login lagi.
- **Expected result:** Percobaan tambahan dibatasi sementara.
- **Actual result:** Fixture akun aktif dan percobaan keenam dengan kata sandi salah sudah diperbaiki pada test, tetapi perubahan belum dijalankan ulang.
- **Status:** BLOCKED
- **Bukti:** `AuthenticationFlowTest::test_login_rate_limit_blocks_after_five_failed_attempts`
- **Alasan BLOCKED:** Memerlukan eksekusi terhadap database MySQL testing terisolasi yang belum tersedia.
- **OWASP:** A07 Identification and Authentication Failures.

#### TC-SEC-AUT-02
- **Tujuan:** Memastikan kata sandi benar tidak melewati limiter aktif.
- **Prasyarat:** Akun masih dalam periode limiter.
- **Langkah pengujian:** Setelah lima kegagalan, kirim kata sandi benar.
- **Expected result:** Login tetap ditolak sampai limiter berakhir.
- **Actual result:** Test terpisah kini membentuk limiter melalui lima login gagal pada akun aktif, lalu mengirim password benar; belum dijalankan ulang.
- **Status:** BLOCKED
- **Bukti:** `AuthenticationFlowTest::test_correct_password_is_rejected_during_login_rate_limit`
- **Alasan BLOCKED:** Memerlukan eksekusi terhadap database MySQL testing terisolasi yang belum tersedia.
- **OWASP:** A07 Identification and Authentication Failures.

#### TC-SEC-AUT-03
- **Tujuan:** Memastikan limiter berakhir setelah 15 menit.
- **Prasyarat:** Akun aktif sudah mencapai batas percobaan.
- **Langkah pengujian:** Majukan waktu test 16 menit, lalu login dengan kredensial benar.
- **Expected result:** Login berhasil setelah periode pembatasan.
- **Actual result:** Login berhasil dan pengguna terautentikasi.
- **Status:** PASS
- **Bukti:** `AuthenticationFlowTest::test_login_rate_limit_expires_after_fifteen_minutes`
- **OWASP:** A07 Identification and Authentication Failures.

#### TC-SEC-AUT-04
- **Tujuan:** Memastikan password lemah ditolak saat pendaftaran.
- **Prasyarat:** Form pendaftaran tersedia.
- **Langkah pengujian:** Kirim dua password lemah yang berbeda dengan data pendaftaran sintetis.
- **Expected result:** Kedua permintaan ditolak pada validasi password; akun tidak dibuat.
- **Actual result:** Kedua permintaan gagal validasi dan tidak ada akun yang tersimpan.
- **Status:** PASS
- **Bukti:** `SecurityRegressionTest::test_weak_registration_passwords_are_rejected`
- **OWASP:** A07 Identification and Authentication Failures.

#### TC-SEC-AUT-05
- **Tujuan:** Memastikan percobaan kode 2FA yang salah dibatasi.
- **Prasyarat:** HR dengan 2FA aktif.
- **Langkah pengujian:** Login dan kirim enam kode 2FA salah.
- **Expected result:** Percobaan dibatasi sementara.
- **Actual result:** Belum diuji; alur/route verifikasi 2FA tidak tersedia pada implementasi yang diperiksa.
- **Status:** BLOCKED
- **Bukti:** Rute yang tersedia di `routes/auth.php` hanya login, register, dan logout; tidak ada endpoint 2FA untuk dites.
- **OWASP:** A07 Identification and Authentication Failures.

### Otorisasi dan IDOR

#### TC-SEC-OTO-01
- **Tujuan:** Memastikan Mahasiswa tidak dapat membuka halaman Admin.
- **Prasyarat:** Login sebagai Mahasiswa aktif.
- **Langkah pengujian:** Minta halaman daftar Mitra Admin secara langsung.
- **Expected result:** HTTP 403 tanpa data Admin.
- **Actual result:** HTTP 403.
- **Status:** PASS
- **Bukti:** `SecurityRegressionTest::test_wrong_roles_are_denied_admin_audit_and_hr_job_routes`; `AuthenticationFlowTest::test_active_users_cannot_access_routes_for_another_role`
- **OWASP:** A01 Broken Access Control.

#### TC-SEC-OTO-02
- **Tujuan:** Memastikan HR tidak dapat membaca audit log Admin.
- **Prasyarat:** Login sebagai HR aktif.
- **Langkah pengujian:** Minta route audit Admin secara langsung.
- **Expected result:** HTTP 403 dan audit log tidak tampil.
- **Actual result:** HTTP 403.
- **Status:** PASS
- **Bukti:** `SecurityRegressionTest::test_wrong_roles_are_denied_admin_audit_and_hr_job_routes`
- **OWASP:** A01 Broken Access Control.

#### TC-SEC-OTO-03
- **Tujuan:** Memastikan Mahasiswa tidak dapat membuka halaman Lowongan HR.
- **Prasyarat:** Login sebagai Mahasiswa aktif.
- **Langkah pengujian:** Minta daftar Lowongan HR secara langsung.
- **Expected result:** HTTP 403 dan data HR tidak tampil.
- **Actual result:** HTTP 403.
- **Status:** PASS
- **Bukti:** `SecurityRegressionTest::test_wrong_roles_are_denied_admin_audit_and_hr_job_routes`
- **OWASP:** A01 Broken Access Control.

#### TC-SEC-OTO-04
- **Tujuan:** Mencegah HR mengubah Lowongan milik HR lain lewat ID.
- **Prasyarat:** Dua HR dengan Perusahaan berbeda dan Lowongan milik HR kedua.
- **Langkah pengujian:** Login sebagai HR pertama, lalu minta form edit Lowongan HR kedua.
- **Expected result:** HTTP 403 atau 404; data tidak berubah.
- **Actual result:** Eksekusi terdahulu membuktikan form edit Lowongan lintas pemilik menghasilkan HTTP 404. Test mutasi Lamaran kini menyimpan snapshot data dan memeriksa ulang setelah refresh, tetapi assertion baru belum dijalankan.
- **Status:** PASS
- **Bukti:** `AuthenticationFlowTest::test_hr_cannot_access_jobs_or_applications_owned_by_another_company`
- **OWASP:** A01 Broken Access Control.

#### TC-SEC-OTO-05
- **Tujuan:** Mencegah HR melihat Pelamar pada Lowongan HR lain.
- **Prasyarat:** Dua HR dengan Lowongan berbeda.
- **Langkah pengujian:** Login sebagai HR pertama dan minta daftar Pelamar Lowongan HR kedua.
- **Expected result:** HTTP 403 atau 404; Pelamar tidak tampil.
- **Actual result:** HTTP 404.
- **Status:** PASS
- **Bukti:** `SecurityRegressionTest::test_hr_cannot_download_a_cv_attached_to_another_companys_application`
- **OWASP:** A01 Broken Access Control.

#### TC-SEC-OTO-06
- **Tujuan:** Mencegah akses langsung ke CV pengguna lain.
- **Prasyarat:** CV privat dan Lamaran yang terkait dengan Lowongan HR lain.
- **Langkah pengujian:** Minta URL storage langsung; sebagai HR pemilik lain minta unduh CV; sebagai Mahasiswa minta endpoint unduh HR.
- **Expected result:** Semua akses yang tidak berwenang ditolak dan tidak ada berkas terunduh.
- **Actual result:** URL storage mengembalikan 404; HR lintas pemilik mendapat 404; Mahasiswa mendapat 403 pada route HR.
- **Status:** PASS
- **Bukti:** `MahasiswaPhase5Test::test_private_cv_cannot_be_fetched_from_a_direct_storage_url`; `SecurityRegressionTest::test_hr_cannot_download_a_cv_attached_to_another_companys_application`
- **OWASP:** A01 Broken Access Control.

#### TC-SEC-OTO-07
- **Tujuan:** Memastikan HR yang belum diverifikasi tidak dapat membuat Lowongan.
- **Prasyarat:** Akun HR dengan Perusahaan berstatus menunggu verifikasi.
- **Langkah pengujian:** Minta halaman buat Lowongan dan kirim permintaan simpan.
- **Expected result:** Ditolak atau dikembalikan ke halaman menunggu; tidak ada Lowongan dibuat.
- **Actual result:** Eksekusi terdahulu membuktikan akses daftar/form/simpan dialihkan ke dasbor menunggu verifikasi. POST berpayload valid dan assertion jumlah/database Lowongan sudah ditambahkan, tetapi belum dijalankan ulang.
- **Status:** PASS
- **Bukti:** `AuthenticationFlowTest::test_hr_registration_creates_pending_company_and_waits_for_admin_approval`
- **OWASP:** A01 Broken Access Control.

### Validasi input, SQL injection, dan XSS

#### TC-SEC-VAL-01
- **Tujuan:** Memastikan payload SQL pada login tidak melewati autentikasi.
- **Prasyarat:** Halaman login tersedia.
- **Langkah pengujian:** Kirim payload SQL sebagai password untuk akun sintetis.
- **Expected result:** Login gagal dengan pesan umum tanpa galat database.
- **Actual result:** Login ditolak dan sesi tetap guest.
- **Status:** PASS
- **Bukti:** `SecurityRegressionTest::test_sql_injection_payloads_do_not_authenticate_or_bypass_job_search`
- **OWASP:** A03 Injection.

#### TC-SEC-VAL-02
- **Tujuan:** Memastikan payload SQL pada pencarian tidak memperluas hasil.
- **Prasyarat:** Lowongan terbit sintetis tersedia.
- **Langkah pengujian:** Cari dengan payload `' OR 1=1 --`.
- **Expected result:** Hasil kosong/normal, bukan seluruh data.
- **Actual result:** Eksekusi terdahulu menghasilkan respons 200 dan Lowongan fixture yang tidak cocok tidak muncul. Assertion yang memastikan fixture ada sebelum menilai hasil query ditambahkan pada Task 6B dan belum dijalankan ulang.
- **Status:** PASS
- **Bukti:** `SecurityRegressionTest::test_sql_injection_payloads_do_not_authenticate_or_bypass_job_search`
- **OWASP:** A03 Injection.

#### TC-SEC-VAL-03
- **Tujuan:** Memastikan XSS tersimpan pada judul Lowongan tidak dieksekusi.
- **Prasyarat:** HR aktif dengan Perusahaan terverifikasi.
- **Langkah pengujian:** Simpan judul berisi tag script lalu tampilkan detail Lowongan.
- **Expected result:** Payload tampil sebagai teks ter-escape.
- **Actual result:** Tag script ter-escape dan tidak muncul sebagai markup mentah.
- **Status:** PASS
- **Bukti:** `SecurityRegressionTest::test_malicious_job_title_and_description_are_rendered_as_text`
- **OWASP:** A03 Injection (Cross-Site Scripting).

#### TC-SEC-VAL-04
- **Tujuan:** Memastikan XSS pada deskripsi Lowongan tidak dieksekusi.
- **Prasyarat:** HR aktif dengan Perusahaan terverifikasi.
- **Langkah pengujian:** Simpan deskripsi berisi markup ber-handler lalu tampilkan detail Lowongan.
- **Expected result:** Payload tampil sebagai teks ter-escape.
- **Actual result:** Deskripsi tampil ter-escape; markup mentah tidak ada.
- **Status:** PASS
- **Bukti:** `SecurityRegressionTest::test_malicious_job_title_and_description_are_rendered_as_text`
- **OWASP:** A03 Injection (Cross-Site Scripting).

#### TC-SEC-VAL-05
- **Tujuan:** Memastikan nama pengguna yang mengandung markup tidak dieksekusi di navigasi.
- **Prasyarat:** Form pendaftaran Mahasiswa tersedia.
- **Langkah pengujian:** Daftarkan akun sintetis dengan nama mengandung HTML dan buka dasbor.
- **Expected result:** Nama tampil sebagai teks ter-escape.
- **Actual result:** Nama terlihat sebagai teks; markup mentah tidak ditemukan.
- **Status:** PASS
- **Bukti:** `SecurityRegressionTest::test_malicious_account_name_is_escaped_in_the_navigation`
- **OWASP:** A03 Injection (Cross-Site Scripting).

#### TC-SEC-VAL-06
- **Tujuan:** Memastikan judul sangat panjang gagal validasi, bukan menghasilkan 500.
- **Prasyarat:** HR aktif dengan Perusahaan terverifikasi.
- **Langkah pengujian:** Kirim judul 5.000 karakter.
- **Expected result:** Galat validasi pada judul.
- **Actual result:** Judul ditolak pada validasi dan tidak menghasilkan 500.
- **Status:** PASS
- **Bukti:** `SecurityRegressionTest::test_extreme_and_whitespace_job_titles_fail_validation_without_server_errors`
- **OWASP:** A04 Insecure Design.

#### TC-SEC-VAL-07
- **Tujuan:** Memastikan judul berisi spasi saja dianggap kosong.
- **Prasyarat:** HR aktif dengan Perusahaan terverifikasi.
- **Langkah pengujian:** Kirim judul berisi delapan spasi.
- **Expected result:** Galat validasi seperti kolom kosong.
- **Actual result:** Judul ditolak pada validasi.
- **Status:** PASS
- **Bukti:** `SecurityRegressionTest::test_extreme_and_whitespace_job_titles_fail_validation_without_server_errors`
- **OWASP:** A04 Insecure Design.

### Manajemen sesi

#### TC-SEC-SSN-01
- **Tujuan:** Memastikan tombol Back setelah logout tidak membuka kembali data privat.
- **Prasyarat:** Login dan buka halaman Mahasiswa terproteksi.
- **Langkah pengujian:** Logout, lalu gunakan tombol Back browser.
- **Expected result:** Data terproteksi tidak tampil kembali.
- **Actual result:** Logout menginvalidasi sesi dan respons privat mengirim `no-store`; perilaku tombol Back browser belum diperiksa manual.
- **Status:** BLOCKED
- **Bukti:** `AuthenticationFlowTest::test_logout_invalidates_authenticated_session`; `AuthenticationFlowTest::test_private_responses_are_not_cached_after_logout`
- **OWASP:** A07 Identification and Authentication Failures.

#### TC-SEC-SSN-02
- **Tujuan:** Memastikan tamu tidak dapat membuka halaman terproteksi.
- **Prasyarat:** Tidak login.
- **Langkah pengujian:** Minta route Lamaran Mahasiswa.
- **Expected result:** Dialihkan ke `/login`.
- **Actual result:** Dialihkan ke route login.
- **Status:** PASS
- **Bukti:** `AuthenticationFlowTest::test_guest_is_redirected_to_login_before_dashboard_middleware_returns`
- **OWASP:** A01 Broken Access Control.

#### TC-SEC-SSN-03
- **Tujuan:** Memastikan sesi kedaluwarsa setelah 30 menit tidak aktif.
- **Prasyarat:** Login dan batas sesi 30 menit.
- **Langkah pengujian:** Diamkan sesi 31 menit lalu minta halaman terproteksi.
- **Expected result:** Dialihkan ke login.
- **Actual result:** Konfigurasi test memuat lifetime 30 menit, tetapi kedaluwarsa setelah 31 menit belum diuji melalui browser/session store yang persisten.
- **Status:** BLOCKED
- **Bukti:** `SecurityRegressionTest::test_session_security_defaults_and_protected_error_responses_are_safe`
- **OWASP:** A07 Identification and Authentication Failures.

#### TC-SEC-SSN-04
- **Tujuan:** Memastikan tab lain tidak dapat mengubah data setelah logout.
- **Prasyarat:** Dua tab menggunakan sesi yang sama.
- **Langkah pengujian:** Logout di satu tab, lalu kirim perubahan dari tab lainnya.
- **Expected result:** Request kedua ditolak dan data tidak berubah.
- **Actual result:** Belum diuji dengan dua tab/browser; test logout menguji invalidasi sesi pada satu alur.
- **Status:** BLOCKED
- **Bukti:** `AuthenticationFlowTest::test_logout_invalidates_authenticated_session`
- **OWASP:** A07 Identification and Authentication Failures.

### Validasi unggahan

#### TC-SEC-UPL-01
- **Tujuan:** Menolak berkas berekstensi ganda yang diakhiri `.php`.
- **Prasyarat:** Login sebagai Mahasiswa.
- **Langkah pengujian:** Unggah `cv.pdf.php`.
- **Expected result:** Berkas ditolak.
- **Actual result:** Validasi menolak berkas; tidak ada CV tersimpan.
- **Status:** PASS
- **Bukti:** `SecurityRegressionTest::test_uploads_with_disallowed_extensions_are_rejected`
- **OWASP:** A04 Insecure Design; A08 Software and Data Integrity Failures.

#### TC-SEC-UPL-02
- **Tujuan:** Menolak berkas skrip PHP.
- **Prasyarat:** Login sebagai Mahasiswa.
- **Langkah pengujian:** Unggah `shell.php`.
- **Expected result:** Berkas ditolak.
- **Actual result:** Validasi menolak berkas; tidak ada CV tersimpan.
- **Status:** PASS
- **Bukti:** `SecurityRegressionTest::test_uploads_with_disallowed_extensions_are_rejected`
- **OWASP:** A04 Insecure Design; A08 Software and Data Integrity Failures.

#### TC-SEC-UPL-03
- **Tujuan:** Menolak berkas executable.
- **Prasyarat:** Login sebagai Mahasiswa.
- **Langkah pengujian:** Unggah `setup.exe`.
- **Expected result:** Berkas ditolak.
- **Actual result:** Validasi menolak berkas; tidak ada CV tersimpan.
- **Status:** PASS
- **Bukti:** `SecurityRegressionTest::test_uploads_with_disallowed_extensions_are_rejected`
- **OWASP:** A04 Insecure Design; A08 Software and Data Integrity Failures.

#### TC-SEC-UPL-04
- **Tujuan:** Memastikan EICAR ditolak oleh antivirus dan tidak dapat diunduh HR.
- **Prasyarat:** ClamAV aktif pada staging yang diizinkan.
- **Langkah pengujian:** Unggah berkas uji EICAR pada staging, lalu coba unduh sebagai HR.
- **Expected result:** Berkas ditolak/ditandai berbahaya dan tidak dapat diunduh.
- **Actual result:** Tidak diuji; staging dan pemindaian EICAR tidak dijalankan. Test lokal terpisah memastikan status scanner `error` diperlakukan tidak aman.
- **Status:** BLOCKED
- **Bukti:** `MahasiswaPhase5Test::test_upload_is_rejected_when_the_scanner_cannot_scan_the_pdf`; skenario staging tidak dijalankan.
- **OWASP:** A08 Software and Data Integrity Failures.

#### TC-SEC-UPL-05
- **Tujuan:** Mencegah akses langsung ke berkas CV privat.
- **Prasyarat:** CV tersimpan di lokasi privat.
- **Langkah pengujian:** Minta URL storage langsung untuk nama berkas sintetis.
- **Expected result:** HTTP 403/404; akses hanya melalui endpoint unduh berotorisasi.
- **Actual result:** URL langsung mengembalikan HTTP 404.
- **Status:** PASS
- **Bukti:** `MahasiswaPhase5Test::test_private_cv_cannot_be_fetched_from_a_direct_storage_url`; `SecurityHeadersTest::test_private_local_files_are_not_exposed_by_framework_storage_routes`
- **OWASP:** A01 Broken Access Control.

### Penanganan error

#### TC-SEC-SER-01
- **Tujuan:** Memastikan alamat tidak dikenal menampilkan respons 404 tanpa detail teknis.
- **Prasyarat:** Tidak login.
- **Langkah pengujian:** Minta URL yang tidak terdaftar.
- **Expected result:** 404 generik tanpa stack trace atau path server.
- **Actual result:** HTTP 404; konten tidak memuat jejak teknis yang diuji.
- **Status:** PASS
- **Bukti:** `SecurityRegressionTest::test_session_security_defaults_and_protected_error_responses_are_safe`
- **OWASP:** A05 Security Misconfiguration.

#### TC-SEC-SER-02
- **Tujuan:** Memastikan ID Lowongan tidak valid menghasilkan 404 aman.
- **Prasyarat:** Login sebagai Mahasiswa.
- **Langkah pengujian:** Minta ID non-numerik dan ID numerik yang tidak ditemukan.
- **Expected result:** Kedua permintaan menghasilkan 404 generik.
- **Actual result:** Kedua permintaan menghasilkan 404 tanpa stack trace.
- **Status:** PASS
- **Bukti:** `SecurityRegressionTest::test_malformed_job_ids_return_safe_not_found_responses`
- **OWASP:** A05 Security Misconfiguration.

#### TC-SEC-SER-03
- **Tujuan:** Memastikan parameter pencarian berbentuk array atau sangat panjang tidak menyebabkan 500.
- **Prasyarat:** Login sebagai Mahasiswa.
- **Langkah pengujian:** Kirim `q[]`, `type[]`, kata kunci 500 karakter, serta kata kunci 501 karakter.
- **Expected result:** Input array dan pencarian 500 karakter tidak menyebabkan galat server; kata kunci di atas 500 karakter ditolak melalui validasi.
- **Actual result:** Eksekusi terdahulu membuktikan input array dan 500 karakter menghasilkan HTTP 200. Batas 500 karakter dan assertion validasi 501 karakter ditambahkan pada Task 6B; keduanya belum dijalankan ulang.
- **Status:** PASS
- **Bukti:** `SecurityRegressionTest::test_array_and_long_search_parameters_do_not_cause_server_errors`
- **OWASP:** A04 Insecure Design.

#### TC-SEC-SER-04
- **Tujuan:** Memastikan request form tanpa token CSRF ditolak dengan error generik.
- **Prasyarat:** Endpoint probe memakai grup middleware `web`.
- **Langkah pengujian:** Kirim POST tanpa token CSRF.
- **Expected result:** HTTP 419 tanpa detail teknis.
- **Actual result:** HTTP 419; respons tidak memuat stack trace atau path vendor.
- **Status:** PASS
- **Bukti:** `CsrfProtectionTest::test_post_without_a_csrf_token_is_rejected`
- **OWASP:** A01 Broken Access Control.

## Pengujian tambahan

- **SQL injection, XSS, parameter janggal, batas judul, dan upload lebih dari 5 MB:** `SecurityRegressionTest`.
- **CSRF token hilang/tidak cocok, metode mutasi, daftar pengecualian, dan logout GET:** `CsrfProtectionTest`.
- **Header keamanan produksi (CSP/HSTS), error framework, dan route storage privat:** `SecurityHeadersTest`.
- **RBAC, login, rate limit, status akun, dan invalidasi sesi:** `AuthenticationFlowTest`.
- **Aksi admin, audit event, serta otorisasi modul:** `AdminModuleTest`.
- **CV aman, scanner error, ownership, aplikasi, dan penghapusan akun:** `MahasiswaPhase5Test`. Test baru untuk hasil INFECTED, status scanner tak dikenal, exception, cleanup path unik, dan log generik belum dijalankan.
- **Pencatatan autentikasi:** event `login.failed`, `login.success`, dan `logout` diverifikasi pada tabel audit; kredensial tidak ditemukan pada detail log.
- **Redaksi data audit:** nilai sintetis untuk password, NIM, dan telepon, termasuk data nested, diverifikasi sebagai `[disembunyikan]`.
- **Kesalahan internal:** HTTP 500 diuji dengan debug nonaktif di test dan respons tidak membocorkan stack/path.

## Perintah verifikasi

| Perintah | Hasil aktual |
| --- | --- |
| `php artisan test` | Task 6B: tidak dijalankan; database MySQL testing terisolasi belum tersedia. Hasil historis, terpisah: `Tests: 65 passed (433 assertions)`, `Duration: 34.06s`, menggunakan SQLite in-memory. |
| `php artisan test --filter="SecurityRegressionTest|AuthenticationFlowTest|CsrfProtectionTest"` | Task 6B: tidak dijalankan. Hasil historis, terpisah: 42 test, 299 assertions, sebelum perubahan Task 6B. |
| `php -l` untuk 15 file PHP yang berubah | PASS sintaks — seluruh 15 file menampilkan `No syntax errors detected`. Ini tidak membuktikan test runtime lulus. |
| `git diff --check` | PASS — exit code 0, tanpa output. |
| `git status --short --branch` | Branch `feature/admin-hr-progress`; 15 tracked modified dan 8 untracked entries. |
| `git diff --stat` | 15 tracked files, 532 insertions, 49 deletions; untracked files tidak tercakup dalam stat Git. |
| `npm run build` | Tidak dijalankan: gerbang izin lingkungan menolak build produksi sebagai di luar cakupan eksekusi pengujian keamanan. |
| `bash scripts/check-ui-consistency.sh` | Tidak dijalankan: gerbang izin lingkungan menolak pemeriksaan tersebut sebagai di luar cakupan deliverable ini. |
| Pengujian manual/browser/staging | Tidak dilakukan. |

Eksekusi suite dan filter yang tercatat dilakukan sebelum perubahan Task 6B. `php artisan test --filter=SecurityRegressionTest` pada eksekusi terdahulu lulus dengan 15 test dan 87 assertion. Hasil-hasil tersebut tidak digabungkan dengan hasil Task 6B (belum ada eksekusi). Tidak ada perubahan pada file konfigurasi database testing atau database development.

## Catatan keterbatasan

- Lima skenario BLOCKED sebelumnya tetap memerlukan alur 2FA yang belum tersedia, browser/session store persisten, atau staging dengan ClamAV. Dua skenario autentikasi tambahan masih BLOCKED karena hasil perubahan Task 6B belum dapat diverifikasi tanpa MySQL testing terisolasi. Tidak ada hasil manual yang diklaim.
- Pemeriksaan statis menemukan `MahasiswaPhase5Test::test_scanner_exception_rejects_upload_logs_safely_and_removes_file` masih memiliki assertion yang merujuk `$filesBefore` dan `$directory` yang tidak didefinisikan. Test upload tersebut belum siap dijalankan; statusnya tidak diklaim PASS dan memerlukan koreksi yang mempertahankan assertion database/file cleanup.
- Diagnostics PHP juga melaporkan pemanggilan properti magic Eloquent dan tipe facade/framework yang tidak dapat disimpulkan oleh PHP Language Server; ini perlu dibedakan dari error sintaks. Namun, diagnostics `$filesBefore` dan `$directory` adalah masalah nyata dan tetap belum diperbaiki.
- Berkas `resources/views/ui-uji.blade.php`, `docs/05-rilis-operasional.md`, dan `nginx/portal.conf` tidak ditemukan pada lokasi yang dirujuk dalam pedoman. Pembacaan `.env.production.example` memerlukan izin yang tidak diberikan; file tersebut tidak dibuka ulang.
- Dokumen ini melaporkan bukti otomatis lokal, bukan hasil pentest, pemeriksaan staging, atau audit konfigurasi deployment.
