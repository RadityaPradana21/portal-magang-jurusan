# 04 — SOP Penanganan Insiden Keamanan Informasi

Memenuhi butir Indeks KAMI: **5.19, 5.23** (dan 8.6 untuk insiden yang melibatkan mitra).
Dokumen ini ditulis bersama Anggota 2 (SOP insiden di Kerangka Kerja, sheet IV); Anggota 5 memegang sisi teknis.

## Apa yang dihitung sebagai insiden

Login admin/HR yang mencurigakan, lonjakan 429/403 di log Nginx, berkas CV yang terdeteksi malware, data yang terlihat oleh pihak yang tidak berhak, perubahan data tanpa jejak di `audit_logs`, kebocoran password/token/`.env`, situs tidak bisa diakses, atau laporan dari pengguna/mitra.

## Tingkat keparahan

| Tingkat | Ciri | Respons |
|---|---|---|
| Tinggi | Data pribadi bocor/terubah, akses admin/server tidak sah, defacement | Tindak segera, kabari semua anggota dan dosen |
| Sedang | Serangan terdeteksi dan gagal, satu akun diambil alih, malware pada upload | Tangani hari yang sama |
| Rendah | Pemindaian bot, percobaan login gagal biasa | Catat; tangani lewat fail2ban/rate limit |

## Alur

1. **Deteksi dan catat.** Siapa pun yang melihat tanda insiden menulis di grup: waktu, apa yang dilihat, dari mana (log/laporan). Anggota 5 membuka berkas insiden dari template di bawah.
2. **Amankan bukti sebelum mengubah apa pun.** Salin ke folder terpisah lalu hitung hash:
   `cp /var/log/nginx/portal.*.log /var/log/auth.log /root/insiden-<tanggal>/` · `mariadb portal -e "SELECT * FROM audit_logs WHERE created_at > '<waktu>'" > audit.txt` · `sha256sum * > SHA256SUMS`. Jangan menghapus atau menyunting log asli.
3. **Batasi dampak (containment).** Sesuai jenis: `suspend` akun terkait; blokir IP `ufw deny from <ip>`; ganti password akun dan token sesi (hapus isi `storage/framework/sessions`); ganti rahasia yang mungkin bocor (`.env`, password DB, kunci); matikan fitur yang dieksploitasi (mode pemeliharaan `php artisan down`).
4. **Selidiki (5.19).** Susun linimasa dari `audit_logs`, log Nginx, `auth.log`, dan `fail2ban.log`: titik masuk, akun/IP yang terlibat, data yang tersentuh, apakah masih berlangsung.
5. **Pulihkan.** Tambal celah, pulihkan dari backup jika data rusak (`03-sop-backup-restore.md`), cabut mode pemeliharaan, pantau log 24 jam.
6. **Lapor.** Lihat bagian pelaporan.
7. **Tinjau.** Dalam 7 hari: apa penyebabnya, kontrol mana yang gagal, perbaikan apa (masuk risk register Anggota 3), apakah SOP/konfigurasi perlu diubah.

## Pelaporan (5.23)

| Kepada | Kapan | Isi |
|---|---|---|
| Dosen pengampu mata kuliah | Semua insiden sedang/tinggi, hari yang sama | Ringkasan dan status |
| Kaprodi / unit TI kampus `[ISI kontak]` | Insiden yang berdampak pada pengguna atau infrastruktur kampus | Ringkasan, dampak, tindakan |
| Pengguna terdampak | Jika data pribadi mereka bocor | Data apa, kapan, apa yang sudah dilakukan, apa yang perlu mereka lakukan (mis. ganti password) |
| Pihak berwenang / CSIRT | Insiden serius atau tindak pidana siber | Atas arahan dosen/kampus. Untuk instansi sungguhan, rujuk tim tanggap insiden BSSN/CSIRT sektor |

Untuk kegagalan pelindungan data pribadi, UU PDP memuat kewajiban pemberitahuan tertulis kepada subjek data dan lembaga dalam batas waktu tertentu (sepengetahuan kami 3×24 jam). **Verifikasi pasal dan batas waktunya dari teks resmi sebelum menuliskannya di laporan akhir.** Pada proyek kuliah ini, "lembaga" diwakili dosen dan unit TI kampus.

## Template berkas insiden

```
ID: INS-<tahun>-<nn>        Tingkat: Rendah/Sedang/Tinggi
Terdeteksi: <waktu>, oleh <nama>, lewat <log/laporan/...>
Ringkasan:
Sistem/data terdampak:
Linimasa (waktu — kejadian — sumber bukti):
Containment yang dilakukan (waktu, oleh siapa):
Akar masalah:
Pemulihan:
Pelaporan (kepada siapa, kapan):
Tindak lanjut (tugas, penanggung jawab, tenggat):
Bukti disimpan di: <lokasi> (hash terlampir)
```

## Latihan

Sekali sebelum presentasi, jalankan simulasi: akun HR "diambil alih" oleh tim penguji. Catat apakah audit log cukup untuk menyusun linimasa; kekurangannya dicatat sebagai temuan (lihat `07-template-pentest.md`).
