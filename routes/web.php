<?php

use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Halaman publik (Anggota 5). Rute modul ada di routes/auth.php, admin.php, hr.php, mahasiswa.php.
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/lowongan', [PublicController::class, 'jobs'])->name('lowongan.index');
Route::get('/lowongan/{id}', [PublicController::class, 'job'])->whereNumber('id')->name('lowongan.show');

// Panduan komponen UI: hanya di lingkungan lokal, tidak ada di staging/produksi.
if (app()->environment('local')) {
    Route::view('/ui', 'ui-uji')->name('ui');
}
