<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmailDashboardController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [EmailDashboardController::class, 'index'])->name('dashboard');