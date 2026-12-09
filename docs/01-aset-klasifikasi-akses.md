# 01 — Inventaris Aset, Klasifikasi, dan Matriks Akses

Memenuhi butir Indeks KAMI: **5.1, 5.2, 5.3, 5.4, 5.15, 5.16, 5.25, 5.26, 5.29**.
Pemilik dokumen: Anggota 5. Bagian autentikasi disepakati dengan Anggota 1.
Yang bertanda `[ISI]` harus diisi tim; angka bertanda *usulan* belum disepakati.

## 1. Inventaris aset (5.1)

| ID | Aset | Jenis | Lokasi | Pemilik | Klasifikasi |
|---|---|---|---|---|---|
| A01 | Server produksi/staging (VPS) | Perangkat/layanan | `[ISI penyedia & region]` | Anggota 5 | Internal |
| A02 | Domain dan sertifikat TLS | Layanan | `[ISI registrar]`, Let's Encrypt | Anggota 5 | Internal |
| A03 | Kode sumber | Perangkat lunak | Repo GitHub `[ISI URL]` | Semua (admin repo: Anggota 5) | Internal |
| A04 | Database `portal` | Data | Server (MariaDB, localhost saja) | Anggota 5 | Rahasia |
| A05 | Berkas CV mahasiswa | Data | `storage/app/private` di server | Anggota 4 | Rahasia |
| A06 | Backup terenkripsi (DB + CV) | Data | `/var/backups/portal` + salinan di luar server `[ISI lokasi]` | Anggota 5 | Rahasia |
| A07 | Tabel `audit_logs`, log Nginx, log aplikasi | Data | Server | Anggota 2 (isi), Anggota 5 (infrastruktur) | Rahasia |
| A08 | Rahasia: `.env`, `APP_KEY`, password DB, kunci backup | Kredensial | Server (`.env`, `/etc/portal/`) + salinan `[ISI]` | Anggota 5 | Rahasia |
| A09 | Akun admin sistem dan SSH key | Kredensial | Perangkat masing-masing anggota | Pemegang akun | Rahasia |
| A10 | Dokumen kebijakan/SOP (folder `docs/`) | Dokumen | Repo | Pemilik tiap dokumen | Internal |
| A11 | Laptop pribadi anggota tim yang dipakai mengembangkan | Perangkat (milik pribadi) | — | Tiap anggota | Internal |
| A12 | Lowongan yang sudah dipublikasikan | Data | Database | Anggota 3 | Publik |

Pembaruan: setiap rilis fitur yang menambah data atau komponen baru memperbarui tabel ini (lihat `05-sop-perubahan-rilis.md`).

## 2. Klasifikasi (5.2, 5.3)

| Tingkat | Definisi | Contoh | Perlakuan minimum |
|---|---|---|---|
| **Publik** | Boleh dilihat siapa saja | Lowongan terbit, nama perusahaan | Integritas dijaga (hanya admin/HR pemilik yang mengubah) |
| **Internal** | Hanya tim dan pengguna terautentikasi | Kode, dokumen SOP, konfigurasi | Akses terbatas, tidak dipublikasikan |
| **Rahasia** | Kebocoran merugikan pemilik data | Data pribadi, CV, kredensial, log, backup | Terenkripsi saat disimpan/dikirim, akses per peran, tercatat di audit log |

Data pribadi di portal (nama, email, NIM, telepon, CV) termasuk data pribadi yang bersifat umum menurut UU No. 27 Tahun 2022 (UU PDP), tetapi seluruhnya diperlakukan sebagai **Rahasia**. Aturan tambahan: mahasiswa dilarang mengunggah KTP, KK, atau dokumen identitas; teks pada form upload CV menyatakan hal ini. Penilaian ulang klasifikasi dilakukan saat ada jenis data baru (butir 5.3).

## 3. Matriks akses (5.4, 5.16)

C = buat, R = baca, U = ubah, D = hapus, `—` = tidak ada akses. "Milik sendiri" berarti dibatasi oleh kepemilikan baris di server, bukan hanya disembunyikan di tampilan.

| Data | Admin (Kaprodi/Humas) | HR/Mitra | Mahasiswa | Sysadmin (Anggota 5, lewat SSH) |
|---|---|---|---|---|
| Akun pengguna | C R U (suspend), D | R U milik sendiri | R U milik sendiri | tidak lewat aplikasi |
| Profil perusahaan | R, U status verifikasi | C R U milik sendiri | R (yang terverifikasi) | — |
| Lowongan | R semua, U status (approve/reject/close), D | C R U D milik sendiri | R (yang terbit) | — |
| Profil mahasiswa (NIM, telepon) | R untuk moderasi, tercatat | R hanya pelamar ke lowongan miliknya | C R U D milik sendiri | — |
| CV | R hanya untuk penanganan laporan, tercatat *(usulan)* | R hanya pelamar ke lowongan miliknya | C R D milik sendiri | tidak membuka isi |
| Lamaran | R semua | R U status, hanya lowongan miliknya | C R milik sendiri, tarik lamaran | — |
| `audit_logs` | R | — | — | R (via DB) |
| Konfigurasi server, `.env`, backup | — | — | — | C R U D |

Aturan yang harus dibuktikan lewat uji (bukan hanya dokumen): HR-A tidak bisa membuka lamaran milik HR-B dengan mengganti ID di URL; mahasiswa tidak bisa membuka CV mahasiswa lain; role tidak bisa dinaikkan lewat parameter form.

## 4. Autentikasi dan pengelolaan akun (5.15, 5.16, 5.25, 5.26)

*Usulan, selaraskan dengan implementasi Anggota 1:*
- Password minimal 12 karakter, ditolak jika termasuk daftar password umum, di-hash (bcrypt/argon2id).
- Gagal login 5 kali dalam 15 menit → akun terkunci sementara 15 menit; semua percobaan masuk `login_attempts`.
- Sesi habis setelah 30 menit tidak aktif.
- 2FA wajib untuk Admin dan HR; opsional untuk Mahasiswa.
- Akun HR baru berstatus `pending` sampai perusahaannya diverifikasi Admin.
- **Review akses (5.25):** tiap bulan Admin memeriksa daftar akun Admin dan HR aktif; akun yang tidak login 90 hari di-`suspend`. Hasil review dicatat (tanggal, pemeriksa, tindakan) di `audit_logs` atau berkas catatan review.
- **Penarikan akses (5.26):** kontrak mitra berakhir atau mahasiswa lulus → akun di-`suspend` maksimal 7 hari setelah informasi diterima; anggota tim yang keluar kehilangan akses repo, SSH, dan DB pada hari yang sama, lalu password/kunci yang ia ketahui diganti.
- Pelanggaran kebijakan akun (berbagi password, mencoba mengakses data orang lain): akun disuspend, dicatat, dan dilaporkan ke dosen pengampu.

## 5. Penyamaran data (5.29)

- Daftar pelamar menampilkan telepon sebagai `08••••••1234` dan NIM sebagian (`••••••789`); nilai lengkap hanya di halaman detail pelamar setelah status lamaran minimal `shortlisted` *(usulan)*.
- Kolom NIM dan telepon terenkripsi di database (`[ENC]` di skema); tampilan penuh membuat satu entri `audit_logs`.
