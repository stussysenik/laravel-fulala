<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\LiveMenuController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// ── Public ──
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/menu', [PublicController::class, 'menu'])->name('menu');
Route::get('/story', [PublicController::class, 'story'])->name('story');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::get('/gallery', [PublicController::class, 'gallery'])->name('gallery');
Route::get('/reservations', [PublicController::class, 'reservations'])->name('reservations');
Route::post('/reservations', [PublicController::class, 'storeReservation']);

// ── Admin Auth ──
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login']);
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// ── Admin API (auth-protected) ──
Route::middleware('auth')->prefix('admin/api')->name('admin.api.')->group(function () {
    Route::get('/stats', [AdminController::class, 'apiStats'])->name('stats');
});

// ── Admin (auth-protected) ──
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Menu
    Route::get('/menu', [AdminController::class, 'menuIndex'])->name('menu');
    Route::post('/menu', [AdminController::class, 'menuStore']);
    Route::put('/menu/{menuItem}', [AdminController::class, 'menuUpdate'])->name('menu.update');
    Route::delete('/menu/{menuItem}', [AdminController::class, 'menuDestroy'])->name('menu.destroy');
    Route::patch('/menu/{menuItem}/toggle', [AdminController::class, 'menuToggle'])->name('menu.toggle');

    // Categories
    Route::post('/categories', [AdminController::class, 'categoryStore'])->name('categories.store');
    Route::put('/categories/{category}', [AdminController::class, 'categoryUpdate'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminController::class, 'categoryDestroy'])->name('categories.destroy');

    // Orders
    Route::get('/orders', [AdminController::class, 'ordersIndex'])->name('orders');
    Route::patch('/orders/{order}/status', [AdminController::class, 'orderUpdateStatus'])->name('orders.status');

    // Reservations
    Route::get('/reservations', [AdminController::class, 'reservationsIndex'])->name('reservations');
    Route::put('/reservations/{reservation}', [AdminController::class, 'reservationUpdate'])->name('reservations.update');

    // Tables
    Route::get('/tables', [AdminController::class, 'tablesIndex'])->name('tables');
    Route::post('/tables', [AdminController::class, 'tableStore']);
    Route::put('/tables/{table}', [AdminController::class, 'tableUpdate'])->name('tables.update');

    // Floor Plans
    Route::get('/floor-plans', [AdminController::class, 'floorPlansIndex'])->name('floor-plans');
    Route::post('/floor-plans', [AdminController::class, 'floorPlanStore']);

    // QR Codes
    Route::get('/qr-codes', [AdminController::class, 'qrCodesIndex'])->name('qr-codes');
    Route::post('/qr-codes', [AdminController::class, 'qrCodeStore']);

    // Gallery
    Route::get('/gallery', [AdminController::class, 'galleryIndex'])->name('gallery');
    Route::post('/gallery', [AdminController::class, 'galleryStore']);
    Route::delete('/gallery/{galleryItem}', [AdminController::class, 'galleryDestroy'])->name('gallery.destroy');

    // Settings
    Route::get('/settings', [AdminController::class, 'settingsIndex'])->name('settings');
    Route::put('/settings', [AdminController::class, 'settingsUpdate'])->name('settings.update');

    // Users (owner only)
    Route::middleware('role:owner')->group(function () {
        Route::get('/users', [AdminController::class, 'usersIndex'])->name('users');
        Route::post('/users', [AdminController::class, 'userStore']);
        Route::put('/users/{user}', [AdminController::class, 'userUpdate'])->name('users.update');
        Route::delete('/users/{user}', [AdminController::class, 'userDestroy'])->name('users.destroy');
    });
});

// ── Live Menu ──
Route::get('/live-menu', [LiveMenuController::class, 'show'])->name('live-menu');
Route::get('/tv/dumplings', [LiveMenuController::class, 'tvDumplings'])->name('tv.dumplings');
Route::get('/tv/noodles', [LiveMenuController::class, 'tvNoodles'])->name('tv.noodles');
Route::get('/tv/info', [LiveMenuController::class, 'tvInfo'])->name('tv.info');

// Order
Route::get('/order/{code?}', [LiveMenuController::class, 'order'])->name('live-menu.order');
Route::post('/cart/add', [LiveMenuController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/submit', [LiveMenuController::class, 'submitOrder'])->name('cart.submit');

// API
Route::get('/api/menu', [LiveMenuController::class, 'apiMenu']);
Route::get('/api/waiting-time', [LiveMenuController::class, 'waitingTime']);

// Exports
Route::get('/export/menu.pdf', [ExportController::class, 'menuPdf'])->name('export.menu.pdf');
Route::get('/export/menu.csv', [ExportController::class, 'menuCsv'])->name('export.menu.csv');
Route::get('/export/orders.csv', [ExportController::class, 'ordersCsv'])->name('export.orders.csv');
