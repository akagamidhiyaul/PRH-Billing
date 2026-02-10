<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\RoomController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/billing', [BillingController::class, 'create'])->name('billing.create');
Route::post('/billing/store', [BillingController::class, 'store'])->name('billing.store');
Route::get('/billing/print/{id}', [BillingController::class, 'print'])->name('billing.print');
Route::get('/billing/preview/{id}', [BillingController::class, 'preview'])->name('billing.preview');

Route::get('/room', [RoomController::class, 'index'])->name('room.index');
Route::get('/room/create', [RoomController::class, 'create'])->name('room.create');
Route::post('/room/store', [RoomController::class, 'store'])->name('room.store');
Route::get('/room/edit/{id}', [RoomController::class, 'edit'])->name('room.edit');
Route::post('/room/update/{id}', [RoomController::class, 'update'])->name('room.update');
Route::get('/room/delete/{id}', [RoomController::class, 'destroy'])->name('room.destroy');

Route::get('/ajax/rooms/{type}', [BillingController::class, 'getRoomsByType']);
Route::post('/ajax/calculate-total', [BillingController::class, 'calculateTotal']);
