<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AuditController;
use App\Http\Controllers\Admin\JobModerationController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

Route::get('/mitra', [PartnerController::class, 'index'])->name('mitra.index');
Route::get('/mitra/{company}', [PartnerController::class, 'show'])->name('mitra.show');
Route::post('/mitra/{company}/approve', [PartnerController::class, 'approve'])->name('mitra.approve');
Route::post('/mitra/{company}/reject', [PartnerController::class, 'reject'])->name('mitra.reject');

Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');
Route::post('/pengguna/{user}/suspend', [UserController::class, 'suspend'])->name('users.suspend');
Route::post('/pengguna/{user}/activate', [UserController::class, 'activate'])->name('users.activate');

Route::get('/lowongan', [JobModerationController::class, 'index'])->name('lowongan.index');
Route::get('/lowongan/{job}', [JobModerationController::class, 'show'])->name('lowongan.show');
Route::post('/lowongan/{job}/approve', [JobModerationController::class, 'approve'])->name('lowongan.approve');
Route::post('/lowongan/{job}/reject', [JobModerationController::class, 'reject'])->name('lowongan.reject');
Route::post('/lowongan/{job}/close', [JobModerationController::class, 'close'])->name('lowongan.close');

Route::get('/audit', [AuditController::class, 'index'])->name('audit.index');
