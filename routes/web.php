
<?php

use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');
});

// Authenticated routes
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Product routes
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');

    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    Route::patch('/products/{product}/sold', [ProductController::class, 'markAsSold'])
        ->name('products.sold');

    // Submit product report (all authenticated users)
    Route::post('/products/{product}/report', [ReportController::class, 'store'])
        ->name('products.report');
});

// Admin-only routes
Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    // Product Management
    Route::get('/admin/products', [AdminController::class, 'products'])
        ->name('admin.products');

    Route::delete('/admin/products/{product}', [AdminController::class, 'deleteProduct'])
        ->name('admin.products.delete');

    // User Management
    Route::get('/admin/users', [AdminController::class, 'users'])
        ->name('admin.users');

    Route::delete('/admin/users/{user}', [AdminController::class, 'deleteUser'])
        ->name('admin.users.delete');
    // Reports Management
    Route::get('/admin/reports', [AdminController::class, 'reports'])
    ->name('admin.reports');
    Route::patch('/admin/reports/{report}/status', [AdminController::class, 'updateReportStatus'])
    ->name('admin.reports.status');
    Route::delete('/admin/reports/{report}', [AdminController::class, 'deleteReport'])
    ->name('admin.reports.delete');
    Route::delete('/admin/products/{product}', [AdminController::class, 'deleteProduct'])
    ->name('admin.products.delete');
});

// Public homepage
Route::get('/', [ProductController::class, 'index'])->name('home');
