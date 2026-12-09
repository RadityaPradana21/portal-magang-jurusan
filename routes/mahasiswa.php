<?php

use App\Http\Controllers\Mahasiswa\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [MahasiswaController::class, 'dashboard'])->name('dashboard');

Route::get('/profil', [MahasiswaController::class, 'profile'])->name('profil.edit');
Route::put('/profil', [MahasiswaController::class, 'updateProfile'])->name('profil.update');
Route::post('/cv', [MahasiswaController::class, 'uploadCv'])->name('cv.store');

Route::get('/lowongan', [MahasiswaController::class, 'jobs'])->name('lowongan.index');
Route::get('/lowongan/{job}', [MahasiswaController::class, 'jobShow'])->name('lowongan.show');
Route::get('/lowongan/{job}/lamar', [MahasiswaController::class, 'applyForm'])->name('lowongan.apply.form');
Route::post('/lowongan/{job}/lamar', [MahasiswaController::class, 'apply'])->name('lowongan.apply');

Route::get('/lamaran', [MahasiswaController::class, 'applications'])->name('lamaran.index');
Route::patch('/lamaran/{application}/tarik', [MahasiswaController::class, 'withdraw'])->name('lamaran.withdraw');

Route::get('/persetujuan', [MahasiswaController::class, 'consents'])->name('consent.index');
Route::patch('/persetujuan/cabut', [MahasiswaController::class, 'revokeConsent'])->name('consent.revoke');
Route::post('/persetujuan', [MahasiswaController::class, 'grantConsent'])->name('consent.grant');

Route::get('/hapus-akun', [MahasiswaController::class, 'deleteAccountForm'])->name('akun.delete.form');
Route::delete('/akun', [MahasiswaController::class, 'deleteAccount'])->name('akun.delete');
