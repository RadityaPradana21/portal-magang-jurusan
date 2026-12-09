# Data uji yang harus dibuat seeder dan disiapkan penguji

Sumber: sheet 'Data Uji' di Blackbox-Testing-Portal-Magang.xlsx. Seeder harus membuat PERSIS data ini.


### A. Akun uji (dibuat oleh seeder; password lokal: UjiPortal#2026)


**PERINGATAN:** password ini khusus lokal. Di staging, buat password terpisah dan simpan di pengelola password tim, bukan di berkas ini.

| Email | Peran | Kondisi awal | Dipakai oleh kasus | Catatan |
|---|---|---|---|---|
| admin@portal.test | Admin | 2FA belum aktif | TC-TFA-05 (jalankan pertama), semua kasus Admin | Setelah TC-TFA-05 selesai, admin login dengan kode 2FA |
| hr1@portal.test | HR | PT Maju Jaya, terverifikasi | TC-LWG, TC-PLM, TC-STS, TC-CVH, TC-PRH, TC-DSH |  |
| hr2@portal.test | HR | CV Karya Digital, terverifikasi | TC-TFA-01..04, TC-STS-05, TC-CVH-03 | Perlu aplikasi authenticator |
| hr3@portal.test | HR | PT Karya Baru, menunggu verifikasi | TC-LGN-06, TC-VMT-01, TC-SEC-OTO-07 |  |
| hr4@portal.test | HR | CV Uji Dua, menunggu verifikasi | TC-VMT-03, TC-VMT-04, TC-VMT-05 |  |
| mhs1@portal.test | Mahasiswa | Profil, CV, dan persetujuan lengkap | TC-LGN, TC-SES, TC-LMR, TC-CNS, TC-LMS, TC-CRI |  |
| mhs2@portal.test | Mahasiswa | Profil, CV, dan persetujuan lengkap | TC-LMR-05/06, TC-LMS-02, TC-SEC-AUT-01..03 |  |
| mhs3@portal.test | Mahasiswa | Profil, CV, dan persetujuan lengkap | TC-USR-01..03, TC-STS-03/04 |  |
| mhs4@portal.test | Mahasiswa | Belum punya CV | TC-CVU, TC-SEC-UPL |  |
| mhs5@portal.test | Mahasiswa | Belum punya CV | TC-LMR-03, TC-SEC-VAL-05 |  |
| reset@portal.test | Mahasiswa | Aktif | TC-RST-01, TC-RST-03 | Password berubah setelah TC-RST-03 |
| ganti@portal.test | Mahasiswa | Aktif | TC-PRF-01, TC-PRF-02 | Password berubah setelah TC-PRF-01 |
| hapus@portal.test | Mahasiswa | Punya CV dan 1 lamaran ke Magang DevOps | TC-HPS-01..05 | Urutan: HPS-02, HPS-05, HPS-01, HPS-03, HPS-04 |
| suspend: gunakan mhs3 | - | - | - | Tidak ada akun khusus; TC-USR-03 mengaktifkan kembali mhs3 |

### B. Lowongan yang harus ada di data seed

| Judul | Perusahaan | Jenis dan status | Dipakai oleh kasus | Catatan |
|---|---|---|---|---|
| Magang Web Developer | PT Maju Jaya | magang, terbit, deadline lebih dari 7 hari lagi | BRD, LST, DTL, PLM, STS, LMR-02, CVH | Dilamar mhs1, mhs2, mhs3 |
| Staf Jaringan | CV Karya Digital | kerja, terbit | LST, STS-05, CVH-03, OTO-04/05 | Dilamar mhs2 (accepted), mhs3 (withdrawn) |
| Magang UI/UX | PT Maju Jaya | magang, terbit | PLM-04, STS-03 | mhs1 shortlisted, mhs3 interview |
| Junior Data Analyst | CV Karya Digital | kerja, terbit | TC-LMS-01 | mhs1 submitted |
| Magang Mobile Developer | PT Maju Jaya | magang, terbit | TC-PLM-03, TC-CNS-03/04 | Tanpa pelamar |
| Programmer Backend PHP | CV Karya Digital | kerja, terbit | LST (pengisi) |  |
| Magang QA Tester | PT Maju Jaya | magang, terbit | TC-LMR-01 |  |
| Staf IT Support | CV Karya Digital | kerja, terbit | LST (pengisi) |  |
| Magang Cyber Security | PT Maju Jaya | magang, terbit | TC-LMR-05 |  |
| Admin Sistem Informasi | CV Karya Digital | kerja, terbit | LST (pengisi) |  |
| Magang DevOps | PT Maju Jaya | magang, terbit | TC-LMR-06, TC-HPS-04 | hapus@ submitted |
| Frontend Developer | CV Karya Digital | kerja, terbit | TC-MOD-05 | Ditutup oleh TC-MOD-05 |
| Data Analyst Intern | PT Maju Jaya | magang, pending_review | TC-MOD-01, TC-AUD-03 |  |
| Magang Konten Digital | CV Karya Digital | magang, pending_review | TC-MOD-02 |  |
| Staf Administrasi | PT Maju Jaya | kerja, pending_review | TC-MOD-03/04, TC-LST-06 | Tetap menunggu (hanya ditolak validasi) |
| Admin Gudang | CV Karya Digital | kerja, draft | TC-LST-06 |  |
| Staf Marketing | PT Maju Jaya | kerja, rejected | TC-LST-06 |  |
| Magang Desain Grafis | PT Maju Jaya | magang, closed | TC-LST-06 |  |
| Programmer Lawas | CV Karya Digital | kerja, terbit, deadline kemarin | TC-LST-06, TC-LMR-04 |  |

**Total lowongan layak tayang = 12 (12 baris pertama); mitra terverifikasi = 2 (hr1 dan hr2).**


### B2. Lamaran yang harus ada di data seed

| Pelamar | Lowongan | Status awal | Dipakai oleh kasus | Catatan |
|---|---|---|---|---|
| mhs1@portal.test | Magang Web Developer | submitted | TC-STS-01, TC-PLM-02/04, TC-CVH, TC-LMR-02 |  |
| mhs2@portal.test | Magang Web Developer | reviewed | TC-STS-02 |  |
| mhs3@portal.test | Magang Web Developer | submitted | TC-STS-04 | Tidak diubah oleh tes lain |
| mhs1@portal.test | Magang UI/UX | shortlisted | TC-PLM-04 |  |
| mhs3@portal.test | Magang UI/UX | interview | TC-STS-03 |  |
| mhs2@portal.test | Staf Jaringan | accepted | TC-STS-05, TC-LMS-02 |  |
| mhs3@portal.test | Staf Jaringan | withdrawn | TC-CVH-03 |  |
| mhs1@portal.test | Junior Data Analyst | submitted | TC-LMS-01 |  |
| hapus@portal.test | Magang DevOps | submitted | TC-HPS-04 |  |

### B3. Data pendukung seed

| Data | Isi |  | Dipakai oleh kasus | Catatan |
|---|---|---|---|---|
| Perusahaan | PT Maju Jaya (hr1, terverifikasi); CV Karya Digital (hr2, terverifikasi); PT Karya Baru (hr3, menunggu); CV Uji Dua (hr4, menunggu) |  | TC-VMT, TC-BRD-01 (mitra terverifikasi = 2) |  |
| Profil mahasiswa | mhs1 sampai mhs3 dan hapus: NIM, telepon, prodi, angkatan terisi; NIM dan telepon terenkripsi |  | TC-PLM-02/04 | NIM contoh 22082010001, 22082010002, dst. |
| CV | mhs1, mhs2, mhs3, hapus: satu CV PDF contoh berstatus pemindaian clean; mhs4, mhs5, reset, ganti tanpa CV |  | TC-CVH, TC-LMR-03, TC-CVU | Seeder menyalin satu PDF contoh ke storage privat dengan nama acak dan sha256 |
| Persetujuan | mhs1, mhs2, mhs3, hapus: pengolahan_profil dan berbagi_cv_ke_mitra aktif versi v1 |  | TC-CNS, TC-LMR |  |
| Waktu | Deadline lowongan layak tayang: 7 sampai 60 hari ke depan; 'Programmer Lawas': kemarin |  | TC-LST-06, TC-LMR-04 | Dihitung relatif terhadap tanggal seeder dijalankan |

### C. Berkas uji yang disiapkan (Git Bash)

| Berkas | Cara membuat |  | Dipakai oleh kasus | Catatan |
|---|---|---|---|---|
| cv-valid.pdf | Pakai PDF apa pun sekitar 200 KB tanpa data pribadi asli |  | TC-CVU-01 |  |
| cv-batas.pdf | cp cv-valid.pdf cv-batas.pdf && truncate -s 5242880 cv-batas.pdf |  | TC-CVU-02 | Tepat 5.242.880 byte |
| cv-lebih1.pdf | cp cv-valid.pdf cv-lebih1.pdf && truncate -s 5242881 cv-lebih1.pdf |  | TC-CVU-03 | Tepat 5.242.881 byte |
| cv.docx | Simpan dokumen Word apa pun sebagai cv.docx |  | TC-CVU-04 |  |
| kosong.pdf | : > kosong.pdf |  | TC-CVU-05 | 0 byte |
| palsu.pdf | echo 'ini bukan pdf' > palsu.pdf |  | TC-CVU-06 |  |
| cv.pdf.php | printf '<?php echo 1; ?>' > cv.pdf.php |  | TC-SEC-UPL-01 | Isi tidak berbahaya |
| shell.php | printf '<?php echo 1; ?>' > shell.php |  | TC-SEC-UPL-02 | Isi tidak berbahaya |
| setup.exe | printf 'MZ' > setup.exe |  | TC-SEC-UPL-03 | Berkas tiruan, bukan program |
| eicar.pdf | printf '%s' 'X5O!P%@AP[4\PZX54(P^)7CC)7}$EICAR-STANDARD-ANTIVIRUS-TEST-FILE!$H+H*' > eicar.pdf |  | TC-SEC-UPL-04 | String uji antivirus standar, tidak berbahaya. Antivirus laptop akan menghapusnya: buat di folder yang dikecualikan atau jalankan kasus ini di staging |

### D. Teks panjang untuk uji batas (Git Bash)

Perintah: `printf 'a%.0s' {1..N} | clip` (Windows), lalu tempel dengan Ctrl+V. Nilai N yang dipakai: 255 dan 256 (alasan penolakan, catatan moderasi), 160 dan 161 (judul lowongan, nama perusahaan), 1001 (catatan lamaran), 5000 (uji masukan sangat panjang).
