# 02 — Retensi dan Penghapusan Data

Memenuhi butir Indeks KAMI: **5.5, 5.6, 5.17, 5.24** (dan mendukung 7.x PDP).
Semua angka di bawah adalah **usulan**; tim perlu menyepakatinya sebelum diklaim "diterapkan".

## Aturan retensi

| Data | Disimpan | Penghapusan | Mekanisme | Pemilik |
|---|---|---|---|---|
| `login_attempts` | 90 hari | otomatis harian | `scripts/purge-retention.sh` (cron 02:30) | Anggota 5 |
| `audit_logs` | 12 bulan (cukup untuk investigasi insiden dalam satu tahun ajaran) | otomatis harian | `scripts/purge-retention.sh` | Anggota 5 |
| Log Nginx | 14 hari (rotasi bawaan `logrotate`; ubah jika perlu) | otomatis | `logrotate` | Anggota 5 |
| Log aplikasi | 60 hari | otomatis | `LOG_DAILY_DAYS=60` di `.env` | Anggota 1 |
| Akun, profil, CV mahasiswa | Selama akun aktif | Saat pemilik meminta hapus akun, diproses maksimal `[ISI, usulan 14]` hari; dicatat di `data_deletion_requests` | Fitur "hapus akun" + penghapusan berkas CV dari storage | Anggota 4 |
| Lamaran dan CV terkait lowongan yang ditutup | 12 bulan setelah lowongan ditutup | Lamaran dianonimkan/dihapus; CV yang tidak dipakai lamaran lain dihapus | Perintah terjadwal aplikasi `[ISI nama perintah]` | Anggota 4 |
| Lowongan terbit/ditutup | 24 bulan setelah ditutup | Dihapus atau diarsipkan tanpa data pelamar | Perintah terjadwal aplikasi | Anggota 3 |
| Akun HR dan profil perusahaan | Selama kerja sama aktif + 12 bulan | Hapus/anonimkan | Manual oleh Admin, dicatat | Anggota 2 |
| Backup | 14 hari | otomatis | `backup.sh` (`KEEP_DAYS`) | Anggota 5 |

Dasar hukum yang perlu dirujuk di laporan: UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi (hak subjek data untuk menarik persetujuan dan meminta penghapusan, serta kewajiban menghentikan pemrosesan saat tujuan selesai). **Cek bunyi pasal dan batas waktu dari teks resmi sebelum menulisnya di laporan**; dokumen ini sengaja tidak mengutip nomor pasal dari ingatan.

## Evaluasi kepatuhan retensi (5.6)

Tiap bulan Anggota 5 memeriksa dan mencatat hasilnya:
1. `SELECT MIN(created_at) FROM login_attempts;` → tidak boleh lebih tua dari 90 hari.
2. `SELECT MIN(created_at) FROM audit_logs;` → tidak boleh lebih tua dari 12 bulan.
3. `ls -lt /var/backups/portal | tail` → tidak ada backup lebih tua dari 14 hari.
4. Permintaan hapus akun yang belum `processed_at` dan sudah melewati batas hari.

## Penghancuran data (5.24)

- Data di database: dihapus lewat `DELETE`; jejaknya tersisa di backup paling lama 14 hari, lalu hilang ketika backup itu kedaluwarsa.
- Berkas CV: dihapus dari storage oleh aplikasi saat akun/lamaran dihapus.
- **Batas yang jujur:** `shred` atau menimpa file tidak dapat diandalkan pada SSD dan disk virtual VPS. Perlindungan nyata untuk data yang sudah dihapus adalah (a) backup terenkripsi dan berumur pendek, dan (b) kunci backup diganti jika bocor. Perangkat keras yang dilepas penyedia hosting menjadi tanggung jawab penyedia (lihat `06-hosting-dan-pihak-ketiga.md`).
- Laptop anggota: berkas lokal berisi data produksi dilarang; data uji memakai data dummy.

## Ketentuan penyimpanan per klasifikasi (5.17)

| Klasifikasi | Penyimpanan | Penghancuran |
|---|---|---|
| Publik | Database/server | Mengikuti tabel retensi |
| Internal | Repo/server | Dihapus saat tidak dipakai |
| Rahasia | Hanya server produksi dan backup terenkripsi; tidak di laptop, chat, atau email | Sesuai tabel di atas; kredensial yang bocor diganti segera |
