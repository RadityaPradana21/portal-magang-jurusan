<?php

/*
 * Menu navbar per role. Hanya tautan yang route-nya SUDAH ada yang ditampilkan (Route::has),
 * jadi menu modul muncul sendiri setelah pemiliknya mendaftarkan route dengan nama di bawah.
 * Mau menambah menu? Buat PR ke Anggota 5 (config/navigation.php dikunci CODEOWNERS).
 * Nama route mengikuti kontrak di docs/08 bagian 2.
 */
return [
    'guest' => [
        ['label' => 'Beranda',  'route' => 'home'],
        ['label' => 'Lowongan', 'route' => 'lowongan.index', 'match' => 'lowongan.*'],
        ['label' => 'Masuk',    'route' => 'login'],
        ['label' => 'Daftar',   'route' => 'register'],
    ],
    'admin' => [
        ['label' => 'Dasbor',    'route' => 'admin.dashboard'],
        ['label' => 'Mitra',     'route' => 'admin.mitra.index',    'match' => 'admin.mitra.*'],
        ['label' => 'Pengguna',  'route' => 'admin.users.index',    'match' => 'admin.users.*'],
        ['label' => 'Lowongan',  'route' => 'admin.lowongan.index', 'match' => 'admin.lowongan.*'],
        ['label' => 'Audit log', 'route' => 'admin.audit.index',    'match' => 'admin.audit.*'],
    ],
    'hr' => [
        ['label' => 'Dasbor',        'route' => 'hr.dashboard'],
        ['label' => 'Perusahaan',    'route' => 'hr.perusahaan.edit'],
        ['label' => 'Lowongan saya', 'route' => 'hr.lowongan.index', 'match' => 'hr.lowongan.*'],
    ],
    'mahasiswa' => [
        ['label' => 'Dasbor',         'route' => 'mahasiswa.dashboard'],
        ['label' => 'Profil dan CV',  'route' => 'mahasiswa.profil.edit', 'match' => 'mahasiswa.profil.*'],
        ['label' => 'Cari lowongan',  'route' => 'mahasiswa.lowongan.index', 'match' => 'mahasiswa.lowongan.*'],
        ['label' => 'Lamaran saya',   'route' => 'mahasiswa.lamaran.index', 'match' => 'mahasiswa.lamaran.*'],
        ['label' => 'Persetujuan data', 'route' => 'mahasiswa.consent.index', 'match' => 'mahasiswa.consent.*'],
        ['label' => 'Hapus akun', 'route' => 'mahasiswa.akun.delete.form', 'match' => 'mahasiswa.akun.*'],
    ],
];
