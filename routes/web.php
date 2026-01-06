<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransactionController;
// Web routes for main application flow
Route::get('/', [TransactionController::class, 'dashboard'])->name('dashboard');
Route::resource('transactions', TransactionController::class);
