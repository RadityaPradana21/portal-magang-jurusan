<?php

use Illuminate\Support\Facades\Route;

Route::get('/dashboard', fn () => view('dashboards.mahasiswa'))->name('dashboard');
