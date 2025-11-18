<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransactionController;

Route::get('/', function () {
    return view('welcome');
});

// Rute untuk Landing Page (Dashboard)
// Gunakan method 'index' untuk menampilkan halaman utama
Route::get('/', [TransactionController::class, 'index'])->name('transactions.dashboard');

// Rute untuk aksi CRUD (store, update, destroy)
Route::resource('transactions', TransactionController::class)->only([
    'store', 'update', 'destroy', 'show' 
]);
