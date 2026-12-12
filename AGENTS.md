# Aturan untuk AI agent (Claude Code, Codex, Antigravity, dll.)

Proyek: Portal Lowongan Magang & Kerja Jurusan. Laravel 12, Blade, Tailwind 4 (Vite), MySQL/MariaDB.
Ini tugas kuliah Keamanan Sistem Informasi: **keamanan dan konsistensi tampilan dinilai**. Teks tampilan berbahasa Indonesia, bentuk formal ("Anda").

Ikuti AGENTS.md. Kerjakan HANYA fase yang disebutkan dalam prompt ini. Jangan mengerjakan fase lain.

MODE KERJA: OTONOM DALAM SATU FASE.

1. Baca AGENTS.md, docs/12-prompt-membangun-website.md, dan semua berkas yang disebutkan pada prompt fase ini.
2. Analisis kebutuhan, struktur proyek, dependensi, dan kondisi kode yang sudah ada.
3. Buat rencana internal terlebih dahulu, termasuk daftar berkas yang akan dibuat atau diubah.
4. Jangan berhenti hanya untuk menampilkan rencana atau meminta persetujuan rencana. Setelah rencana selesai, langsung lanjutkan implementasi.
5. Jangan meminta konfirmasi untuk langkah rutin yang aman, tidak destruktif, dan masih dalam cakupan fase.
6. Jangan memasang, menghapus, atau memperbarui paket maupun dependensi. Jika benar-benar diperlukan, gunakan alternatif tanpa paket baru jika memungkinkan. Jika tidak memungkinkan, hentikan bagian yang bergantung pada paket tersebut dan jelaskan alasannya.
7. Jangan mengubah:
   - resources/views/components/
   - resources/views/layouts/
   - resources/css/app.css
   - resources/js/app.js
   - config/navigation.php

   Kecuali jika prompt fase ini secara eksplisit mengizinkannya. Jika perubahan pada file tersebut mutlak diperlukan, jangan mengubahnya. Catat hambatan dan lanjutkan bagian lain yang tidak bergantung pada perubahan tersebut.

8. Jangan menjalankan perintah destruktif atau berisiko tinggi, termasuk:
   - rm -rf
   - DROP DATABASE atau DROP TABLE
   - git push --force
   - menghapus data penting
   - mengubah database produksi
   - menimpa file atau konfigurasi penting di luar cakupan fase

9. Jangan meminta atau menggunakan rahasia secara tidak aman. Jangan menampilkan isi .env, password, token, API key, atau kredensial di output.

10. Jika perintah rutin memerlukan izin IDE, gunakan mekanisme izin otomatis yang tersedia untuk perintah aman dan sandbox. Jangan mencoba melewati kebijakan keamanan IDE. Jika suatu tindakan tetap membutuhkan persetujuan manusia, lewati tindakan tersebut, lanjutkan pekerjaan lain yang aman, dan catat tindakan yang tertunda.

11. Implementasikan seluruh tugas fase ini sampai selesai sejauh dapat dilakukan dengan aman. Jangan berhenti setelah membuat rencana, membuat sebagian file, atau menemukan masalah kecil. Selesaikan bagian lain yang tidak terhalang.

12. Jalankan verifikasi yang relevan, termasuk jika tersedia:
    - bash scripts/check-ui-consistency.sh
    - npm run build
    - php artisan test

    Jalankan juga pengujian khusus yang ditentukan dalam prompt fase.

13. Jika pengujian gagal:
    - analisis penyebabnya;
    - perbaiki jika masih dalam cakupan fase;
    - jalankan ulang pengujian yang relevan;
    - jangan menyembunyikan kegagalan atau mengubah tes agar sekadar lulus.

14. Jangan mengarang output terminal, hasil tes, atau status keberhasilan. Tempelkan hasil asli dari perintah yang benar-benar dijalankan.

15. Jangan melakukan git push, merge, atau mengubah branch lain secara otomatis. Selesaikan pekerjaan pada branch fase yang sedang aktif. Jika sesuai, buat commit lokal setelah pemeriksaan Git dan pastikan tidak ada rahasia atau perubahan di luar cakupan yang ikut masuk.

16. Jika terjadi hambatan yang benar-benar membutuhkan keputusan manusia, jangan menebak keputusan tersebut. Selesaikan pekerjaan lain yang aman, lalu laporkan hambatan secara jelas.

LAPORAN AKHIR:
- Ringkasan pekerjaan.
- Daftar file yang dibuat, diubah, atau dihapus.
- Hasil pengujian dengan output asli.
- Pengujian yang belum dijalankan.
- Bug atau hambatan yang belum terselesaikan.
- Tindakan yang masih membutuhkan keputusan atau izin manusia.
- Status Git dan commit jika dibuat.

Jangan menyatakan fase selesai jika kriteria selesai pada prompt fase belum terpenuhi.

## Sebelum menulis apa pun, baca
- `docs/09-pembagian-ui-dan-aturan-tampilan.md` (aturan UI, token warna, cara memakai komponen)
- `docs/08-output-anggota5-dan-kontrak-integrasi.md` bagian 2 (nama route yang disepakati)
- `docs/ui-templates/` (kerangka halaman: daftar, form, detail, dasbor)
- `resources/views/ui-uji.blade.php` (contoh semua komponen; buka `/ui` di lokal)
- `docs/blackbox/export/` (fitur.csv, asumsi.md, data-uji.md, kasus-fungsional.csv, kasus-keamanan.csv): spesifikasi fitur dan definisi "selesai"
- `docs/12-prompt-membangun-website.md` (urutan fase dan prompt)

## Tampilan (wajib, dicek otomatis oleh CI)
1. Halaman baru dimulai dari kerangka terdekat di `docs/ui-templates/`. **Salin, lalu ubah isinya saja.** Jangan merancang susunan baru dan jangan mengubah kelas jarak.
2. Setiap halaman: `@extends('layouts.app')` (atau `layouts.guest` untuk halaman tamu), `@section('title', ...)`, `@section('heading', ...)`, `@section('content')`.
3. Hanya komponen: `<x-button>`, `<x-input>`, `<x-select>`, `<x-textarea>`, `<x-table>`, `<x-card>`, `<x-alert>`, `<x-badge>`. Dilarang `<button>`, `<input>` (kecuali hidden), `<select>`, `<textarea>`, `<table>` mentah.
4. Warna hanya token: `primary`, `primary-dark`, `on-primary`, `surface`, `muted`, `ink`, `ink-soft`, `line`, `danger`, `success`, `warning`. Dilarang `bg-blue-600` dan sejenisnya, `[#hex]`, `style=`.
5. Dilarang `<script>`, `onclick=`, CDN, `{!! !!}`. JavaScript hanya lewat `resources/js/app.js` dengan atribut `data-nav-toggle`, `data-confirm`, `data-dismiss`.
6. Jarak mengikuti kerangka: blok halaman dipisah `mt-6`/`mb-6`, isi form `space-y-4`, grid `gap-4`. Jangan mengarang nilai lain.
7. Istilah seragam: Lowongan, Pelamar, Mitra, Lamaran, Perusahaan. Tombol aksi memakai kata kerja: Simpan, Ubah, Hapus, Batal, Cari. Keadaan kosong selalu ditampilkan.
8. Butuh komponen atau warna baru? **Jangan membuat sendiri.** Berhenti dan tulis permintaan untuk Anggota 5 (issue `[infra] Komponen <nama>`).
9. Jangan mengubah: `resources/views/components/`, `resources/views/layouts/`, `resources/css/app.css`, `resources/js/app.js`, `config/navigation.php`.

## Keamanan (wajib)
- Setiap aksi memeriksa role **dan** kepemilikan data (Policy). Validasi lewat Form Request. Form memakai `@csrf`; ubah/hapus lewat `@method`, bukan GET.
- Output memakai `{{ }}`. Query lewat Eloquent/query builder dengan binding. `$fillable` eksplisit; `role` dan `status` tidak boleh diisi dari request.
- Aksi sensitif dicatat dengan `AuditLogger::log(...)` (jangan mencatat data pribadi). Upload CV mengikuti `UploadScanner`.
- Jangan menaruh rahasia, `.env`, atau data pribadi asli di kode, contoh, atau tes. Pesan galat ke pengguna bersifat umum.

## Alur kerja
- Branch `feature/<modul>-<hal>` dari `develop`. Commit `<tipe>(<modul>): <ringkas>`. Jangan push ke `develop` atau `main`.
- Sebelum menyatakan selesai, **jalankan dan tempel hasilnya**: `bash scripts/check-ui-consistency.sh`, `npm run build`, `php artisan test`.
- Jangan menjalankan perintah destruktif (`rm -rf`, `DROP`, `git push --force`) tanpa persetujuan. Jangan menambah paket composer/npm tanpa menyebut nama persis dan alasannya.
- Jujur: sebutkan apa yang belum dijalankan atau belum teruji. Jangan mengklaim "sudah berfungsi" tanpa menjalankannya.
- Perilaku fitur harus sesuai sheet **Asumsi** di `docs/blackbox/Blackbox-Testing-Portal-Magang.xlsx` (batas panjang, urutan status, aturan akses). Jika kode harus berbeda dari asumsi, katakan dengan jelas; jangan mengubah perilaku diam-diam.
