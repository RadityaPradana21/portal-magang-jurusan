# Asumsi perilaku (acuan Hasil diharapkan pada kasus uji)

Agent AI: kode HARUS sesuai asumsi ini. Jika perlu berbeda, katakan dengan jelas; jangan mengubah diam-diam.

| ID | Topik | Perilaku | Penanggung jawab |
|---|---|---|---|
| A-01 | Kebijakan password | Minimal 12 karakter, ada huruf besar, huruf kecil, dan angka; password umum ditolak (docs/01 bagian 4; AppServiceProvider) | Anggota 1 |
| A-02 | Pembatasan login | 5 percobaan gagal membatasi login sementara selama 15 menit; pesan sama untuk email terdaftar maupun tidak | Anggota 1 |
| A-03 | Sesi | Sesi berakhir setelah 30 menit tidak aktif (SESSION_LIFETIME=30) | Anggota 1 |
| A-04 | HR belum diverifikasi | Dapat login, tetapi hanya melihat halaman 'menunggu verifikasi'; tidak dapat membuat atau menayangkan lowongan | Anggota 1 dan 3 |
| A-05 | 2FA wajib | Wajib untuk Admin dan HR bila REQUIRE_2FA=true (staging dan produksi). Lokal bernilai false kecuali saat menguji F-05 | Anggota 1 |
| A-06 | Aksi verifikasi | Tombol Setujui dan Tolak hanya muncul untuk mitra berstatus menunggu dan lowongan berstatus pending_review | Anggota 2 |
| A-07 | Suspend diri sendiri | Admin tidak dapat menonaktifkan akunnya sendiri | Anggota 2 |
| A-08 | Batas teks alasan dan catatan | Alasan penolakan mitra dan catatan moderasi maksimal 255 karakter (sesuai kolom database) | Anggota 2 |
| A-09 | Hapus lowongan berpelamar | Tidak dapat dihapus; hanya dapat ditutup | Anggota 3 |
| A-10 | Urutan status lamaran | submitted, reviewed, shortlisted, interview, accepted; rejected dapat dari reviewed, shortlisted, interview; accepted dan rejected bersifat final; withdrawn hanya oleh mahasiswa selama belum final | Anggota 3 |
| A-11 | Batas panjang nama dan judul | Judul lowongan dan nama perusahaan maksimal 160 karakter (sesuai kolom database) | Anggota 3 |
| A-12 | Catatan lamaran | Maksimal 1000 karakter | Anggota 4 |
| A-13 | Unggah CV | Hanya PDF, maksimal 5.242.880 byte (5 MB); hanya CV berstatus bersih yang dapat diunduh HR | Anggota 4 |
| A-14 | Penyamaran data pelamar | NIM dan telepon tersamar di daftar; tampil lengkap hanya pada status shortlisted ke atas (docs/01 bagian 5) | Anggota 3 dan 4 |
| A-15 | Syarat melamar | Wajib punya CV dan persetujuan 'berbagi CV ke mitra' yang aktif | Anggota 4 |
| A-16 | Hapus akun | Konfirmasi password; akun dan CV dihapus; lamaran dianonimkan; permintaan tercatat | Anggota 4 |
| A-17 | Lowongan publik | Hanya status terbit, milik mitra terverifikasi, dan deadline belum lewat atau kosong; 10 per halaman | Anggota 5 |
| A-18 | Akses terproteksi | Tamu diarahkan ke /login; peran yang salah mendapat 403 | Anggota 1 dan 5 |
| A-19 | Deadline lowongan | Tidak boleh tanggal yang sudah lewat saat dibuat | Anggota 3 |
| A-20 | Pembatasan laju Nginx | 5 permintaan per menit per IP (burst 5) pada login, daftar, dan lupa password; berikutnya 429 (staging) | Anggota 5 |
| A-21 | Perubahan rencana | Angka dan perilaku di atas dikunci sebelum eksekusi. Perubahan sesudahnya dicatat di sheet Log Perubahan | Semua |
| A-22 | Lamaran ditarik | Lamaran berstatus withdrawn tidak menampilkan tombol unduh CV | Anggota 3 |
| A-23 | Nama unduhan CV | Berbentuk CV-<nama pelamar>.pdf, tidak memuat nama acak atau path server | Anggota 3 |
