<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Owner;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RestaurantController;
use Illuminate\Support\Facades\Route;

/* ---------- Public ---------- */
Route::get('/', HomeController::class)->name('home');
Route::get('/restaurants', [RestaurantController::class, 'index'])->name('restaurants.index');
Route::get('/restaurants/{restaurant}', [RestaurantController::class, 'show'])->name('restaurants.show');

/* ---------- Cart (guests + customers) ---------- */
Route::middleware('shopper')->prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/items', [CartController::class, 'store'])->name('store');
    Route::patch('/items/{menuItem}', [CartController::class, 'update'])->name('update');
    Route::delete('/items/{menuItem}', [CartController::class, 'destroy'])->name('destroy');
    Route::delete('/', [CartController::class, 'clear'])->name('clear');
});

/* ---------- Authenticated ---------- */
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Customer-only ordering flow
    Route::middleware('role:customer')->group(function () {
        Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
        Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::post('/orders/{order}/reorder', [OrderController::class, 'reorder'])->name('orders.reorder');
        Route::post('/orders/{order}/review', [OrderController::class, 'review'])->name('orders.review');
    });

    // Shared (authorised per-order by OrderPolicy: customer / restaurant owner / admin)
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/status', [OrderController::class, 'status'])->name('orders.status');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
});

/* ---------- Restaurant owner ---------- */
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/', Owner\DashboardController::class)->name('dashboard');

    Route::get('/restaurants', [Owner\RestaurantController::class, 'index'])->name('restaurants.index');
    Route::get('/restaurants/create', [Owner\RestaurantController::class, 'create'])->name('restaurants.create');
    Route::post('/restaurants', [Owner\RestaurantController::class, 'store'])->name('restaurants.store');
    Route::get('/restaurants/{restaurant}/edit', [Owner\RestaurantController::class, 'edit'])->name('restaurants.edit');
    Route::put('/restaurants/{restaurant}', [Owner\RestaurantController::class, 'update'])->name('restaurants.update');

    Route::get('/restaurants/{restaurant}/menu', [Owner\MenuItemController::class, 'index'])->name('menu.index');
    Route::get('/restaurants/{restaurant}/menu/create', [Owner\MenuItemController::class, 'create'])->name('menu.create');
    Route::post('/restaurants/{restaurant}/menu', [Owner\MenuItemController::class, 'store'])->name('menu.store');
    Route::get('/menu-items/{menuItem}/edit', [Owner\MenuItemController::class, 'edit'])->name('menu.edit');
    Route::put('/menu-items/{menuItem}', [Owner\MenuItemController::class, 'update'])->name('menu.update');
    Route::patch('/menu-items/{menuItem}/toggle', [Owner\MenuItemController::class, 'toggle'])->name('menu.toggle');
    Route::delete('/menu-items/{menuItem}', [Owner\MenuItemController::class, 'destroy'])->name('menu.destroy');

    Route::get('/orders', [Owner\OrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}/status', [Owner\OrderController::class, 'updateStatus'])->name('orders.status');
});

/* ---------- Admin ---------- */
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');
    Route::get('/restaurants', [Admin\RestaurantController::class, 'index'])->name('restaurants.index');
    Route::patch('/restaurants/{restaurant}/toggle', [Admin\RestaurantController::class, 'toggle'])->name('restaurants.toggle');
    Route::delete('/restaurants/{restaurant}', [Admin\RestaurantController::class, 'destroy'])->name('restaurants.destroy');
    Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/role', [Admin\UserController::class, 'updateRole'])->name('users.role');
    Route::patch('/users/{user}/toggle', [Admin\UserController::class, 'toggle'])->name('users.toggle');
    Route::delete('/users/{user}', [Admin\UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/orders', [Admin\OrderController::class, 'index'])->name('orders.index');
});

require __DIR__.'/auth.php';
