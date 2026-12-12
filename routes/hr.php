<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Hr\HrController;

Route::get('/dashboard', [HrController::class, 'dashboard'])->name('dashboard');

Route::get('/perusahaan', [HrController::class, 'companyProfile'])->name('perusahaan.edit');
Route::post('/perusahaan', [HrController::class, 'storeCompany'])->name('perusahaan.store');
Route::put('/perusahaan', [HrController::class, 'updateCompany'])->name('perusahaan.update');

Route::get('/lowongan', [HrController::class, 'jobs'])->name('lowongan.index');
Route::get('/lowongan/buat', [HrController::class, 'createJob'])->name('lowongan.create');
Route::post('/lowongan', [HrController::class, 'storeJob'])->name('lowongan.store');
Route::get('/lowongan/{job}/ubah', [HrController::class, 'editJob'])->name('lowongan.edit');
Route::put('/lowongan/{job}', [HrController::class, 'updateJob'])->name('lowongan.update');
Route::delete('/lowongan/{job}', [HrController::class, 'deleteJob'])->name('lowongan.destroy');
Route::patch('/lowongan/{job}/ajukan', [HrController::class, 'submitJob'])->name('lowongan.submit');
Route::patch('/lowongan/{job}/tutup', [HrController::class, 'closeJob'])->name('lowongan.close');

Route::get('/lowongan/{job}/pelamar', [HrController::class, 'applicants'])->name('lowongan.pelamar.index');
Route::get('/pelamar/{application}', [HrController::class, 'applicant'])->name('pelamar.show');
Route::patch('/pelamar/{application}/status', [HrController::class, 'updateApplicationStatus'])->name('pelamar.status');
Route::get('/pelamar/{application}/cv', [HrController::class, 'downloadCv'])->name('pelamar.cv');
