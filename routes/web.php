<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PagesController;

// Dashboard (root)
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Dynamic page router to keep menu + template aligned
Route::get('/{page}', [PagesController::class, 'show'])
    ->where('page', '^[a-z0-9\-]+$')
    ->name('page.show');
