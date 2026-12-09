<?php

use Illuminate\Support\Facades\Route;

/*
 | Pemilik berkas: Anggota 4. Hanya Anggota 4 yang mengubah berkas ini.
 | Modul Mahasiswa. Dimuat dengan middleware web+auth+role:mahasiswa, prefix /mahasiswa, nama mahasiswa.*
 | Pengelompokan (middleware/prefix) dipasang di bootstrap/app.php, jadi di sini cukup
 | mendaftarkan rute. Setiap aksi tetap memeriksa kepemilikan data lewat Policy.
 */

// Route::get('/contoh', [ContohController::class, 'index'])->name('contoh');
