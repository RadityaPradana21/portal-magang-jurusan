# 12 — Prompt bertahap untuk membangun website dengan AI agent

Untuk satu orang yang mengerjakan semua modul memakai AI agent (Claude Code, Antigravity, atau alat sejenis) di dalam folder repo.
Aturan umum agent ada di `AGENTS.md`; spesifikasi ada di `docs/`. Karena itu prompt di bawah pendek: ia hanya menunjuk berkas yang harus dibaca.

## Berkas yang harus ada di repo sebelum mulai (agent membacanya sendiri dari folder)

| Berkas | Isi |
|---|---|
| `AGENTS.md`, `CLAUDE.md` | Aturan tampilan, keamanan, dan alur kerja agent |
| `docs/08-output-anggota5-dan-kontrak-integrasi.md` | Nama route yang disepakati dan kontrak antarmodul |
| `docs/09-pembagian-ui-dan-aturan-tampilan.md` dan `docs/ui-templates/` | Aturan UI dan kerangka halaman |
| `docs/01-aset-klasifikasi-akses.md` | Matriks akses dan kebijakan akun |
| `sql/01_schema.sql`, `sql/02_grants.sql` | Skema database dan hak akses |
| `docs/blackbox/export/fitur.csv` | 31 fitur dan kebutuhan fungsionalnya |
| `docs/blackbox/export/asumsi.md` | 23 perilaku yang harus dipenuhi kode |
| `docs/blackbox/export/data-uji.md` | Akun dan data seed yang harus dibuat seeder |
| `docs/blackbox/export/kasus-fungsional.csv`, `kasus-keamanan.csv` | 155 kasus uji (sebagai definisi "selesai") |
| `app-snippets/` dan `skeleton/ui/` (sudah disalin ke `app/`, `resources/`, `config/`, `routes/`) | `AuditLogger`, `UploadScanner`, layout, komponen, halaman publik |

## Aturan kerja untuk setiap fase

1. Satu fase = satu branch: `git checkout -b feature/solo-fase-N` dari `develop`.
2. Kirim prompt fase itu saja. Jangan menggabungkan dua fase.
3. Jika agent ingin memasang paket baru, **tahan dulu**. Cari nama persisnya di packagist.org (Composer) atau npmjs.com (npm); pastikan ada, terpelihara, dan jumlah unduhannya wajar. Agent kadang mengarang nama paket.
4. Baca perubahannya (`git diff`) sebelum commit. Jangan menyetujui perintah destruktif (`rm -rf`, `DROP`, `git push --force`).
5. Jalankan sendiri perintah verifikasi fase itu dan lihat halamannya di browser. Jangan percaya klaim "sudah berfungsi".
6. Commit dengan format `<tipe>(<modul>): <ringkas>`, push, tunggu Actions hijau, lalu merge ke `develop`.

## Prompt dasar (dipakai di semua fase)

```
Ikuti AGENTS.md. Kerjakan HANYA fase ini, jangan mengerjakan fase lain.
Sebelum menulis kode: baca berkas yang kusebut, lalu tulis rencana singkat (daftar berkas yang akan dibuat atau diubah) dan tunggu persetujuanku.
Setelah disetujui: kerjakan, jalankan perintah verifikasi, dan tempel hasil aslinya.
Akhiri dengan ringkasan: apa yang dibuat, apa yang BELUM diuji, dan keputusan yang kuambil sendiri.
Jangan mengubah resources/views/components, layouts, resources/css/app.css, atau config/navigation.php.
```

---

## Fase 1 — Database dan data uji

```
FASE 1: database dan seeder.
Baca: sql/01_schema.sql, sql/02_grants.sql, docs/blackbox/export/data-uji.md, docs/blackbox/export/asumsi.md, docs/08 bagian 2.
Tugas:
1. Ubah migration users bawaan Laravel dan buat migration untuk tabel lain sehingga hasilnya SAMA dengan sql/01_schema.sql (nama tabel dan kolom sama; induk sebelum anak; periksa timestamp migration tidak kembar).
2. Buat model Eloquent: $fillable eksplisit (role dan status TIDAK boleh ada di $fillable User), relasi, dan cast 'encrypted' untuk kolom bertanda [ENC].
3. Buat seeder yang membuat PERSIS akun, perusahaan, lowongan, lamaran, CV, dan persetujuan di docs/blackbox/export/data-uji.md. Seeder menolak berjalan di produksi. Password dari env SEED_PASSWORD (default UjiPortal#2026 hanya untuk lokal). Tanggal deadline relatif terhadap hari seeder dijalankan.
4. Pakai SQLite lokal jika MySQL tidak tersedia; tulis cara beralih di README.
Selesai bila: php artisan migrate:fresh --seed sukses; /lowongan menampilkan 10 lowongan dan halaman 2 menampilkan 2; php artisan test lulus.
```
**Periksa sendiri:** `php artisan migrate:fresh --seed`, `php artisan serve`, buka `/lowongan` dan `/lowongan?page=2`. Beranda menampilkan angka 12 dan 2.

## Fase 2 — Autentikasi dan akses (F-01 sampai F-06)

```
FASE 2: autentikasi dan akses.
Baca: docs/01 bagian 4, docs/08 (nama route), docs/blackbox/export/asumsi.md (A-01 sampai A-05, A-18), docs/blackbox/export/fitur.csv (F-01 sampai F-06), kasus-fungsional.csv dan kasus-keamanan.csv (baris F-01 sampai F-06 dan area Autentikasi dan Manajemen sesi), docs/ui-templates/form.blade.php.
Tugas: login, daftar (Mahasiswa, atau HR dengan nama perusahaan; persetujuan data wajib), logout, lupa dan reset password (tautan sekali pakai; pesan sama untuk email terdaftar maupun tidak), profil akun + ganti password, middleware alias 'role', pemeriksaan status (suspended ditolak; HR pending hanya melihat halaman menunggu verifikasi), pembatasan login 5 gagal per 15 menit dengan RateLimiter bawaan, 2FA TOTP (wajib untuk Admin dan HR bila REQUIRE_2FA=true), dan AuditLogger untuk login.success, login.failed, logout, serta ganti password.
Aturan khusus: JANGAN memasang starter kit (Breeze, Jetstream, Fortify) karena kelas bawaannya bentrok dengan aturan UI; tulis dengan fasilitas bawaan Laravel. Untuk TOTP, pilih satu pustaka yang benar-benar ada dan terpelihara; sebutkan nama persis dan alasannya SEBELUM memasang, lalu tunggu persetujuanku. Tanpa verifikasi email. Nama route sesuai docs/08.
Tulis feature test untuk kasus yang bisa diotomatisasi, dan sebutkan kasus yang hanya bisa diuji manual.
Selesai bila: php artisan test lulus, bash scripts/check-ui-consistency.sh OK, npm run build sukses.
```
**Periksa sendiri:** coba kasus TC-LGN-01 sampai 06 dan TC-REG-01 sampai 07 di browser.

## Fase 3 — Modul Admin (F-07 sampai F-11)

```
FASE 3: modul Admin.
Baca: docs/08, docs/blackbox/export/asumsi.md (A-06 sampai A-08), fitur.csv (F-07 sampai F-11), kasus-fungsional.csv dan kasus-keamanan.csv (baris terkait), docs/ui-templates/daftar.blade.php, detail.blade.php, dasbor.blade.php.
Tugas di routes/admin.php: dasbor, verifikasi mitra (setujui atau tolak dengan alasan maks 255), kelola pengguna (cari, suspend, aktifkan; tidak dapat suspend diri sendiri), moderasi lowongan (setujui, tolak dengan catatan maks 255, tutup), audit log (hanya baca, filter tanggal/aksi/pengguna). Setiap aksi memakai Policy, Form Request, dan AuditLogger::log(..., strict: true) untuk approve, reject, suspend. Dialog konfirmasi lewat data-confirm.
Selesai bila: php artisan test lulus, check-ui-consistency OK, npm run build sukses, dan route bernama sesuai docs/08 muncul di menu.
```

## Fase 4 — Modul HR/Mitra (F-12 sampai F-17)

```
FASE 4: modul HR.
Baca: docs/08, asumsi.md (A-09 sampai A-11, A-14, A-19, A-22, A-23), fitur.csv (F-12 sampai F-17), kasus-fungsional.csv dan kasus-keamanan.csv (baris terkait, termasuk IDOR dan XSS), docs/ui-templates/.
Tugas di routes/hr.php: profil perusahaan, kelola lowongan (buat, ubah, ajukan, hapus draft; lowongan berpelamar hanya dapat ditutup; judul maks 160; deadline tidak boleh lampau), daftar pelamar (hanya lowongan milik sendiri; NIM dan telepon tersamar sesuai A-14), ubah status lamaran (urutan sah sesuai A-10), unduh CV (hanya pemilik lowongan, hanya CV berstatus clean, tercatat cv.download, nama unduhan sesuai A-23), dasbor.
Wajib: Policy memeriksa role DAN kepemilikan di setiap aksi (jangan hanya menyembunyikan tombol).
Selesai bila: tes otorisasi (HR-A tidak dapat membuka data HR-B lewat ID di alamat) ada dan lulus, serta tiga perintah verifikasi lulus.
```

## Fase 5 — Modul Mahasiswa (F-18 sampai F-25)

```
FASE 5: modul Mahasiswa.
Baca: docs/08, asumsi.md (A-12, A-13, A-15, A-16), fitur.csv (F-18 sampai F-25), kasus-fungsional.csv dan kasus-keamanan.csv (baris terkait, termasuk area Unggah berkas), app/Services/UploadScanner.php.
Tugas di routes/mahasiswa.php: dasbor, profil (NIM dan telepon terenkripsi), unggah CV (hanya PDF, maks 5.242.880 byte, cek jenis berkas sebenarnya, nama acak, simpan di storage privat di luar public, pindai dengan UploadScanner; status error diperlakukan sebagai belum aman), cari lowongan, lamar (satu kali per lowongan, wajib CV dan persetujuan aktif, tolak lowongan kedaluwarsa atau ditutup, cegah kirim ganda), lamaran saya + tarik lamaran, persetujuan data (lihat, cabut, beri lagi, riwayat), hapus akun (konfirmasi password; akun dan CV dihapus; lamaran dianonimkan; catat di data_deletion_requests).
Selesai bila: tiga perintah verifikasi lulus dan CV tidak dapat dibuka lewat alamat langsung.
```

## Fase 6 — Integrasi dan pengerasan keamanan

```
FASE 6: integrasi dan pengerasan.
Baca: docs/blackbox/export/kasus-keamanan.csv (semua), docs/01, docs/05, nginx/portal.conf, .env.production.example.
Tugas: (1) periksa semua aksi sensitif memanggil AuditLogger dan tidak mencatat data pribadi; (2) pastikan setiap route modul memakai middleware auth dan role; (3) pastikan semua form memakai @csrf dan semua output {{ }}; (4) pastikan halaman galat 403, 404, 419, 429, 500 tampil tanpa detail teknis; (5) tulis feature test untuk setiap kasus di kasus-keamanan.csv yang bisa diotomatisasi dan buat daftar kasus yang hanya bisa diuji manual; (6) jalankan composer audit dan perbaiki masalah yang ditemukan; (7) laporkan apa pun di kode yang menyimpang dari docs/blackbox/export/asumsi.md.
Jangan menambah fitur baru. Selesai bila: php artisan test lulus, check-ui-consistency OK, npm run build sukses, composer audit bersih; daftar penyimpangan dan kasus manual ditulis di akhir.
```

## Fase 7 — Staging (sebagian besar pekerjaanmu, bukan agent)

Agent tidak dapat membeli server atau mengatur DNS. Kerjakan `docs/05` (rilis), `scripts/setup-server.sh`, lalu `scripts/verify-hardening.sh`. Prompt berikut hanya membantu menyiapkan berkas:

```
FASE 7: persiapan staging. Jangan menjalankan perintah ke server mana pun.
Baca: docs/05, docs/03, .env.production.example, scripts/.
Tugas: siapkan daftar langkah deploy yang tepat untuk repo ini (git pull, composer install --no-dev, php artisan migrate --force dengan akun migrasi, config:cache dan route:cache, npm run build, izin folder storage), periksa tidak ada rahasia di repo, dan buat README bagian "Deploy" yang bisa diikuti orang lain. Tulis juga daftar variabel .env yang harus diisi di server (tanpa nilai).
```

## Fase 8 — Pengujian blackbox dan perbaikan

Pengujian blackbox **kamu jalankan sendiri** dengan workbook `docs/blackbox/Blackbox-Testing-Portal-Magang.xlsx` (hasil aktual harus asli; dosen akan meminta demo langsung). Agent hanya membantu memperbaiki cacat. Satu prompt per cacat:

```
Perbaiki cacat berikut. Jangan mengubah hal lain.
ID cacat: BUG-<nn>   Kasus uji: TC-<...>   Tingkat: <Kritis|Tinggi|Sedang|Rendah>
Deskripsi: <apa yang terjadi>   Hasil diharapkan: <dari kasus uji>
Langkah reproduksi: <langkah>
Tulis dulu tes yang gagal karena cacat ini (bila bisa diotomatisasi), perbaiki, tunjukkan tes lulus, lalu sebutkan kasus lain di sekitarnya yang perlu diuji ulang (regresi).
```

---

## Jika agent melenceng

| Gejala | Tindakan |
|---|---|
| Mengerjakan fase lain atau fitur tambahan | Hentikan, `git restore .`, kirim ulang prompt dengan kalimat "HANYA fase ini" |
| Membuat komponen atau warna sendiri | Tolak; ingatkan butir 8 di AGENTS.md |
| Memasang starter kit atau paket tak dikenal | Tolak; minta nama paket dan alasannya, periksa di packagist.org |
| Mengatakan "sudah berfungsi" tanpa hasil perintah | Minta ia menjalankan perintah verifikasi dan menempel keluarannya |
| Konteks terlalu panjang dan agent mulai lupa aturan | Mulai sesi baru, dan awali dengan "Baca AGENTS.md dan docs/12" |
| Kuota habis | Tunggu reset; kecilkan tugas per prompt (satu halaman atau satu fitur) |

---

## Pengaturan khusus Antigravity IDE

**Aturan proyek (sekali saja):** di Antigravity IDE klik `...` di pojok kanan atas panel → **Customizations** → bagian **Rules** → tombol **+ Workspace**. Nama: `aturan-portal`. Isi:

```
Proyek: Portal Lowongan Magang dan Kerja (Laravel 12, Blade, Tailwind 4).
Sebelum menulis kode apa pun, baca AGENTS.md di akar repo dan docs/12-prompt-membangun-website.md, lalu ikuti seluruh aturannya.
Kerjakan hanya fase yang diminta. Jangan memasang paket baru sebelum menyebut nama persis dan alasannya dan menunggu persetujuanku.
Jangan mengubah resources/views/components, resources/views/layouts, resources/css/app.css, resources/js/app.js, config/navigation.php.
Jangan menjalankan perintah destruktif (rm -rf, DROP, git push --force).
Sebelum menyatakan selesai, jalankan bash scripts/check-ui-consistency.sh, npm run build, php artisan test dan tempel hasil aslinya.
Jujur: sebutkan apa yang belum teruji.
```

**Memberi berkas ke agent:** tidak perlu mengunggah. Di kotak pesan panel agent ketik `@`, lalu pilih berkas dari repo (mis. `@AGENTS.md`, `@docs/12-prompt-membangun-website.md`, `@docs/blackbox/export/asumsi.md`). Berkas `.xlsx` sulit dibaca agent; gunakan versi teks di `docs/blackbox/export/`.

**Kebijakan keamanan agent:** pada layar pengaturan awal pilih **Review-driven development**, dan jangan membuat agent menjalankan perintah terminal otomatis tanpa persetujuan. Jangan memakai perintah `/goal` (menjalankan tugas sampai selesai tanpa jeda) untuk fase pembangunan.

**Memeriksa paket sebelum disetujui:** buka packagist.org (Composer) atau npmjs.com (npm), cari nama persis yang disebut agent. Paket yang wajar: halamannya ada, namanya sama persis, repositori GitHub-nya sesuai, terakhir diperbarui dalam setahun terakhir, dan jumlah unduhannya ribuan atau lebih. Nama yang tidak ditemukan = agent mengarang; tolak.
