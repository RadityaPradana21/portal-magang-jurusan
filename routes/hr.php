<?php

use Illuminate\Support\Facades\Route;

Route::get('/dashboard', fn () => view('dashboards.hr'))->name('dashboard');
Route::get('/pending-verification', fn () => view('auth.pending-verification'))->name('pending');
