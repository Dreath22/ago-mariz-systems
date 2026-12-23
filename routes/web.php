<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Portal\OrderReceiptController;
use App\Livewire\CatalogOrder;
use App\Livewire\OrderHistory;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'customer'])->group(function () {
    Route::get('/portal', CatalogOrder::class)->name('portal');
    Route::get('/portal/orders', OrderHistory::class)->name('portal.orders');
    Route::get('/portal/orders/{sale}', [OrderReceiptController::class, 'show'])->name('portal.orders.show');
});
