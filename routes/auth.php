<?php

use Illuminate\Support\Facades\Route;

/*
 | Pemilik berkas: Anggota 1. Hanya Anggota 1 yang mengubah berkas ini.
 | Rute publik dan autentikasi (login, register, lupa password, 2FA). Middleware 'web' saja.
 | Pengelompokan (middleware/prefix) dipasang di bootstrap/app.php, jadi di sini cukup
 | mendaftarkan rute. Setiap aksi tetap memeriksa kepemilikan data lewat Policy.
 */

// Route::get('/contoh', [ContohController::class, 'index'])->name('contoh');
