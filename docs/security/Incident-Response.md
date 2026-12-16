# Prosedur Respons Insiden Keamanan Informasi

## Tujuan dan status

Runbook ini adalah prosedur awal yang diusulkan untuk Portal Magang Jurusan. Belum ada bukti bahwa prosedur telah disahkan, petugas telah ditunjuk, kontak eskalasi telah ditetapkan, atau latihan telah dilakukan. Sebelum digunakan operasional, penanggung jawab keamanan harus mengesahkan prosedur ini dan mengisi jalur komunikasi yang disetujui. Jangan menaruh nomor pribadi, kredensial, atau secret di repositori.

## Ruang lingkup insiden

Gunakan prosedur ini untuk dugaan atau kejadian yang memengaruhi:

- kerahasiaan, integritas, atau ketersediaan akun, database MySQL, data mahasiswa, CV, Lamaran, data Perusahaan/Lowongan, atau audit log;
- akses akun tanpa izin, kehilangan kredensial, perubahan role yang tidak sah, atau pelanggaran otorisasi;
- malware/berkas berbahaya, kompromi source code, server, storage, secret, atau integrasi;
- kehilangan layanan, kerusakan data, backup yang tidak dapat dipulihkan, atau kegagalan keamanan lain.

## Peran

| Peran | Tugas respons yang diusulkan | Status penetapan |
| --- | --- | --- |
| Pelapor | Melaporkan waktu, sistem, dan gejala melalui kanal internal yang disetujui; tidak mengirim CV, password, token, atau data pribadi melalui kanal publik. | Kanal dan petugas `NOT VERIFIED`. |
| Koordinator insiden/penanggung jawab keamanan | Menetapkan prioritas, mengoordinasikan respons, menyetujui komunikasi, dan memastikan dokumentasi serta tindak lanjut. | Pemilik aktual `NOT VERIFIED`. |
| Pengelola sistem | Membatasi akses, mempertahankan bukti, mengamankan konfigurasi, memulihkan layanan, dan menyimpan catatan teknis. | Petugas/akses darurat `NOT VERIFIED`. |
| Admin aplikasi | Menonaktifkan sesi/akun yang disetujui, memeriksa aktivitas aplikasi dan audit trail, serta menghindari perubahan bukti tanpa pencatatan. | Delegasi aktual `NOT VERIFIED`. |
| HR/Mitra dan Mahasiswa | Mengirim laporan dugaan penyalahgunaan akun/dokumen melalui kanal yang disetujui dan mengikuti instruksi pemulihan. | Kanal pengguna `NOT VERIFIED`. |
| Pemilik data/pejabat terkait | Menilai dampak terhadap subjek data dan kewajiban pemberitahuan yang berlaku bersama fungsi organisasi yang berwenang. | Identitas dan kewenangan `NOT VERIFIED`. |

Satu orang dapat mengisi beberapa peran pada proyek kecil, tetapi keputusan kritis, pencatatan, dan persetujuan tetap harus jelas serta dapat ditinjau.

## Tingkat prioritas awal

Klasifikasi ini adalah usulan operasional, bukan skor resmi:

- **P1 — Kritis**: dugaan akses tak sah ke database/akun istimewa, kebocoran data pribadi/CV, ransomware/malware aktif, atau layanan inti berhenti luas.
- **P2 — Tinggi**: akun pengguna diambil alih, akses lintas role/Perusahaan, akses dokumen privat yang tidak sah, atau integritas data diragukan dengan cakupan terbatas.
- **P3 — Sedang**: percobaan serangan terblokir, anomali yang belum mengindikasikan kompromi, atau insiden terbatas yang tidak berdampak luas.

Tingkat prioritas dapat dinaikkan jika cakupan atau bukti belum jelas. Kriteria waktu respons/SLA harus disepakati organisasi dan saat ini `NOT VERIFIED`.

## Tahapan respons

### 1. Deteksi dan pelaporan

1. Catat waktu dengan zona waktu, gejala, layanan terdampak, akun/role yang terkait (gunakan identitas internal seperlunya), serta tindakan yang telah dilakukan.
2. Laporkan melalui kanal internal insiden yang disetujui; jika kanal utama terdampak, gunakan jalur cadangan yang telah ditetapkan.
3. Jangan menyalin password, token sesi, CV, NIM, nomor telepon, atau isi database ke tiket umum/chat. Batasi detail ke pihak yang perlu tahu.
4. Koordinator menetapkan ID insiden dan prioritas sementara serta menunjuk pencatat keputusan.

### 2. Penilaian dan pembatasan dampak

1. Pastikan keselamatan layanan dan tentukan sistem/akun/data yang mungkin terkena tanpa membuat perubahan yang menghapus bukti.
2. Batasi akses yang dicurigai: cabut sesi atau kunci akun setelah persetujuan sesuai kewenangan; isolasi host atau storage jika ada risiko aktif dan dampaknya dipahami.
3. Jika kredensial atau kunci diduga bocor, gunakan jalur perubahan darurat yang disetujui untuk mencabut/merotasi kredensial. Jangan menempel nilai rahasia ke laporan.
4. Untuk CV/dokumen, hentikan akses/unduh yang berisiko dan pertahankan metadata investigasi. Jangan memindahkan berkas ke kanal publik.
5. Catat waktu, pelaksana, alasan, dan dampak setiap tindakan pembatasan.

### 3. Pelestarian bukti dan investigasi

1. Pertahankan log aplikasi, audit log, log server/proxy, serta bukti relevan dengan akses minimum dan rantai penguasaan yang terdokumentasi.
2. Catat sumber, waktu pengumpulan, zona waktu, pelaksana, metode penyimpanan, dan perubahan/penyalinan yang dilakukan.
3. Jangan mengubah, menghapus, atau membersihkan log/berkas bukti sebelum koordinator menyetujui dan salinannya aman.
4. Cari rentang waktu, akun/role, endpoint, aset dan data yang terkena; batasi query investigasi dan redaksi data pribadi.
5. Jika bukti tidak memadai, laporkan ketidakpastian secara eksplisit; jangan membuat kesimpulan pasti dari log yang tidak lengkap.

### 4. Pemulihan dan komunikasi

1. Pulihkan dari sumber yang diketahui bersih setelah penyebab awal dibatasi dan integritas backup diverifikasi.
2. Jangan memulihkan database/file ke lingkungan utama sebelum rencana, titik pemulihan, dan otorisasi disetujui. Uji pemulihan pada environment terisolasi terlebih dahulu bila memungkinkan.
3. Verifikasi akses, integritas data, pemindaian berkas, logging, dan pemantauan setelah pemulihan.
4. Koordinator dan pemilik data memutuskan komunikasi internal/eksternal dan pemberitahuan sesuai kewajiban serta kebijakan organisasi yang berlaku.
5. Sampaikan informasi faktual, terverifikasi, minimum yang diperlukan; jangan mengungkap data pribadi atau detail teknis yang dapat menambah risiko.

### 5. Penutupan dan perbaikan

1. Catat kronologi, cakupan, dampak, akar penyebab (atau hal yang belum diketahui), bukti, keputusan, dan hasil pemulihan.
2. Buat tindakan korektif dengan pemilik, tenggat, prioritas, serta bukti verifikasi.
3. Tinjau apakah klasifikasi aset, register risiko, kontrol, kontak, atau prosedur perlu diperbarui.
4. Lakukan evaluasi pascainsiden dan latihan simulasi berkala; simpan hasil tanpa secret dan data pribadi yang tidak perlu.

## Catatan minimum insiden

Catatan internal setidaknya memuat ID insiden, waktu deteksi/pelaporan, pelapor/peran, aset dan klasifikasi, ringkasan gejala, prioritas, keputusan dan pelaksana, bukti yang disimpan, dampak yang diketahui/belum diketahui, komunikasi yang disetujui, waktu pemulihan, serta tindakan tindak lanjut. Simpan hanya data yang diperlukan dan batasi akses.

## Kesiapan operasional yang harus dilengkapi

- Tetapkan koordinator, pengganti, pengelola teknis, pemilik data, dan jalur persetujuan.
- Isi kanal pelaporan dan kanal darurat di sistem dokumentasi internal yang aksesnya dibatasi.
- Tetapkan SLA respons, eskalasi, penyimpanan bukti, retensi catatan, dan prosedur pemberitahuan.
- Uji restore backup dan lakukan latihan tabletop untuk kebocoran data/CV, pengambilalihan akun, serta gangguan database.
- Catat hasil latihan dan revisi runbook; status penetapan, latihan, dan bukti pemulihan saat ini `NOT VERIFIED`.
