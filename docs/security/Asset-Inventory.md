# Inventaris Aset Informasi

## Tujuan dan batas

Inventaris berikut merupakan daftar awal aset logis proyek Portal Magang Jurusan untuk mendukung pengelolaan risiko. Ini tidak menggambarkan inventaris infrastruktur produksi yang telah diverifikasi. Klasifikasi adalah usulan awal berdasarkan jenis data; pemilik aset, lokasi deployment, retensi, backup, dan pihak pemroses harus dikonfirmasi oleh organisasi sebelum dijadikan inventaris resmi.

Klasifikasi yang diusulkan:

- **Publik**: memang dimaksudkan untuk dipublikasikan.
- **Internal**: informasi operasional yang tidak ditujukan untuk publik.
- **Terbatas**: data akun, data pribadi, dokumen, atau konfigurasi yang aksesnya harus dibatasi.

| Aset | Isi/contoh kategori | Klasifikasi usulan | Pemilik/pengelola | Bukti dan status verifikasi | Perlindungan/risiko utama |
| --- | --- | --- | --- | --- | --- |
| Database MySQL | Akun, profil, Perusahaan, Lowongan, Lamaran, persetujuan, audit log. Data nyata tidak disalin ke dokumen ini. | Terbatas | Pemilik data dan DBA `NOT VERIFIED`. | Proyek menetapkan MySQL; schema/model tersedia. Host, database aktif, pemisahan dev/test/prod, enkripsi, retensi, dan backup `NOT VERIFIED`. | Akses least privilege, kredensial di secret store, TLS, backup terproteksi, patching, pemulihan teruji. |
| Source code | Laravel application, route, controller, model, migration, test. | Internal | Pengelola repositori `NOT VERIFIED`. | Repositori lokal tersedia; kebijakan branch protection, review, CI, pemindaian, dan akses repositori `NOT VERIFIED`. | Review perubahan, MFA repositori, secret scanning, dependency updates, backup repositori. |
| Akun pengguna | Identitas login, role, status, password hash, sesi. | Terbatas | Pemilik akun/operasional `NOT VERIFIED`. | [User.php](../../app/Models/User.php) menggunakan field mass-assignable terbatas dan cast password hashed; proses lifecycle `NOT VERIFIED`. | Unique accounts, MFA operator, pembatasan percobaan, pencabutan akses, proteksi sesi. |
| Data mahasiswa | NIM, telepon, program studi, angkatan, bio, Lamaran dan persetujuan. | Terbatas | Pemilik proses akademik dan data `NOT VERIFIED`. | [StudentProfile.php](../../app/Models/StudentProfile.php) mengenkripsi NIM/telepon melalui cast; persetujuan dan retensi operasional belum diverifikasi. | Enkripsi, otorisasi pemilik, minimisasi data, retensi, penghapusan aman, pembatasan export. |
| CV dan dokumen Lamaran | File CV dan metadata, termasuk nama file asli dan hasil scan. | Terbatas | Pemilik proses rekrutmen/pengelola storage `NOT VERIFIED`. | [filesystems.php](../../config/filesystems.php) menetapkan disk lokal privat; [UploadCvRequest.php](../../app/Http/Requests/UploadCvRequest.php) membatasi PDF/5 MB; ketersediaan scanner dan izin runtime `NOT VERIFIED`. | Storage non-public, scan malware, validasi, otorisasi unduh, retensi dan penghapusan aman. |
| Data Lowongan dan Perusahaan | Deskripsi Lowongan, lokasi, status moderasi, data profil Perusahaan. | Publik untuk Lowongan yang diterbitkan; Internal/Terbatas untuk draft dan data kontak. | Pengelola HR/Admin `NOT VERIFIED`. | Route dan model terkait terdapat pada aplikasi; klasifikasi data kontak dan publikasi aktual perlu validasi. | Moderasi, validasi, pemisahan publik/draft, kontrol akses dan audit perubahan. |
| Konfigurasi server/aplikasi | Environment, koneksi DB, session, storage, domain, headers, proses scanner. | Terbatas | Pengelola sistem `NOT VERIFIED`. | Konfigurasi Laravel tersedia, tetapi nilai runtime, server, proxy, dan secret tidak diperiksa. | Jangan commit secret; akses minimum, rotasi, hardening, backup konfigurasi aman, tinjauan perubahan. |
| Kunci enkripsi dan kredensial layanan | Kunci aplikasi, kredensial DB/storage, kunci integrasi bila digunakan. | Sangat terbatas (usulan) | Pengelola secret `NOT VERIFIED`. | Keberadaan/penyimpanan kunci runtime `NOT VERIFIED`; `.env` tidak dibaca untuk inventaris ini. | Secret manager, kontrol akses, rotasi, larangan mencatat/menampilkan secret, pemulihan kunci teruji. |
| Audit log | Aksi penting, identitas, waktu, IP, user agent, metadata terpilih. | Terbatas | Pemilik audit/pengelola sistem `NOT VERIFIED`. | [AuditLogger.php](../../app/Services/AuditLogger.php) melakukan redaksi field tertentu dan mencatat kegagalan; retensi, akses dan monitoring `NOT VERIFIED`. | Minimalkan data, redaksi, batasi akses, integritas, retensi yang disahkan, alerting. |
| Backup dan salinan pemulihan | Salinan database, file CV, konfigurasi, dan source. | Terbatas | Pengelola backup `NOT VERIFIED`. | Jadwal, media, enkripsi, lokasi, retensi, dan bukti restore `NOT VERIFIED`. | Backup terpisah dan terenkripsi, akses dibatasi, pemeriksaan sukses, uji restore berkala. |
| Infrastruktur jaringan dan runtime | Host, OS, web server, PHP runtime, reverse proxy, TLS, monitoring. | Internal/Terbatas | Pengelola infrastruktur `NOT VERIFIED`. | Tidak diverifikasi melalui source code atau inspeksi deployment. | Patching, hardening, segmentasi, TLS, pemantauan, pencatatan perubahan, respons insiden. |

## Tindakan validasi inventaris

1. Tetapkan pemilik bisnis dan teknis setiap aset, termasuk pengganti dan pihak yang menyetujui akses.
2. Catat lokasi aktual, environment, integrasi, aliran data, serta vendor/pemroses terkait tanpa memasukkan secret ke repositori.
3. Sahkan klasifikasi, tujuan pemrosesan, periode retensi, mekanisme penghapusan, dan kebutuhan pemulihan.
4. Validasi backup dan restore dengan database/file uji yang disetujui; jangan memakai database utama untuk latihan.
5. Tinjau inventaris pada perubahan arsitektur, integrasi, pemilik, atau klasifikasi data.

Inventaris ini tidak berisi data pribadi asli, nilai konfigurasi rahasia, alamat infrastruktur privat, atau kredensial.
