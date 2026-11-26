<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

// Route Halaman Pesanan & Guest Checkout (Yunita)
Route::get('/checkout', [OrderController::class, 'checkout']);
Route::post('/checkout', [OrderController::class, 'store'])->name('orders.store');
Route::get('/checkout/sukses', [OrderController::class, 'success'])->name('orders.success');

Route::get('/lacak-pesanan', [OrderController::class, 'track']);
Route::post('/lacak-pesanan/{order}/batal', [OrderController::class, 'cancel'])->name('orders.cancel');
Route::get('/admin/orders', [OrderController::class, 'adminIndex']);

Route::get('/admin/orders/{order}', [OrderController::class, 'adminShow']);

Route::post('/admin/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('admin.orders.status');

Route::delete('/admin/orders/{order}', [OrderController::class, 'destroy'])->name('admin.orders.destroy');

Route::get('/admin/orders/{order}/nota', [OrderController::class, 'nota']);

Route::get('/', function () {
    return view('user');
});

// Route Sementara Halaman User: Detail Menu, Promo & Ulasan
Route::get('/ulasan-promo', function () {
    return view('user.ulasan_promo');
})->name('user.ulasan-promo');

// Route Sementara Halaman Admin: Manajemen Voucher Promo & Moderasi Ulasan
Route::get('/admin/promo-ulasan', function () {
    return view('admin.promo_ulasan');
})->name('admin.promo-ulasan');
