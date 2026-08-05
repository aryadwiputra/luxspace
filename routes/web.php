<?php

use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductGalleryController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\MyTransactionController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'index'])->name('index');
Route::get('/details/{slug}', [FrontendController::class, 'details'])->name('details');
Route::get('/checkout/success', [FrontendController::class, 'success'])->name('checkout-success');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/cart', [FrontendController::class, 'cart'])->name('cart');
    Route::post('/cart/{id}', [FrontendController::class, 'cartAdd'])->name('cart-add');
    Route::delete('/cart/{id}', [FrontendController::class, 'cartDelete'])->name('cart-delete');
    Route::post('/checkout', [FrontendController::class, 'checkout'])->name('checkout');

    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

    Route::get('/dashboard/my-transaction', [MyTransactionController::class, 'index'])->name('dashboard.my-transaction.index');
    Route::get('/dashboard/my-transaction/{myTransaction}', [MyTransactionController::class, 'show'])->name('dashboard.my-transaction.show');

    Route::middleware('admin')->prefix('dashboard')->name('dashboard.')->group(function () {
        Route::resource('product', ProductController::class)->except('show');
        Route::get('product/{product}/gallery', [ProductGalleryController::class, 'index'])->name('product.gallery.index');
        Route::get('product/{product}/gallery/create', [ProductGalleryController::class, 'create'])->name('product.gallery.create');
        Route::post('product/{product}/gallery', [ProductGalleryController::class, 'store'])->name('product.gallery.store');
        Route::delete('gallery/{gallery}', [ProductGalleryController::class, 'destroy'])->name('product.gallery.destroy');

        Route::get('transaction', [TransactionController::class, 'index'])->name('transaction.index');
        Route::get('transaction/{transaction}', [TransactionController::class, 'show'])->name('transaction.show');
        Route::get('transaction/{transaction}/edit', [TransactionController::class, 'edit'])->name('transaction.edit');
        Route::put('transaction/{transaction}', [TransactionController::class, 'update'])->name('transaction.update');

        Route::get('user', [UserController::class, 'index'])->name('user.index');
        Route::get('user/{user}/edit', [UserController::class, 'edit'])->name('user.edit');
        Route::put('user/{user}', [UserController::class, 'update'])->name('user.update');
        Route::delete('user/{user}', [UserController::class, 'destroy'])->name('user.destroy');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
