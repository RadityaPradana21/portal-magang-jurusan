<?php

use Illuminate\Support\Facades\Route;

/*
 | Pemilik berkas: Anggota 3. Hanya Anggota 3 yang mengubah berkas ini.
 | Modul HR/Mitra. Dimuat dengan middleware web+auth+role:hr, prefix /hr, nama hr.*
 | Pengelompokan (middleware/prefix) dipasang di bootstrap/app.php, jadi di sini cukup
 | mendaftarkan rute. Setiap aksi tetap memeriksa kepemilikan data lewat Policy.
 */

// Route::get('/contoh', [ContohController::class, 'index'])->name('contoh');
