<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', [\App\Http\Controllers\User\DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware(['auth'])->prefix('pembayaran')->name('user.pembayaran.')->group(function () {
    Route::get('/buat', [\App\Http\Controllers\User\PembayaranController::class, 'create'])->name('create');
    Route::post('/', [\App\Http\Controllers\User\PembayaranController::class, 'store'])->name('store');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('santri', \App\Http\Controllers\Admin\SantriController::class)->except(['show']);
    Route::resource('tagihan', \App\Http\Controllers\Admin\TagihanController::class)->except(['show', 'edit', 'update']);
    Route::get('pembayaran', [\App\Http\Controllers\Admin\PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('pembayaran/create', [\App\Http\Controllers\Admin\PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('pembayaran', [\App\Http\Controllers\Admin\PembayaranController::class, 'store'])->name('pembayaran.store');
    Route::patch('pembayaran/{pembayaran}', [\App\Http\Controllers\Admin\PembayaranController::class, 'update'])->name('pembayaran.update');
    Route::delete('pembayaran/{pembayaran}', [\App\Http\Controllers\Admin\PembayaranController::class, 'destroy'])->name('pembayaran.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
