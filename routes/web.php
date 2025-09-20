<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\AssetCategoryController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DispositionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// Redirect root to dashboard if authenticated
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

// Asset Management Routes
Route::middleware(['auth', 'role:superadmin,admin,staff'])->group(function () {
    Route::resource('assets', AssetController::class);
    Route::get('/assets/{id}/restore', [AssetController::class, 'restore'])->name('assets.restore')->middleware('role:superadmin');
});

// Asset Category Management Routes
Route::middleware(['auth', 'role:superadmin,admin'])->group(function () {
    Route::resource('asset-categories', AssetCategoryController::class);
});

// Transaction Management Routes
Route::middleware(['auth', 'role:superadmin,admin,staff'])->group(function () {
    Route::resource('transactions', TransactionController::class);
    Route::get('/transactions/{id}/restore', [TransactionController::class, 'restore'])->name('transactions.restore')->middleware('role:superadmin');
    Route::post('/transactions/{id}/approve', [TransactionController::class, 'approve'])->name('transactions.approve')->middleware('role:superadmin,admin,kepala_desa');
    Route::post('/transactions/{id}/reject', [TransactionController::class, 'reject'])->name('transactions.reject')->middleware('role:superadmin,admin,kepala_desa');
});

// Disposition Management Routes
Route::middleware(['auth', 'role:superadmin,admin,staff'])->group(function () {
    Route::resource('dispositions', DispositionController::class);
    Route::get('/dispositions/{id}/restore', [DispositionController::class, 'restore'])->name('dispositions.restore')->middleware('role:superadmin');
    Route::post('/dispositions/{id}/approve', [DispositionController::class, 'approve'])->name('dispositions.approve')->middleware('role:superadmin,admin,kepala_desa');
    Route::post('/dispositions/{id}/reject', [DispositionController::class, 'reject'])->name('dispositions.reject')->middleware('role:superadmin,admin,kepala_desa');
});

// Report Routes
Route::middleware(['auth', 'role:superadmin,admin,staff,kepala_desa'])->group(function () {
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/transactions', [ReportController::class, 'transactions'])->name('reports.transactions');
    Route::get('/reports/assets', [ReportController::class, 'assets'])->name('reports.assets');
    Route::get('/reports/dispositions', [ReportController::class, 'dispositions'])->name('reports.dispositions');
});
