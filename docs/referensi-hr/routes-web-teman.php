<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HR\DashboardController;
use App\Http\Controllers\HR\CompanyProfileController;
use App\Http\Controllers\HR\VacancyController;
use App\Http\Controllers\HR\ApplicantController;
use App\Http\Middleware\PreventBackHistory;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'hr') {
        return redirect()->route('hr.dashboard');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', PreventBackHistory::class, 'role:hr'])->prefix('hr')->name('hr.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/company-profile', [CompanyProfileController::class, 'edit'])->name('company-profile.edit');
    Route::put('/company-profile', [CompanyProfileController::class, 'update'])->name('company-profile.update');
    Route::delete('/company-profile', [CompanyProfileController::class, 'destroy'])->name('company-profile.destroy');

    Route::resource('vacancies', VacancyController::class);
    Route::patch('/vacancies/{vacancy}/toggle-status', [VacancyController::class, 'toggleStatus'])->name('vacancies.toggle-status');

    Route::get('/applicants', [ApplicantController::class, 'index'])->name('applicants.index');
    Route::get('/applicants/{applicant}', [ApplicantController::class, 'show'])->name('applicants.show');
    Route::patch('/applicants/{applicant}/status', [ApplicantController::class, 'updateStatus'])->name('applicants.updateStatus');
});

Route::middleware(['auth', PreventBackHistory::class])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
