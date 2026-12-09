# 11 — Blackbox Testing (ketentuan dosen)

Sumber: *Modul Pedoman Penyusunan Blackbox Testing untuk Pengujian Fungsional dan Keamanan Website* (Mata Kuliah Keamanan Sistem Informasi, Semester Gasal 2026/2027).
Berkas kerja: `docs/blackbox/Blackbox-Testing-Portal-Magang.xlsx` (11 sheet). **Judul laporan:**

> **BlackBox Testing**
> **Studi Kasus :** Portal lowongan magang dan kerja jurusan berbasis Laravel 12 dengan autentikasi dua faktor (2FA), verifikasi mitra, moderasi lowongan, dan unggah CV aman.

## 1. Ketentuan inti dari dosen

- Pengujian **hanya lewat antarmuka** (tanpa melihat kode), pada website buatan sendiri, di komputer lokal atau server uji milik sendiri. Menguji situs lain tanpa izin dapat berakibat nilai nol komponen keamanan.
- Whitebox, code review, dan penetration testing mendalam **di luar lingkup** pedoman ini.
- Laporan wajib 8 bagian berurutan: Pendahuluan, Perencanaan, Kasus uji fungsional, Kasus uji keamanan, Hasil eksekusi, Laporan cacat, Analisis dan kesimpulan, Lampiran.
- Minimal 2 teknik desain kasus uji (EP, BVA, Decision Table, State Transition, Error Guessing). Error Guessing tidak boleh satu-satunya.
- Kasus uji wajib punya data uji konkret dan hasil diharapkan; wajib ada jalur normal **dan** negatif.
- **Enam area keamanan** wajib: autentikasi, otorisasi, validasi input, manajemen sesi, unggah berkas, penanganan error.
- Batas minimum rubrik: tiap fitur berprioritas Tinggi minimal **5** kasus uji; bagian keamanan minimal **15** kasus. Bila tidak terpenuhi, nilai komponen maksimal tingkat Cukup.
- Hasil aktual ditulis jujur. Kasus Gagal wajib bukti dan laporan cacat; temuan keamanan minimal berat Tinggi; cacat Kritis dan Tinggi wajib diperbaiki, diuji ulang, dan dicek regresinya.

## 2. Pemetaan rubrik (100 poin) ke yang sudah disiapkan

| Komponen | Bobot | Dijawab oleh | Yang masih harus dilakukan tim |
|---|---|---|---|
| Perencanaan dan identifikasi fitur | 10 | Sheet Perencanaan: 31 fitur, peran, prioritas dengan alasan, teknik | Cocokkan dengan fitur yang benar-benar jadi; ubah bila ada fitur yang berubah |
| Desain kasus uji dan teknik | 20 | 123 kasus fungsional + 32 keamanan, 5 teknik, jalur normal dan negatif | Tinjau dan lengkapi kasus yang spesifik pada implementasi kalian |
| Cakupan fungsional | 15 | Setiap fitur punya kasus; 18 fitur Tinggi masing-masing minimal 5 | Pastikan kasus sesuai perilaku nyata |
| Pengujian keamanan | 20 | 32 kasus di 6 area (autentikasi 5, otorisasi 7, validasi 7, sesi 4, unggah 5, error 4) | Jalankan semuanya, termasuk yang berlingkungan Staging |
| Eksekusi dan bukti | 15 | Kolom Hasil aktual, Status, Bukti, Penguji, Tanggal; kolom Cek otomatis | **Menjalankan pengujian sungguhan** dan mengambil tangkapan layar |
| Analisis dan tindak lanjut | 10 | Sheet Rekap, Laporan Cacat, Cek Kesiapan | Menulis analisis penyebab, perbaikan, uji ulang, dan cek regresi |
| Kualitas laporan dan orisinalitas | 10 | Struktur 8 bagian di sheet Petunjuk | Menulis laporan dengan kalimat sendiri; orisinalitas tidak bisa diwakilkan alat |

## 3. Tugas tiap anggota

Penguji bergilir: modul tiap anggota diuji oleh anggota lain supaya hasil independen dan bisa diulang orang lain.

| Pemilik modul | Fitur | Kasus (fungsional + keamanan) | Diuji oleh |
|---|---|---|---|
| **Anggota 1** (Autentikasi) | F-01 Login, F-02 Registrasi, F-03 Logout dan manajemen sesi, F-04 Lupa dan reset password, F-05 Autentikasi dua faktor (2FA), F-06 Profil akun dan ganti password | 25 + 10 | Anggota 2 |
| **Anggota 2** (Admin) | F-07 Verifikasi mitra, F-08 Kelola pengguna, F-09 Moderasi lowongan, F-10 Audit log, F-11 Dasbor admin | 21 + 2 | Anggota 3 |
| **Anggota 3** (HR/Mitra) | F-12 Profil perusahaan, F-13 Kelola lowongan (CRUD), F-14 Daftar pelamar, F-15 Ubah status lamaran, F-16 Unduh CV pelamar, F-17 Dasbor HR | 27 + 9 | Anggota 4 |
| **Anggota 4** (Mahasiswa) | F-18 Profil mahasiswa, F-19 Unggah CV, F-20 Cari lowongan (mahasiswa), F-21 Lamar lowongan, F-22 Lamaran saya dan tarik lamaran, F-23 Persetujuan data pribadi (consent), F-24 Hapus akun, F-25 Dasbor mahasiswa | 30 + 6 | Anggota 5 |
| **Anggota 5** (Publik dan Infra) | F-26 Beranda publik, F-27 Daftar lowongan publik, F-28 Detail lowongan publik, F-29 Halaman galat, F-30 Navigasi dan tampilan responsif, F-31 HTTPS dan pembatasan laju | 20 + 5 | Anggota 1 |

Tiap anggota mengerjakan tiga peran sekaligus:

1. **Sebagai pemilik modul:** konfirmasi tiap baris di sheet Asumsi yang menjadi tanggung jawabnya ("Sesuai implementasi" atau "Diubah", dicatat di Log Perubahan **sebelum** eksekusi); memperbaiki cacat modulnya dan mengisi uji ulang.
2. **Sebagai penguji:** menjalankan semua kasus modul yang ditugaskan kepadanya (Anggota 2 menguji Autentikasi, Anggota 3 menguji Admin, Anggota 4 menguji HR/Mitra, Anggota 5 menguji Mahasiswa, Anggota 1 menguji Publik dan Infra), mengisi Hasil aktual, Status, Bukti, Tanggal, dan membuat baris Laporan Cacat untuk yang gagal.
3. **Sebagai penulis laporan:** satu bab per modul (kasus uji, hasil, analisis modulnya).

**Tambahan khusus Anggota 5:** (a) seeder harus membuat persis akun dan data di sheet *Data Uji*; (b) staging hidup untuk kasus berlingkungan Staging (TC-INF-01..05, TC-SEC-UPL-04); (c) mengunci rencana (commit + tag `blackbox-rencana-v1`); (d) menyatukan sheet, rekap, dan Cek Kesiapan; (e) menyiapkan demo.

## 4. Urutan kerja

1. **Konfirmasi asumsi** (sheet Asumsi) dan lengkapi sheet Lingkungan. Tinjau kasus modul masing-masing; perbaiki sebelum lanjut.
2. **Kunci rencana:** `git add docs/blackbox && git commit -m "docs(infra): kunci rencana blackbox testing" && git tag blackbox-rencana-v1 && git push --tags`. Bukti bahwa Hasil diharapkan ditulis sebelum Hasil aktual terlihat (kesalahan yang disebut dosen).
3. **Siapkan data:** seeder + berkas uji (sheet Data Uji) + staging.
4. **Eksekusi** (hari berbeda untuk tiap penguji). Urutan dalam satu modul mengikuti catatan di Prakondisi (mis. TC-TFA-05 sebelum tes admin lain; TC-HPS-02 dan 05 sebelum 01).
5. **Laporan cacat** untuk setiap Gagal.
6. **Perbaikan** cacat Kritis dan Tinggi lewat PR, lalu **uji ulang** kasus yang gagal **dan** kasus di sekitarnya (regresi).
7. **Rekap dan Cek Kesiapan** harus Terpenuhi semua (kecuali peringatan yang memang sengaja diterima, dengan alasan).
8. **Laporan** 8 bagian, lalu latihan demo.

## 5. Hubungan dengan dokumen lain

- `docs/07-template-pentest.md` (ZAP, sqlmap, lynis) adalah **bukti tambahan Indeks KAMI** (butir 6.30, 6.31). Pedoman dosen menyebut penetration testing mendalam di luar lingkup, jadi alat otomatis **tidak** dipakai sebagai isi laporan blackbox. Keduanya hanya boleh dijalankan pada staging milik sendiri.
- Perbaikan hasil blackbox ikut memperkuat butir Indeks KAMI 6.26, 6.30, dan 6.31.
- Perilaku yang diuji berasal dari `docs/01` (kebijakan), `docs/08` (kontrak) dan `AGENTS.md`. Mengubah perilaku fitur berarti mengubah Asumsi dan Log Perubahan.

## 6. Kesalahan umum menurut dosen, dan cara workbook mencegahnya

| Kesalahan | Pencegahan |
|---|---|
| Semua kasus lulus tanpa temuan | Cek Kesiapan menampilkan peringatan; siapkan demo langsung 2 sampai 3 kasus |
| Hasil aktual disalin dari harapan | Kolom Cek menandai hasil yang identik |
| Hasil diharapkan ditulis setelah melihat hasil aktual | Kunci rencana (tag Git) dan Log Perubahan "Sesudah eksekusi" terhitung |
| Pengujian keamanan hanya satu kasus injeksi di form login | 32 kasus di 6 area |
| Tangkapan layar tidak menunjukkan data dan waktu | Aturan bukti di sheet Petunjuk |
| Laporan antarkelompok hampir identik | Kasus dan data berasal dari rancangan portal ini; wajib dilengkapi hasil nyata dan analisis sendiri |
