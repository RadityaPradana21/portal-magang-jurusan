# Aturan untuk AI agent (Claude Code, Codex, Antigravity, dll.)

Proyek: Portal Lowongan Magang & Kerja Jurusan. Laravel 12, Blade, Tailwind 4 (Vite), MySQL/MariaDB.
Ini tugas kuliah Keamanan Sistem Informasi: **keamanan dan konsistensi tampilan dinilai**. Teks tampilan berbahasa Indonesia, bentuk formal ("Anda").

# Aturan AI Agent - Portal Magang Jurusan

## 1. Konteks Proyek
Proyek: Portal Lowongan Magang dan Kerja.
Teknologi: Laravel 12, Blade, Tailwind CSS 4.

Sebelum mengerjakan tugas:
1. Baca AGENTS.md di akar repository.
2. Baca docs/12-prompt-membangun-website.md.
3. Baca dokumentasi lain yang relevan dengan fase atau tugas yang diminta.
4. Pahami struktur, pola kode, dan implementasi yang sudah ada sebelum membuat perubahan.

## 2. Alur Kerja
- Kerjakan hanya fase atau tugas yang secara eksplisit diminta.
- Sebelum mengubah kode, berikan rencana singkat yang berisi:
  - tujuan perubahan;
  - file yang akan dibuat atau diubah;
  - pendekatan implementasi;
  - pengujian yang akan dijalankan.
- Tunggu persetujuan saya sebelum mulai mengubah kode.
- Setelah disetujui, implementasikan hanya sesuai rencana.
- Jangan memperluas cakupan pekerjaan tanpa persetujuan.
- Jangan menghapus atau mengganti implementasi yang sudah ada tanpa alasan yang jelas dan persetujuan jika perubahan tersebut berdampak besar.

## 3. Batas Perubahan
Jangan mengubah file atau direktori berikut kecuali saya memberikan izin secara eksplisit:

- resources/views/components/
- resources/views/layouts/
- resources/css/app.css
- resources/js/app.js
- config/navigation.php

Jika tugas membutuhkan perubahan pada salah satu bagian tersebut, jelaskan alasannya dan tunggu persetujuan saya.

## 4. Paket dan Dependensi
- Jangan memasang, menghapus, atau memperbarui paket maupun dependensi secara otomatis.
- Sebutkan nama paket atau dependensi secara persis, tujuan, alasan, dan dampaknya.
- Tunggu persetujuan saya sebelum menjalankan perubahan dependensi.

## 5. Keamanan dan Perintah Berisiko
- Jangan menjalankan perintah destruktif tanpa persetujuan saya.
- Dilarang menjalankan rm -rf, DROP DATABASE, DROP TABLE, git push --force, atau perintah sejenis yang berisiko menghapus data atau riwayat.
- Jangan mengubah database produksi.
- Jangan menampilkan, menyalin, atau memasukkan password, token, API key, maupun rahasia dari file .env ke kode, log, dokumentasi, atau output.
- Jangan menonaktifkan autentikasi, otorisasi, validasi, proteksi CSRF, atau kontrol keamanan hanya agar pengujian berhasil.
- Gunakan prinsip least privilege dan validasi input pada setiap fitur yang relevan.

## 6. Kualitas Implementasi
- Ikuti struktur dan pola kode yang sudah digunakan proyek.
- Hindari duplikasi kode dan perubahan yang tidak berkaitan dengan tugas.
- Jangan mengarang hasil pengujian, output terminal, atau status implementasi.
- Jika menemukan konflik antaraturan atau dokumentasi, jelaskan konflik tersebut dan minta keputusan sebelum mengambil tindakan yang berdampak besar.

## 7. Verifikasi
Sebelum menyatakan tugas selesai:
- Jalankan pemeriksaan yang relevan dengan perubahan.
- Jika tersedia dan sesuai dengan tugas, jalankan:
  - bash scripts/check-ui-consistency.sh
  - npm run build
  - php artisan test
- Jika suatu perintah tidak tersedia, gagal, atau tidak relevan, jelaskan alasannya.
- Tempelkan output terminal yang benar-benar dihasilkan.
- Jangan menyatakan pemeriksaan berhasil jika belum dijalankan atau hasilnya gagal.

## 8. Laporan Akhir
Setelah pekerjaan selesai, laporkan:
1. Ringkasan perubahan.
2. File yang dibuat, diubah, atau dihapus.
3. Pemeriksaan dan pengujian beserta hasil sebenarnya.
4. Hal yang belum teruji atau masih bermasalah.
5. Keputusan atau tindakan yang masih membutuhkan persetujuan saya.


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
