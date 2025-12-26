<?php

use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/motor', function () {
    $motors = Product::latest()->get();
    return view('motor', compact('motors'));
});

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/register', function () {
    return view('register');
})->name('register');

Route::get('/products/{product}', [\App\Http\Controllers\ProductController::class, 'show'])->name('products.show');
Route::get('/checkout/{product}', [\App\Http\Controllers\ProductController::class, 'checkout'])->name('products.checkout');
Route::get('/payment/{product}', [\App\Http\Controllers\ProductController::class, 'payment'])->name('products.payment');
Route::get('/payment/{product}/done', [\App\Http\Controllers\ProductController::class, 'paymentDone'])->name('products.payment.done');

Route::post('/login', [\App\Http\Controllers\WebAuthController::class, 'login'])->name('login.perform');
Route::post('/register', [\App\Http\Controllers\WebAuthController::class, 'register'])->name('register.perform');
Route::post('/logout', [\App\Http\Controllers\WebAuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');
    Route::post('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

    Route::middleware('admin.email')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\ProductController::class, 'index'])->name('dashboard');
        Route::post('/products', [\App\Http\Controllers\ProductController::class, 'store'])->name('products.store');
        Route::put('/products/{product}', [\App\Http\Controllers\ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [\App\Http\Controllers\ProductController::class, 'destroy'])->name('products.destroy');
    });
});
