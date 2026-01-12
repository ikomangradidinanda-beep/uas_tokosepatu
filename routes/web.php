<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShoeController;
use App\Http\Controllers\HatController;
use App\Http\Controllers\CartController;

/*
|--------------------------------------------------------------------------
| PUBLIC PAGES
|--------------------------------------------------------------------------
*/

// Katalog sepatu (homepage)
Route::get('/', [ShoeController::class, 'index'])
    ->name('shoes.index');

// Katalog topi (public)
Route::get('/hats', [HatController::class, 'index'])
    ->name('hats.index');


/*
|--------------------------------------------------------------------------
| AUTHENTICATED USER
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Keranjang
    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/cart/{shoe}', [CartController::class, 'store'])
        ->name('cart.store');

    Route::delete('/cart/{cart}', [CartController::class, 'destroy'])
        ->name('cart.destroy');

    // Redirect dashboard ke katalog
    Route::get('/dashboard', function () {
        return redirect('/');
    })->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| ADMIN ONLY (SEPATU & TOPI)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'is_admin'])->group(function () {

    /* ===== SEPATU ===== */
    Route::get('/shoes/create', [ShoeController::class, 'create'])
        ->name('shoes.create');

    Route::post('/shoes', [ShoeController::class, 'store'])
        ->name('shoes.store');

    Route::get('/shoes/{shoe}/edit', [ShoeController::class, 'edit'])
        ->name('shoes.edit');

    Route::put('/shoes/{shoe}', [ShoeController::class, 'update'])
        ->name('shoes.update');

    Route::delete('/shoes/{shoe}', [ShoeController::class, 'destroy'])
        ->name('shoes.destroy');


    /* ===== TOPI ===== */
    
    Route::get('/hats/create', [HatController::class, 'create'])
        ->name('hats.create');

    Route::post('/hats', [HatController::class, 'store'])
        ->name('hats.store');

    Route::get('/hats/{hat}/edit', [HatController::class, 'edit'])
        ->name('hats.edit');

    Route::put('/hats/{hat}', [HatController::class, 'update'])
        ->name('hats.update');

    Route::delete('/hats/{hat}', [HatController::class, 'destroy'])
        ->name('hats.destroy');
});


/*
|--------------------------------------------------------------------------
| AUTH ROUTES (Laravel Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
