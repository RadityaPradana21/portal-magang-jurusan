<?php

use Illuminate\Support\Facades\Route;

/*
 | Pemilik berkas: Anggota 2. Hanya Anggota 2 yang mengubah berkas ini.
 | Modul Admin. Dimuat dengan middleware web+auth+role:admin, prefix /admin, nama admin.*
 | Pengelompokan (middleware/prefix) dipasang di bootstrap/app.php, jadi di sini cukup
 | mendaftarkan rute. Setiap aksi tetap memeriksa kepemilikan data lewat Policy.
 */

// Route::get('/contoh', [ContohController::class, 'index'])->name('contoh');
