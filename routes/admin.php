<?php

use App\Http\Controllers\Admin\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

Route::get('/mitra', [AdminController::class, 'companies'])->name('mitra.index');
Route::patch('/mitra/{company}/setujui', [AdminController::class, 'approveCompany'])->name('mitra.approve');
Route::patch('/mitra/{company}/tolak', [AdminController::class, 'rejectCompany'])->name('mitra.reject');

Route::get('/pengguna', [AdminController::class, 'users'])->name('users.index');
Route::patch('/pengguna/{user}/suspend', [AdminController::class, 'suspendUser'])->name('users.suspend');
Route::patch('/pengguna/{user}/aktifkan', [AdminController::class, 'activateUser'])->name('users.activate');

Route::get('/lowongan', [AdminController::class, 'jobs'])->name('lowongan.index');
Route::patch('/lowongan/{job}/setujui', [AdminController::class, 'approveJob'])->name('lowongan.approve');
Route::patch('/lowongan/{job}/tolak', [AdminController::class, 'rejectJob'])->name('lowongan.reject');
Route::patch('/lowongan/{job}/tutup', [AdminController::class, 'closeJob'])->name('lowongan.close');

Route::get('/audit', [AdminController::class, 'auditLogs'])->name('audit.index');
Route::get('/audit-log', [AdminController::class, 'auditLogs'])->name('audit.legacy');
Route::get('/review-akses', [AdminController::class, 'accessReview'])->name('access-review.index');
Route::post('/review-akses/{user}', [AdminController::class, 'markAccessReviewed'])->name('access-review.mark');
