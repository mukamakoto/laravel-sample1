<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\RepairController;
use App\Http\Controllers\QuoteController;

Route::get('/repair', [RepairController::class, 'index'])->name('repair');

// 見積依頼関連のルート
Route::get('/quote', [QuoteController::class, 'index'])->name('quote');
Route::post('/quote/store', [QuoteController::class, 'store'])->name('quote.store');
Route::post('/quote/submit', [QuoteController::class, 'submit'])->name('quote.submit');
Route::get('/quote/success', [QuoteController::class, 'success'])->name('quote.success');
