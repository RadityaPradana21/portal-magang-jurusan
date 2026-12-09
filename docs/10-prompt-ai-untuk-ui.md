# 10 — Prompt AI untuk membuat UI yang konsisten

Prompt saja **tidak menjamin** konsistensi 100%: AI kadang mengabaikan instruksi. Konsistensi dijaga oleh empat lapis yang bekerja bersama.

| Lapis | Alat | Dijamin mesin? |
|---|---|---|
| 1. Aturan yang dibaca AI | `AGENTS.md` dan `CLAUDE.md` di akar repo | Tidak, tapi AI membacanya otomatis |
| 2. Kerangka halaman | `docs/ui-templates/` (daftar, form, detail, dasbor) | Tidak, tapi AI meniru susunan yang sudah jadi |
| 3. Pemeriksa otomatis | `scripts/check-ui-consistency.sh` + CI | **Ya**: `<button>`/`<input>`/`<table>` mentah, warna di luar token, `style=`, `<script>`, `{!! !!}`, CDN, halaman tanpa layout atau judul |
| 4. Review manusia | Screenshot di PR + daftar periksa | Ya, oleh reviewer |

Yang **tidak** bisa dicek mesin: susunan elemen di dalam halaman, pilihan kata, kelengkapan keadaan kosong, dan kesan visual. Itu ditangani lapis 1, 2, dan 4.

## Cara memakai

- **Claude Code:** buka terminal di folder proyek, jalankan `claude`. Berkas `CLAUDE.md` dibaca otomatis.
- **Codex dan alat lain:** `AGENTS.md` biasanya dibaca otomatis. Jika alatmu tidak membacanya, tempel isi `AGENTS.md` sebagai pesan pertama.
- **Chat biasa (claude.ai, dll.):** tempel isi `AGENTS.md`, lalu prompt A di bawah, dan lampirkan kerangka yang dipakai serta berkas komponen yang relevan.

## Prompt A — membuat halaman baru

Ganti isi dalam `<...>`. Pilih satu kerangka: daftar, form, detail, atau dasbor.

```
Ikuti AGENTS.md. Tugas: buat halaman "<NAMA HALAMAN>" untuk role <admin|hr|mahasiswa> di modul <modul>.
Data yang tampil atau diisi: <tabel dan kolom>.
Aksi: <tombol dan aksi>. Nama route: <sesuai docs/08>.

Langkah:
1. Baca AGENTS.md, docs/09, dan docs/ui-templates/<daftar|form|detail|dasbor>.blade.php.
2. Salin kerangka terdekat ke resources/views/<modul>/, lalu ubah isinya saja. Jangan mengubah susunan, jarak, atau kelas.
3. Buat controller, Form Request, Policy (cek role dan kepemilikan), dan route di berkas route milik modulku.
4. Jalankan dan tempel hasilnya: bash scripts/check-ui-consistency.sh ; npm run build ; php artisan test
5. Ringkas file yang dibuat, dan sebutkan apa yang belum teruji.
Jika butuh komponen atau warna yang belum ada, berhenti dan tanyakan; jangan membuat sendiri.
```

## Prompt B — merapikan halaman lama agar sesuai

```
Ikuti AGENTS.md. Halaman ini dibuat sebelum aturan UI berlaku: <path view>.
Ubah supaya sesuai aturan (komponen bersama, token warna, layout, jarak seperti kerangka) TANPA mengubah perilaku
atau data yang ditampilkan. Jangan menyentuh berkas lain. Jalankan bash scripts/check-ui-consistency.sh dan
tempel hasilnya. Tampilkan diff ringkas dan sebutkan apa saja yang kamu ubah.
```

## Prompt C — review satu PR (untuk reviewer)

```
Review diff berikut terhadap AGENTS.md dan docs/09 bagian 6. Jangan memperbaiki apa pun.
Keluarkan tabel: berkas, baris, pelanggaran, aturan yang dilanggar. Periksa juga: susunan halaman menyimpang dari
kerangka di docs/ui-templates, istilah tidak seragam, keadaan kosong tidak ada, teks galat membocorkan detail teknis,
aksi tanpa cek kepemilikan data. Jika tidak ada pelanggaran, katakan "tidak ditemukan" dan sebutkan apa yang kamu periksa.
<tempel diff>
```

## Alur satu halaman (ringkas)

1. Buat issue dan branch `feature/<modul>-<hal>`.
2. Jalankan Prompt A di alat AI favorit.
3. Lihat hasilnya di browser (HP dan desktop) dan baca diff sendiri; jangan percaya klaim "sudah berfungsi".
4. `bash scripts/check-ui-consistency.sh` harus `OK`.
5. Buka PR dengan screenshot. Reviewer boleh memakai Prompt C sebagai bantuan, tapi tetap memeriksa sendiri.
6. Tulis di laporan alat AI apa yang dipakai (periksa aturan dosen soal penggunaan AI).
