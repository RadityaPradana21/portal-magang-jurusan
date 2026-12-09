# 06 — Hosting/Cloud dan Pihak Ketiga

Memenuhi butir Indeks KAMI: **5.18, 5.30, 5.31–5.41** (cloud) dan **8.1–8.7** (Suplemen).
Pihak ketiga di proyek ini ada dua: **penyedia hosting** dan **mitra perusahaan** (akun HR).
Baris `[ISI]` harus diisi dari fakta penyedia yang benar-benar dipakai; jangan diisi dengan dugaan.

## A. Penyedia hosting (5.31–5.41)

| Butir | Pertanyaan singkat | Jawaban proyek |
|---|---|---|
| 5.31 | Kajian risiko memakai cloud | Risiko: data pribadi berada di infrastruktur pihak lain, penyedia bisa down, lokasi data di luar yurisdiksi Indonesia. Mitigasi: enkripsi kolom data pribadi, backup terenkripsi di luar server, uji restore. `[ISI hasil kajian tim]` |
| 5.32 | Data apa yang disimpan di cloud | Database `portal`, CV, log, backup lokal. Tidak ada data selain itu. |
| 5.33 | Pengamanan data pribadi di cloud | Kolom NIM/telepon terenkripsi aplikasi, TLS, akses DB hanya localhost, backup AES-256. |
| 5.34 | Pembagian tanggung jawab | Penyedia: fisik, jaringan data center, hypervisor. Tim: OS, firewall, aplikasi, akun, backup, patch. `[ISI rujukan dokumen "shared responsibility" penyedia]` |
| 5.35 | Aspek hukum/yurisdiksi | Lokasi data center: `[ISI region]`. Catat apakah data berada di luar Indonesia dan implikasinya bagi UU PDP. |
| 5.36 | Reputasi penyedia | `[ISI: sejak kapan beroperasi, riwayat insiden, ulasan]` |
| 5.38 | Kelaikan keamanan, ketersediaan, sertifikasi ISO 27001 | `[ISI: SLA uptime dan sertifikasi yang tercantum di situs resmi penyedia, dengan tautan]`. Tulis "tidak ada" bila memang tidak ada. |
| 5.37 | Standar teknis keamanan pemakaian | `scripts/setup-server.sh` dan `05-sop-perubahan-rilis.md`; akses panel penyedia memakai 2FA. |
| 5.39 | Pelaporan insiden terkait cloud | Ikuti `04-sop-insiden.md`; kontak dukungan penyedia `[ISI]`. |
| 5.40 | Pengganti jika layanan terganggu | Backup terenkripsi di luar server + skrip `setup-server.sh` memungkinkan membangun server baru di penyedia lain. Waktu pemulihan terukur saat uji restore penuh. |
| 5.41 | Penghentian layanan | Ekspor backup terakhir, pulihkan di tempat baru, hapus data di server lama (hapus VPS dan snapshot), cabut sertifikat dan DNS. |

## B. Pertukaran data dengan pihak eksternal (5.18)

- HR/mitra mengakses CV hanya lewat portal, per pelamar ke lowongannya, dengan jejak di `audit_logs`; tidak ada fitur unduh massal seluruh pelamar `[ISI keputusan tim bila ada ekspor]`.
- CV tidak dikirim lewat email atau chat. Tautan unduhan, bila ada, bersifat sementara dan berotorisasi.
- Mitra menyetujui syarat penggunaan saat mendaftar: data pelamar hanya untuk proses seleksi lowongan tersebut, tidak disebarkan, dan dihapus saat tidak diperlukan. Persetujuan tercatat (`consents`).

## C. Perangkat pihak ketiga dan milik pribadi (5.30)

Laptop pribadi anggota boleh dipakai untuk pengembangan dengan syarat: disk terenkripsi/terkunci password, tidak ada data produksi di dalamnya, 2FA aktif di GitHub dan panel hosting, SSH key dilindungi passphrase. Perangkat milik mitra tidak terhubung ke infrastruktur tim; mereka hanya memakai aplikasi web.

## D. Suplemen — pihak ketiga (sheet VIII)

| Butir | Topik | Pemenuhan di proyek |
|---|---|---|
| 8.1 | Manajemen risiko dan keamanan pihak ketiga | Risk register Anggota 3 memuat risiko mitra (lowongan palsu, akun HR diambil alih, penyalahgunaan data pelamar) dan penyedia hosting. |
| 8.2 | Sub-kontraktor/alih daya | Penyedia hosting yang memakai pihak lain (mis. data center, CDN) dicatat `[ISI]`; mitra tidak boleh meneruskan data pelamar ke pihak lain. |
| 8.3 | Pengelolaan layanan dan keamanan pihak ketiga | Verifikasi mitra oleh Admin sebelum boleh posting (SOP Anggota 2); review akses akun HR bulanan (`01-...`, bagian 4). |
| 8.4 | Perubahan layanan dan kebijakan pihak ketiga | Perubahan paket/SLA/syarat penyedia hosting ditinjau tim dan dicatat di log perubahan (`05-...`); perubahan syarat penggunaan mitra diberi versi baru di `consents`. |
| 8.5 | Penanganan aset | Aset yang dipegang mitra hanya data pelamar yang mereka lihat lewat portal; aturan di bagian B. |
| 8.6 | Pengelolaan insiden oleh pihak ketiga | Mitra wajib melapor ke Admin bila akun HR mereka dicurigai diambil alih; penyedia hosting dihubungi sesuai `04-sop-insiden.md`. |
| 8.7 | Kelangsungan layanan pihak ketiga | Rencana pengganti hosting (5.40); mitra tidak berpengaruh pada ketersediaan portal selain konten lowongan. |

Di luar jangkauan proyek, isi sesuai kenyataan (jangan diklaim): keamanan fisik 5.42–5.53 adalah tanggung jawab penyedia hosting/kampus; DLP (6.34) dan pengkajian oleh pihak independen rutin (6.35) belum ada. Pentest silang antaranggota (`07-template-pentest.md`) bukan pihak independen.
