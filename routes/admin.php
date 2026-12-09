<?php

use Illuminate\Support\Facades\Route;

Route::get('/dashboard', fn () => view('dashboards.admin'))->name('dashboard');
