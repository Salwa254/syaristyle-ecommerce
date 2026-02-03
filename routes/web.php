<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Semua rute utama aplikasi SyariStyle
|
*/

// ✅ Rute utama – arahkan ke login dulu
Route::get('/', function () {
    return redirect('/login');
});

// ✅ Halaman utama toko, dilindungi auth
Route::middleware('auth')->group(function () {
    Route::get('/katalog', [ProductController::class, 'index'])->name('katalog');
    Route::get('/produk/{id}', [ProductController::class, 'show'])->name('produk.detail');
    Route::get('/keranjang', [CartController::class, 'index'])->name('keranjang');
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');

    Route::get('/tentang', function () {
        return view('tentang');
    })->name('tentang');

    Route::get('/resi', function () {
        return view('resi');
    })->middleware('auth');

    Route::post('/status', function () {
        return view('status');
    })->middleware('auth');
});

// ✅ Dashboard bawaan Breeze
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ✅ Profile routes bawaan Breeze
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ✅ Auth routes wajib dipanggil di paling bawah
require __DIR__.'/auth.php';
