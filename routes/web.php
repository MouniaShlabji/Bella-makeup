<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\TagController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/* ===== Website ===== */
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/shop', [ShopController::class, 'shop'])->name('shop');
Route::get('/category/{category:slug}', [ShopController::class, 'category'])->name('category');
Route::get('/products/{product:slug}', [ShopController::class, 'show'])->name('products.show');

Route::view('/about', 'site.about')->name('about');
Route::view('/contact', 'site.contact')->name('contact');

Route::post('/contact', function (Request $request) {
    $request->validate([
        'name' => ['required', 'string', 'max:100'],
        'email' => ['required', 'email'],
        'subject' => ['required', 'string', 'max:150'],
        'message' => ['required', 'string', 'max:2000'],
    ]);

    return back()->with('success', 'Thank you! Your message has been sent.');
})->name('contact.send');

Route::get('/auth/register', [RegisterController::class, 'create'])->name('register');
Route::post('/auth/register', [RegisterController::class, 'store'])->name('register.store');
Route::get('/auth/login', [LoginController::class, 'create'])->name('login');
Route::post('/auth/login', [LoginController::class, 'store'])->name('login.store');
Route::post('/auth/logout', [LoginController::class, 'destroy'])->name('logout');

Route::post('/cart/{product}', [CartController::class, 'store'])
    ->middleware('auth')
    ->name('cart.store');
Route::get('/cart', [CartController::class, 'index'])
    ->middleware('auth')
    ->name('cart.index');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('tags', TagController::class)->except('show');
    Route::resource('products', ProductController::class)->except('show');
});
Route::get('/storage/{path}', function (string $path) {
    $disk = \Illuminate\Support\Facades\Storage::disk('public');
    abort_unless($disk->exists($path), 404);
    return response()->file($disk->path($path));
})->where('path', '.*');
