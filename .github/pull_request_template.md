## Apa yang berubah
<!-- Satu atau dua kalimat. Modul mana, kenapa. -->

## Daftar periksa keamanan (reviewer wajib mengecek, bukan hanya penulis)
- [ ] Setiap route/controller baru memeriksa **role dan kepemilikan data** (policy/gate), bukan hanya "sudah login"
- [ ] Tidak ada query mentah dengan variabel di dalam string; pakai Eloquent / query builder / binding
- [ ] Semua input divalidasi (tipe, panjang, daftar nilai yang diizinkan); output di Blade memakai `{{ }}` bukan `{!! !!}`
- [ ] Form mengubah data memakai `@csrf`; tidak ada aksi mengubah data lewat GET
- [ ] Upload: ekstensi + MIME + ukuran diperiksa, nama file diacak, disimpan di storage privat, discan ClamAV
- [ ] Aksi sensitif (login, ubah status, unduh CV, approve) menulis ke `audit_logs`
- [ ] Tidak ada rahasia, password, atau `.env` dalam diff; pesan error tidak membocorkan detail internal
- [ ] Halaman baru memakai komponen bersama (`<x-button>`, `<x-input>`, dst.) dan hanya token warna dari `resources/css/app.css`; `bash scripts/check-ui-consistency.sh` lolos
- [ ] Jika memakai AI: memakai prompt `docs/10`, hasilnya sudah kubaca sendiri, dan alat AI-nya akan dicatat di laporan
- [ ] Jika perilaku fitur berubah: sheet Asumsi di `docs/blackbox/` sudah diperbarui dan dicatat di Log Perubahan (sebelum eksekusi blackbox)
- [ ] Screenshot halaman terlampir (lebar HP dan lebar desktop), tanpa data pribadi asli
- [ ] Data pribadi yang baru disimpan sudah tercatat di dokumen aset (docs/01) dan perlu/tidak perlu persetujuan
- [ ] Jika ada perubahan skema/konfigurasi server: sudah dicatat di docs/05 (log perubahan)

## Cara uji
<!-- Langkah singkat agar reviewer bisa mencoba, termasuk percobaan akses dengan role yang salah. -->
