<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

Route::get('/', function () {
    return view('welcome');
});

// Routes cho order từ QR code
Route::get('/order/table/{tableCode}', [OrderController::class, 'showTableOrder'])->name('order.table');
Route::post('/order/table/{tableCode}', [OrderController::class, 'createOrder'])->name('order.create');
Route::post('/order/{order}/start', [OrderController::class, 'startPlaying'])->name('order.start');
Route::post('/order/{order}/finish', [OrderController::class, 'finishPlaying'])->name('order.finish');
