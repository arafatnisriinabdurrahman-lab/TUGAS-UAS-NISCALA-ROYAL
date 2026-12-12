<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\PaketController;
use App\Http\Controllers\Admin\PemesananController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ===== POV USER ===== //
Route::get('/', [HomeController::class, 'home'])->name('user.beranda');
Route::get('/katalog-paket', [HomeController::class, 'katalogPaket'])->name('user.katalog-paket');

Route::middleware('auth')->group(function () {
    Route::get('/booking', [PemesananController::class, 'create'])->name('booking.create');
    Route::post('/booking', [PemesananController::class, 'store'])->name('booking.store');
});

// ===== LOGIN / REGISTER ===== //
Route::get('/dashboard', function () {
    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.beranda');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===== POV ADMIN ===== //
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('paket', PaketController::class);
    Route::resource('kategori', KategoriController::class);
    Route::resource('booking', PemesananController::class)->only(['index', 'show', 'update', 'destroy']);
    Route::resource('users', UserController::class)->only(['index', 'destroy']);
});

require __DIR__.'/auth.php';