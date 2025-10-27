<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicOrderController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/order/table/{code}', [PublicOrderController::class, 'showOrderForm'])->name('order.form');
Route::post('/order/table/{code}', [PublicOrderController::class, 'createOrder'])->name('order.create');
Route::get('/order/{order}/services', [PublicOrderController::class, 'showServices'])->name('order.services');
Route::post('/order/{order}/add-service', [PublicOrderController::class, 'addService'])->name('order.add-service');
Route::post('/order/{order}/finish', [PublicOrderController::class, 'finishPlaying'])->name('order.finish');
Route::get('/order/{order}/bill', [PublicOrderController::class, 'showBill'])->name('order.bill');
