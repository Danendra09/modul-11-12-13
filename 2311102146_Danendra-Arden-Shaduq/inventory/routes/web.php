<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\LoginController;

Route::get('/', function () {
    return redirect()->route('products.index');
});

// routes/web.php

// Halaman login
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// Grup route yang HANYA bisa diakses setelah login
Route::middleware('auth')->group(function () {
    Route::get('/', function () { return redirect()->route('products.index'); });
    Route::resource('products', ProductController::class);
});

// Route CRUD Product
Route::resource('products', ProductController::class);

// Untuk mempermudah testing sementara, kita pakai GET
Route::get('/logout', [App\Http\Controllers\LoginController::class, 'logout'])->name('logout');