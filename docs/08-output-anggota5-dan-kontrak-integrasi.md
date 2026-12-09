# 08 — Output Anggota 5 dan Kontrak Integrasi

Dipakai Anggota 5 sebagai daftar "selesai" dan dibagikan ke Anggota 1–4 sebagai aturan main sebelum merge.
Status: **Ada** = sudah ada di kit; **Buat** = harus dikerjakan Anggota 5; **Isi** = butuh fakta/keputusan tim; **Server** = butuh server/akun nyata.

## 1. Daftar output Anggota 5

### Fondasi (harus selesai SEBELUM anggota lain merge)

| # | Output | Lokasi | Status | Tanda selesai |
|---|---|---|---|---|
| F1 | Repo GitHub, branch `main` + `develop`, proteksi branch, 2FA semua anggota | GitHub | Server | Screenshot aturan branch → `docs/bukti/anggota5/6.29-*.png` |
| F2 | Skeleton Laravel yang jalan, commit di `develop` | repo | Buat | `php artisan serve` terbuka; `composer audit` bersih |
| F3 | Route per modul + pemasangan di `bootstrap/app.php` | `skeleton/routes/*.php` → `routes/` | Ada (stub) | Empat berkas ada, dimuat lewat `then:` (bagian 2) |
| F4 | Migration Laravel dari skema SQL (satu berkas per tabel) | `database/migrations/` | Buat | `php artisan migrate:fresh` sukses; 10 tabel sama dengan `sql/01_schema.sql` |
| F5 | Seeder data dummy: 1 admin, 2 HR (2 perusahaan), 3 mahasiswa, beberapa lowongan | `database/seeders/` | Buat | `migrate:fresh --seed` lalu login 3 role berhasil |
| F6 | Fondasi UI: layout, komponen Blade, halaman publik dan galat, Tailwind/Vite (rincian `docs/09`), tanpa skrip/gaya inline (patuh CSP) | `resources/views/layouts/` | Buat | Halaman kosong tampil tanpa error CSP di konsol browser |
| F7 | README root repo: clone, `composer install`, `.env`, `migrate --seed`, akun uji | `README.md` repo | Buat | Anggota lain berhasil menjalankan lokal hanya dari README |
| F8 | CI aktif, template PR, CODEOWNERS | `.github/` | Ada | Tab Actions hijau pada PR pertama |
| F9 | Kode contoh terpasang: `AuditLogger`, `UploadScanner`, `SecurityHeaders`, `AppServiceProvider`, tes | `app-snippets/` → repo | Ada | `php artisan test` lulus di dalam Laravel |
| F10 | Staging hidup: domain, HTTPS, DB + akun hak minimum | server | Server | `verify-hardening.sh` PASS |

### Keamanan dan operasi

| # | Output | Lokasi | Status | Tanda selesai |
|---|---|---|---|---|
| K1 | Hardening server | `scripts/setup-server.sh` | Server | Dijalankan; SSH key-only diuji dari terminal kedua |
| K2 | Nginx + header + rate limit; fail2ban | `nginx/`, `fail2ban/` | Ada, Server | `curl -I` memuat 6 header; POST login berulang → 429 |
| K3 | Backup, restore-test, retensi terjadwal | `scripts/` | Ada, Server | `/var/log/portal-restore-test.log` memuat baris OK |
| K4 | Salinan rahasia di luar server (`APP_KEY`, `backup.key`) dan salinan backup di luar server | tempat aman tim | Server | Dicatat di `docs/03` tabel pelaksanaan |
| K5 | Hasil `verify-hardening.sh` PASS dan `collect-evidence.sh` | `docs/bukti/server/<tanggal>/` | Server | Tanpa FAIL |
| K6 | Pentest silang + laporan temuan, ZAP, lynis | `docs/bukti/pentest/` | Server | Semua temuan Tinggi/Sedang berstatus Diperbaiki atau Diterima + alasan |

### Dokumen dan Indeks KAMI

| # | Output | Lokasi | Status | Tanda selesai |
|---|---|---|---|---|
| D1 | `docs/01–07` dengan semua `[ISI]` terisi, kata "usulan" dihapus setelah disepakati | `docs/` | Isi | Pencarian `[ISI]` dan `usulan` kosong |
| D2 | Sheet **V Pengelolaan Aset** dan **VIII Suplemen** diisi jujur | file Indeks KAMI | Isi | Setiap "Diterapkan" punya bukti |
| D3 | Konsolidasi **VI Teknologi** dari semua anggota, **Dashboard** | file induk | Isi | Skor Dashboard konsisten dengan tracker |
| D4 | Tracker Excel terisi | `Indeks-KAMI-Tracker-Anggota5.xlsx` | Isi | Kolom Status dan Bukti terisi |
| D5 | Bab laporan Anggota 5 dan skrip demo 3 menit | dokumen bersama | Isi | Demo: header, 429, backup + restore |

### Blackbox Testing (ketentuan dosen; rincian di `docs/11-blackbox-testing.md`)

| # | Output | Lokasi | Status | Tanda selesai |
|---|---|---|---|---|
| B1 | Seeder yang membuat persis akun dan data di sheet *Data Uji* | `database/seeders/` | Buat | `migrate:fresh --seed` lalu semua akun di sheet Data Uji dapat login |
| B2 | Kunci rencana: commit workbook + tag `blackbox-rencana-v1` | `docs/blackbox/` | Isi | Tag ada di GitHub sebelum eksekusi |
| B3 | Eksekusi kasus modul Anggota 4 (sebagai penguji) dan kasus modul Anggota 5 diuji Anggota 1 | workbook | Isi | Kolom Cek = OK untuk semua baris |
| B4 | Konsolidasi workbook, Rekap, dan Cek Kesiapan semua Terpenuhi | workbook | Isi | Sheet Cek Kesiapan tanpa "Belum" yang tidak beralasan |
| B5 | Bukti tangkapan layar (folder lokal atau drive tim) dan bab laporan Anggota 5 | `docs/bukti/blackbox/` | Isi | Nama berkas = ID kasus |

## 2. Kontrak integrasi (disepakati sebelum Anggota 1–4 menulis kode)

**Pemasangan route** (Laravel 11/12, `bootstrap/app.php`):

```php
use Illuminate\Support\Facades\Route;

->withRouting(
    web: __DIR__.'/../routes/web.php',
    commands: __DIR__.'/../routes/console.php',
    health: '/up',
    then: function () {
        Route::middleware('web')->group(base_path('routes/auth.php'));
        Route::middleware(['web', 'auth', 'role:admin'])->prefix('admin')->name('admin.')->group(base_path('routes/admin.php'));
        Route::middleware(['web', 'auth', 'role:hr'])->prefix('hr')->name('hr.')->group(base_path('routes/hr.php'));
        Route::middleware(['web', 'auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(base_path('routes/mahasiswa.php'));
    },
)
```

| Hal | Disediakan oleh | Dipakai oleh | Aturan |
|---|---|---|---|
| Middleware alias `role:<admin\|hr\|mahasiswa>`, cek `status = active` | Anggota 1 | 2, 3, 4 | Didaftarkan di `bootstrap/app.php`; tidak ada yang membuat versi sendiri |
| `routes/auth.php`, `admin.php`, `hr.php`, `mahasiswa.php` | Anggota 5 (stub), lalu dimiliki tiap pemilik | Pemilik masing-masing | Hanya pemilik yang mengubah (diatur CODEOWNERS) |
| `AuditLogger::log(...)` | Anggota 5 | Semua | Aksi sensitif wajib dicatat; aksi approve/unduh CV pakai `strict: true` |
| `UploadScanner` | Anggota 5 | Anggota 4 | Hanya status `clean` yang boleh diunduh HR |
| Migration tabel awal | Anggota 5 | Semua | Perubahan skema = migration BARU dengan timestamp sendiri; jangan mengedit migration yang sudah di-merge |
| Policy kepemilikan data | Pemilik modul | — | Setiap aksi memeriksa role dan kepemilikan |
| Layout dan komponen UI (`layouts/`, `components/`) | Anggota 5 | Semua | Tanpa skrip dan gaya inline (CSP); halaman tiap modul dibuat pemiliknya (`docs/09`) |
| Seeder data dummy | Anggota 5 | Semua | Data pribadi asli dilarang di repo |

### Nama route yang disepakati (dipakai navbar dan tautan)

Di dalam grup `admin.`, `hr.`, `mahasiswa.` (lihat blok `bootstrap/app.php` di atas), cukup menulis akhirannya: `->name('dashboard')` menjadi `admin.dashboard`. Menu di `config/navigation.php` baru tampil setelah route-nya ada.

| Pemilik | Nama route | Keterangan |
|---|---|---|
| Anggota 5 | `home`, `lowongan.index`, `lowongan.show` | Halaman publik (sudah ada) |
| Anggota 1 | `login`, `register`, `logout` (POST), `profile.edit` | `logout` harus POST; `login` dan `register` dipakai tombol di beranda dan detail lowongan |
| Anggota 2 | `admin.dashboard`, `admin.mitra.index`, `admin.users.index`, `admin.lowongan.index`, `admin.audit.index` | |
| Anggota 3 | `hr.dashboard`, `hr.perusahaan.edit`, `hr.lowongan.index` | |
| Anggota 4 | `mahasiswa.dashboard`, `mahasiswa.profil.edit`, `mahasiswa.lowongan.index`, `mahasiswa.lowongan.show` (parameter: id lowongan), `mahasiswa.lamaran.index` | `mahasiswa.lowongan.show` dipakai tombol "Lamar" di detail lowongan publik |

Perlu nama route lain? Tambahkan di route pemilikmu dan minta Anggota 5 menambah menunya di `config/navigation.php` lewat PR.

## 3. Urutan merge

1. **Anggota 5:** skeleton, migration, seeder, layout, README, CI, CODEOWNERS → `develop` (tag awal `v0.1`).
2. **Anggota 1:** auth + middleware `role` + 2FA → `develop`.
3. **Anggota 2, 3, 4** (paralel, setelah langkah 2): modul masing-masing.
4. **Anggota 5:** integrasi `AuditLogger`, `SecurityHeaders`, header, uji lintas modul.
5. Pentest silang → perbaikan → uji ulang → `develop` ke `main`.

Setelah tiap merge: `php artisan migrate:fresh --seed`, login ketiga role, buka satu halaman tiap modul, dan cek `audit_logs`.
