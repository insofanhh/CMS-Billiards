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
Route::post('/order/{order}/add-service', [OrderController::class, 'addService'])->name('order.add-service');
Route::get('/order/{order}/bill', [OrderController::class, 'showBill'])->name('order.bill');

// Route cho admin tạo lại QR code
Route::post('/admin/tables-billiards/{table}/regenerate-qr', [OrderController::class, 'regenerateQR'])->name('admin.tables.regenerate-qr');

// Test Pusher route
Route::get('/test-pusher/{orderId}', function($orderId) {
    $order = \App\Models\Order::find($orderId);
    if ($order) {
        broadcast(new \App\Events\OrderStatusChanged($order))->toOthers();
        return 'Pusher event sent for order ' . $orderId;
    }
    return 'Order not found';
});
