<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DriverController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Root redirect
Route::get('/', fn () => redirect()->route('admin.dashboard'));

// Authentication routes
Route::get('/login',  [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin routes — protected by auth middleware
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // User Management
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/',                    [UserController::class, 'index'])->name('index');
        Route::get('/create',              [UserController::class, 'create'])->name('create');
        Route::post('/',                   [UserController::class, 'store'])->name('store');
        Route::get('/{user}',              [UserController::class, 'show'])->name('show');
        Route::get('/{user}/edit',         [UserController::class, 'edit'])->name('edit');
        Route::put('/{user}',              [UserController::class, 'update'])->name('update');
        Route::delete('/{user}',           [UserController::class, 'destroy'])->name('destroy');
        Route::post('/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('toggle-status');
    });

    // Role & Permission Management
    Route::resource('roles', RoleController::class)->except(['show']);

    // Product Management
    Route::prefix('products')->name('products.')->group(function () {
        Route::get('/',              [ProductController::class, 'index'])->name('index');
        Route::get('/create',        [ProductController::class, 'create'])->name('create');
        Route::post('/',             [ProductController::class, 'store'])->name('store');
        Route::get('/search',        [ProductController::class, 'search'])->name('search');
        Route::get('/{product}',     [ProductController::class, 'show'])->name('show');
        Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('edit');
        Route::put('/{product}',     [ProductController::class, 'update'])->name('update');
        Route::delete('/{product}',  [ProductController::class, 'destroy'])->name('destroy');
    });

    // Driver Management
    Route::resource('drivers', DriverController::class);

    // Order Management
    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/',                    [OrderController::class, 'index'])->name('index');
        Route::get('/create',              [OrderController::class, 'create'])->name('create');
        Route::post('/',                   [OrderController::class, 'store'])->name('store');
        Route::get('/{order}',             [OrderController::class, 'show'])->name('show');
        Route::get('/{order}/edit',        [OrderController::class, 'edit'])->name('edit');
        Route::put('/{order}',             [OrderController::class, 'update'])->name('update');
        Route::delete('/{order}',          [OrderController::class, 'destroy'])->name('destroy');
        Route::post('/{order}/status',     [OrderController::class, 'updateStatus'])->name('update-status');
        Route::get('/{order}/kot',         [OrderController::class, 'kot'])->name('kot');
        Route::get('/{order}/kot-pdf',     [OrderController::class, 'kotPdf'])->name('kot-pdf');
    });

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/driver-orders',   [ReportController::class, 'driverOrders'])->name('driver-orders');
        Route::get('/export/excel',    [ReportController::class, 'exportExcel'])->name('export-excel');
        Route::get('/export/pdf',      [ReportController::class, 'exportPdf'])->name('export-pdf');
        Route::get('/export/csv',      [ReportController::class, 'exportCsv'])->name('export-csv');
    });

    // Settings
    Route::get('/settings',  [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
});
