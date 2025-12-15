<?php

use App\Http\Controllers\ProfileController; // Tambahkan ini
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;

Route::get('/', function () {
    try {
        $products = \App\Models\Product::with('category')->get();
    } catch (\Exception $e) {
        Log::error('Gagal mengambil produk: ' . $e->getMessage());
        $products = collect();
    }
    return view('home', compact('products'));
})->name('home');

Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

require __DIR__.'/auth.php';

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [ProductController::class, 'dashboard'])->name('dashboard');
    Route::resource('products', ProductController::class)->except(['index']);
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
});

// Rute untuk profil (dilindungi oleh autentikasi)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

