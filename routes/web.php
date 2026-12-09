<?php

use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/lowongan', [PublicController::class, 'jobs'])->name('lowongan.index');
Route::get('/lowongan/{id}', [PublicController::class, 'job'])->whereNumber('id')->name('lowongan.show');
