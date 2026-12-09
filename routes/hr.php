<?php

use App\Http\Controllers\HR\ApplicantController;
use App\Http\Controllers\HR\CompanyProfileController;
use App\Http\Controllers\HR\DashboardController;
use App\Http\Controllers\HR\JobPostingController;
use Illuminate\Support\Facades\Route;

Route::get('/menunggu-verifikasi', function () {
    return view('hr.waiting');
})->name('verifikasi-menunggu');

Route::get('/dashboard', DashboardController::class)->name('dashboard');

Route::get('/perusahaan', [CompanyProfileController::class, 'edit'])->name('perusahaan.edit');
Route::patch('/perusahaan', [CompanyProfileController::class, 'update'])->name('perusahaan.update');

Route::get('/lowongan', [JobPostingController::class, 'index'])->name('lowongan.index');
Route::get('/lowongan/create', [JobPostingController::class, 'create'])->name('lowongan.create');
Route::post('/lowongan', [JobPostingController::class, 'store'])->name('lowongan.store');
Route::get('/lowongan/{lowongan}/edit', [JobPostingController::class, 'edit'])->name('lowongan.edit');
Route::patch('/lowongan/{lowongan}', [JobPostingController::class, 'update'])->name('lowongan.update');
Route::patch('/lowongan/{lowongan}/submit', [JobPostingController::class, 'submit'])->name('lowongan.submit');
Route::patch('/lowongan/{lowongan}/close', [JobPostingController::class, 'close'])->name('lowongan.close');
Route::delete('/lowongan/{lowongan}', [JobPostingController::class, 'destroy'])->name('lowongan.destroy');

Route::get('/lowongan/{lowongan}/lamaran', [ApplicantController::class, 'index'])->name('lowongan.lamaran.index');
Route::get('/lamaran/{lamaran}', [ApplicantController::class, 'show'])->name('lamaran.show');
Route::patch('/lamaran/{lamaran}/status', [ApplicantController::class, 'updateStatus'])->name('lamaran.status.update');
Route::get('/lamaran/{lamaran}/cv', [ApplicantController::class, 'downloadCv'])->name('lamaran.cv.download');
