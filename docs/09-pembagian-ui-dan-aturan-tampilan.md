# 09 — Pembagian UI dan Aturan Tampilan

Prinsip: **satu modul = backend + UI oleh satu orang.** UI tidak dipisah ke orang lain, karena halaman dan aturan akses (Policy, validasi, audit log) harus dikerjakan bersamaan. Anggota 5 menyediakan fondasi UI supaya semua halaman tampak seragam dan patuh CSP.

## 1. Stack UI

- **Blade** (template bawaan Laravel) + **Tailwind CSS** lewat **Vite**. Cek `package.json` proyek: jika ada `tailwindcss` dan `vite`, sudah terpasang. Butuh Node.js (`node -v`, versi 20 atau lebih baru). Perintah: `npm install`, lalu `npm run dev` (saat mengembangkan) atau `npm run build` (menghasilkan berkas final).
- JavaScript seminimal mungkin, ditulis di `resources/js/` sebagai **berkas eksternal**. Tanpa Alpine.js, tanpa jQuery dari CDN.
- Font: font sistem (bawaan Tailwind) atau paket `@fontsource/...` dari npm. Ikon: SVG sebagai komponen Blade.

## 2. Aturan wajib (karena CSP di `nginx/portal.conf`: `script-src 'self'; style-src 'self'`)

| Dilarang | Gantinya |
|---|---|
| `<script>...</script>` di dalam halaman, `onclick="..."` | Berkas di `resources/js/`, pasang event listener di dalamnya |
| `style="..."` dan `<style>` di dalam halaman | Kelas Tailwind |
| CDN (Tailwind CDN, Bootstrap CDN, Google Fonts, cdnjs) | Paket npm, hasil `npm run build` |
| `{!! $teks !!}` | `{{ $teks }}` (otomatis di-escape) |
| Mengirim form tanpa `@csrf` | Selalu `@csrf`; ubah/hapus data pakai `@method('PATCH')` / `@method('DELETE')`, bukan link GET |
| Menampilkan pesan galat teknis ke pengguna | Pesan generik; detail ke log |
| Berkas Laravel bawaan `welcome.blade.php` | Dihapus/diganti: memuat font eksternal dan gaya inline yang akan diblokir |

## 3. Fondasi UI (Anggota 5), selesai sebelum modul lain mulai membuat halaman

| Output | Lokasi |
|---|---|
| Layout utama (navbar sesuai role, pesan flash, footer) dan layout tamu (login/daftar) | `resources/views/layouts/app.blade.php`, `guest.blade.php` |
| Komponen: tombol, input teks, select, textarea, label + pesan galat `@error`, kartu, badge status, tabel, paginasi, notifikasi | `resources/views/components/` |
| Halaman beranda publik dan daftar/detail lowongan terbit (hanya baca) | `resources/views/public/` |
| Halaman galat: 403, 404, 419, 429, 500 (pesan generik) | `resources/views/errors/` |
| Konfigurasi Tailwind/Vite dan satu berkas JS dasar | `vite.config.js`, `resources/css/app.css`, `resources/js/app.js` |
| Panduan pemakaian komponen (satu contoh tiap komponen) | `docs/ui-komponen.md` atau halaman `/ui` khusus lokal |

## 4. Inventaris halaman per anggota

| Anggota | Halaman | Catatan keamanan di UI |
|---|---|---|
| **1 Auth** (7) | Login · Daftar (pilih Mahasiswa/HR) · Lupa password · Reset password · Pemberitahuan verifikasi email · Setup 2FA (QR) dan tantangan 2FA · Profil akun dan ganti password | Pesan galat generik (tidak membedakan "email tidak ada" dan "password salah"); pesan akun terkunci; indikator kekuatan password |
| **2 Admin** (6) | Dasbor statistik · Mitra menunggu verifikasi (daftar + detail + setujui/tolak dengan alasan) · Daftar user + suspend · Moderasi lowongan · Audit log (filter tanggal, aksi, user) · Review akses bulanan | Konfirmasi sebelum suspend/tolak; audit log hanya baca |
| **3 HR** (6) | Dasbor · Profil perusahaan · Daftar lowongan milik sendiri · Form buat/ubah lowongan · Daftar pelamar per lowongan · Detail pelamar (ubah status, unduh CV) | Deskripsi lowongan ditampilkan sebagai teks (anti-XSS); NIM/telepon pelamar tersamar di daftar |
| **4 Mahasiswa** (8) | Dasbor · Profil · Unggah/ganti CV · Cari dan filter lowongan · Detail lowongan + form lamar · Lamaran saya (status, tarik lamaran) · Halaman persetujuan data (consent) · Hapus akun | Form upload menyebut "tanpa KTP/KK", batas 5 MB, hanya PDF; status pemindaian CV tampil |
| **5 Infra** (≈6 + komponen) | Fondasi pada bagian 3 | Halaman galat tidak membocorkan detail |

Total sekitar 33 halaman. Perkirakan 2–4 jam per halaman bila memakai komponen bersama.

## 5. Cara membuat satu halaman (alur kerja)

1. Buat sketsa kasar (kertas, atau Figma bila mau). Daftar field dan tombol cukup.
2. Buat route di berkas milik modul, controller, lalu view Blade memakai komponen bersama.
3. Pastikan Policy memeriksa role **dan** kepemilikan data sebelum view tampil.
4. Uji tampilan: `npm run build`, lalu di `.env` lokal `SECURITY_HEADERS_IN_APP=true`, buka halaman, tekan **F12** → tab **Console**. Tidak boleh ada pesan `Refused to apply inline style` atau `Refused to execute inline script`.
5. Uji responsif: **F12** → ikon *Toggle device toolbar* (Ctrl+Shift+M) → lebar 375, 768, 1280.
6. Uji role lain: buka URL halaman itu dengan role yang salah → harus 403, bukan halaman kosong atau galat.
7. Lampirkan screenshot di PR (sembunyikan data pribadi).

## 6. Tanda selesai satu halaman

Tampil benar di 3 lebar layar · Console bersih dari galat CSP · semua form punya `@csrf` dan `@error` · tidak ada `{!! !!}`, `<script>`, atau `style=` di view · role yang salah mendapat 403 · aksi sensitif tercatat di `audit_logs` · label pada setiap input.

## 7. Menjaga tampilan tetap konsisten (warna, tombol, layout)

Masalah: lima orang membuat halaman sendiri-sendiri, hasilnya lima gaya. Pengamannya ada lima lapis, dan dua di antaranya otomatis.

| Lapis | Isi | Siapa/apa yang menegakkan |
|---|---|---|
| 1. Satu sumber warna | `resources/css/app.css` berisi semua warna dan font. Palet bawaan Tailwind dimatikan, jadi `bg-blue-600` tidak menghasilkan gaya | Hanya pemilik berkas (CODEOWNERS) yang boleh mengubah |
| 2. Komponen bersama | `<x-button>`, `<x-input>`, `<x-textarea>`, `<x-select>`, `<x-alert>`, `<x-badge>`, `<x-card>`, `<x-table>` | Anggota 5 membuat; semua memakai |
| 3. Pemeriksa otomatis | `scripts/check-ui-consistency.sh` gagal bila ada `<button>`/`<input>` mentah, warna bawaan Tailwind, warna `[#fff]`, `style=`, `<script>`, `{!! !!}`, atau CDN | CI di setiap PR (PR tidak bisa di-merge bila merah) |
| 4. Layout tunggal | Semua halaman `@extends`/memakai layout dari `layouts/` | Anggota 5 |
| 5. Review | Screenshot di PR (HP dan desktop) + daftar periksa di template PR | Reviewer |

### Token warna (arti, bukan selera)

| Kelas Tailwind | Dipakai untuk | Kontras teks |
|---|---|---|
| `bg-primary` `text-primary` `ring-primary` | Tombol utama, tautan, fokus | putih di atas primary 6,7:1 |
| `bg-primary-dark` | Hover tombol utama | 10,4:1 |
| `text-on-primary` | Teks di atas `primary` / `danger` | — |
| `bg-surface` | Kartu, input | — |
| `bg-muted` | Latar halaman, header tabel | — |
| `text-ink` / `text-ink-soft` | Teks utama / sekunder | 17,7:1 / 7,6:1 |
| `border-line` / `divide-line` | Garis dan batas | — |
| `text-danger` `bg-danger` | Galat, hapus | 6,5:1 |
| `text-success` | Berhasil | 5,0:1 |
| `text-warning` | Peringatan | 5,0:1 |

Semua pasangan teks dan latar di atas ≥ 4,5:1 (batas WCAG AA untuk teks biasa).

### Cara memakai komponen

```blade
<x-card title="Lowongan baru">
    <form method="POST" action="{{ route('hr.lowongan.store') }}" class="space-y-4">
        @csrf
        <x-input name="title" label="Judul" :value="old('title')" required />
        <x-select name="type" label="Jenis" :options="['magang' => 'Magang', 'kerja' => 'Kerja']" :selected="old('type')" />
        <x-textarea name="description" label="Deskripsi" rows="6">{{ old('description') }}</x-textarea>
        <x-button type="submit">Simpan</x-button>
        <x-button variant="secondary">Batal</x-button>
    </form>
</x-card>

<x-badge tone="success">Diterima</x-badge>
<x-alert type="error">Terjadi kesalahan, coba lagi.</x-alert>
```

### Butuh komponen atau warna baru?
Jangan membuat sendiri di halamanmu. Buka issue `[infra] Komponen <nama>` atau buat PR yang menyentuh `components/` / `app.css`; pemilik kode akan me-review. Setelah masuk, semua anggota bisa memakainya.

### Menjalankan pemeriksa di laptop
`bash scripts/check-ui-consistency.sh`. Output `OK` berarti lolos; kalau gagal, tiap pelanggaran ditampilkan lengkap dengan nama berkas dan nomor baris.

## 8. Fondasi UI yang sudah tersedia (`skeleton/ui/`)

| Bagian | Berkas | Cara memakai |
|---|---|---|
| Layout biasa | `layouts/app.blade.php` | `@extends('layouts.app')`, `@section('title', '...')`, `@section('heading', '...')`, `@section('content') ... @endsection` |
| Layout tamu (login/daftar) | `layouts/guest.blade.php` | Sama, tapi kartu tengah tanpa navbar |
| Menu per role | `config/navigation.php` | Hanya tautan yang route-nya sudah ada yang muncul; nama route di `docs/08` |
| Notifikasi otomatis | `layouts/partials/flash.blade.php` | Dari controller: `->with('success', '...')` atau `->with('error', '...')`; galat validasi tampil sebagai ringkasan |
| Komponen | `components/` (8 berkas) | Contoh hidup: buka `/ui` (hanya di lingkungan lokal) |
| Paginasi | `vendor/pagination/portal.blade.php` | `{{ $data->links() }}`; dipasang sebagai bawaan lewat `AppServiceProvider` |
| Halaman publik | `public/home`, `public/jobs`, `public/job` + `PublicController` | Beranda, daftar lowongan (cari + filter jenis), detail; hanya lowongan `published` milik mitra `verified` |
| Halaman galat | `errors/403,404,419,429,500,503` | Otomatis dipakai Laravel; pesan generik, tanpa detail teknis, tidak memakai sesi atau database |
| JavaScript | `resources/js/app.js` | Atribut `data-nav-toggle`, `data-confirm="Hapus data ini?"` (pada tag `<form>`), `data-dismiss`; tidak perlu menulis JS sendiri untuk tiga hal itu |

### Memasang ke proyek

```bash
KIT=/c/proyek/portal-infra-kit
cp -r $KIT/skeleton/ui/resources/* resources/
cp -r $KIT/skeleton/ui/config/* config/
cp -r $KIT/skeleton/ui/app/* app/
cp $KIT/skeleton/ui/routes/web.php routes/web.php
cp -r $KIT/skeleton/ui/tests/Feature tests/
cp -r $KIT/app-snippets/app/Providers app/
rm -f resources/views/welcome.blade.php
```

`routes/web.php` dan `app/Providers/AppServiceProvider.php` bawaan Laravel tertimpa; aman di skeleton yang masih kosong.

## 9. Memakai AI agent untuk membuat halaman

Lihat `docs/10-prompt-ai-untuk-ui.md` (prompt siap pakai) dan `AGENTS.md` (aturan yang dibaca AI otomatis). Kerangka halaman acuan ada di `docs/ui-templates/`.
