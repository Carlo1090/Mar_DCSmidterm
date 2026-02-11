<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/E-commerce', function () {
    return Inertia::render('E-commerce');
})->name('E-commerce');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [ProductController::class, 'dashboard'])
        ->name('dashboard');

    Route::get('/Contact', function () {
        return Inertia::render(component: 'Contact');
    })->name('Contact');

    // Product routes
    Route::get('/dashboard/products', [ProductController::class, 'index']);
    Route::post('/dashboard/products', [ProductController::class, 'store']);
    
    // Add the DELETE route for product deletion
    Route::delete('/dashboard/products/{product}', [ProductController::class, 'destroy'])
        ->name('products.destroy');  // Route for deleting a product

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
