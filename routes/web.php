<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\IsAdmin;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

// ============================================================
// 🌐 PUBLIC AREA
// ============================================================

Route::get('/', [CustomerController::class, 'index'])->name('home');
Route::get('/produk/{id}', [CustomerController::class, 'show'])->name('customer.produk.show');
Route::post('/contact/store', [CustomerController::class, 'storeContact'])->name('contact.store');

// ============================================================
// 🛒 CART
// ============================================================

Route::prefix('keranjang')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add/{id}', [CartController::class, 'store'])->name('store');
    Route::patch('/update', [CartController::class, 'update'])->name('update');
    Route::delete('/remove', [CartController::class, 'remove'])->name('remove');
});

// ============================================================
// 🔐 DASHBOARD REDIRECT
// ============================================================

Route::get('/dashboard', function () {
    if (auth()->check() && auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('home');
})->middleware(['auth'])->name('dashboard');

// ============================================================
// 👤 CUSTOMER AREA (LOGIN REQUIRED)
// ============================================================

Route::middleware(['auth'])->group(function () {
    Route::any('/checkout', [CustomerController::class, 'checkout'])->name('checkout.index');
    Route::post('/checkout/store', [CustomerController::class, 'storeCheckout'])->name('checkout.store');
    Route::get('/checkout/success', fn() => view('checkout.success'))->name('checkout.success');

    Route::post('/wishlist/toggle/{id}', [CustomerController::class, 'toggleWishlist'])->name('wishlist.toggle');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::get('/profile/customer', [ProfileController::class, 'show'])->name('customer.profile');
    Route::get('/profile/edit', [ProfileController::class, 'editProfile'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/riwayat-transaksi', [CustomerController::class, 'riwayatTransaksi'])->name('customer.riwayat');
    Route::get('/invoice/{id}', [CustomerController::class, 'invoice'])->name('invoice.show');
    Route::get('/invoice/{id}/print', [CustomerController::class, 'cetak'])->name('invoice.print');
});

// ============================================================
// 🛠️ ADMIN AREA
// ============================================================

Route::middleware(['auth', IsAdmin::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

        // PRODUK
        Route::get('/produk', [AdminController::class, 'produk'])->name('produk');
        Route::post('/produk/store', [AdminController::class, 'storeProduk'])->name('produk.store');
        Route::get('/produk/{id}/edit', [AdminController::class, 'editProduk'])->name('produk.edit');
        Route::put('/produk/{id}/update', [AdminController::class, 'updateProduk'])->name('produk.update');
        Route::delete('/produk/{id}', [AdminController::class, 'destroyProduk'])->name('produk.destroy');

        // KATEGORI
        Route::get('/kategori', [AdminController::class, 'kategori'])->name('kategori');
        Route::post('/kategori/store', [AdminController::class, 'storeKategori'])->name('kategori.store');
        Route::get('/kategori/{id}/edit', [AdminController::class, 'editKategori'])->name('kategori.edit');
        Route::put('/kategori/{id}/update', [AdminController::class, 'updateKategori'])->name('kategori.update');
        Route::delete('/kategori/{id}', [AdminController::class, 'destroyKategori'])->name('kategori.destroy');

     // ... di dalam group admin ...

// TRANSAKSI
Route::get('/transaksi', [AdminController::class, 'transaksi'])->name('transaksi');
Route::get('/transaksi/{id}', [AdminController::class, 'detailTransaksi'])->name('transaksi.detail');

// TAMBAHKAN BARIS INI:
Route::delete('/transaksi/{id}', [AdminController::class, 'destroyTransaksi'])->name('transaksi.destroy');

Route::get('/invoice/{id}', [AdminController::class, 'invoice'])->name('invoice');

// ...

        // PELANGGAN
        Route::get('/pelanggan', [AdminController::class, 'pelanggan'])->name('pelanggan');
        Route::put('/pelanggan/{id}/reset', [AdminController::class, 'resetPassword'])->name('pelanggan.reset');
    });

// ============================================================
// 🔑 AUTH
// ============================================================

require __DIR__.'/auth.php';