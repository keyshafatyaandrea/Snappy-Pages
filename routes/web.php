<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MagazineController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\TransactionController;

// ==========================
// Frontend / User
// ==========================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/magazine/{magazine}', [HomeController::class, 'show'])->name('magazine.show');

// Auth Views
Route::get('/login', [UserController::class, 'showLoginForm'])->name('login');
Route::get('/signup', [UserController::class, 'showRegisterForm'])->name('signup.form');

// Auth Actions
Route::post('/login', [UserController::class, 'login'])->name('user.login');
Route::post('/register', [UserController::class, 'store'])->name('user.register');
Route::post('/logout', [UserController::class, 'logout'])->name('user.logout');

// User Flow (Magazines)
Route::get('/magazines/list', [MagazineController::class, 'userList'])->name('magazines.list');
Route::get('/magazines/{id}/detail', [MagazineController::class, 'userShow'])->name('magazines.detail');
Route::get('/magazines/{id}/read', [MagazineController::class, 'read'])->name('magazines.read');

// Filter by Category (untuk user)
Route::get('/category/{id}', [MagazineController::class, 'byCategory'])->name('magazines.byCategory');

// Comments (khusus user, terkait majalah)
Route::post('/magazines/{id}/comments', [CommentController::class, 'store'])
    ->name('comments.store')
    ->middleware('auth');
Route::post('comments/restore/{id}', [CommentController::class, 'restore'])
    ->name('comments.restore')
    ->middleware('auth');

// Transactions (user)
Route::resource('transactions', TransactionController::class);
Route::post('transactions/restore/{id}', [TransactionController::class, 'restore'])
    ->name('transactions.restore')
    ->middleware('auth');

// User Flow (Pembelian Majalah)
Route::post('/magazines/{id}/buy', [TransactionController::class, 'buy'])->name('magazines.buy');
Route::get('/transactions/{id}/payment', [TransactionController::class, 'payment'])->name('transactions.payment');
Route::post('/transactions/{id}/confirm', [TransactionController::class, 'confirm'])->name('transactions.confirm');
Route::get('/transactions/{id}/result', [TransactionController::class, 'result'])->name('transactions.result');

// Akun User
Route::get('/account', [UserController::class, 'account'])->name('account.menu');
Route::get('/account/my-magazines', [TransactionController::class, 'myMagazines'])->name('account.myMagazines');
Route::get('/account/history/{id}/access', [UserController::class, 'reaccess'])->name('account.reaccess');
Route::get('/account/settings', [UserController::class, 'settings'])->name('account.settings');

// ==========================
// Admin Area
// ==========================
Route::middleware('auth')->prefix('admin')->group(function () {
    // Dashboard
    Route::get('/dashboard', [UserController::class, 'adminDashboard'])->name('admin.dashboard');

    // Chart Data API
    Route::get('/reports/sales/chart-data', [UserController::class, 'getChartData'])
        ->name('reports.sales.chart-data');
    Route::get('/reports/sales/chart-data/{year}/{month}', [TransactionController::class, 'salesChartDataByMonth'])
        ->name('reports.sales.chart-data.month');

    // CRUD User
    Route::get('/users', [UserController::class, 'index'])->name('admin.users');
    Route::get('/users/create', [UserController::class, 'create'])->name('admin.users.create');
    Route::post('/users', [UserController::class, 'store'])->name('admin.users.store');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');

    // CRUD Magazines (khusus admin)
    Route::resource('magazines', MagazineController::class)
        ->except(['show'])
        ->names('admin.magazines');

    // CRUD Categories (khusus admin)
    Route::resource('categories', CategoryController::class)->names('admin.categories');

    // Transaksi Admin
    Route::get('/transactions', [TransactionController::class, 'index'])->name('admin.transactions');
    Route::get('/reports/sales', [TransactionController::class, 'salesReport'])->name('reports.sales');

    // Export Excel user
    Route::get('/users/export/excel', [UserController::class, 'exportExcel'])
        ->name('admin.users.export.excel');

    // Export PDF user
    Route::get('/admin/users/export/pdf', [UserController::class, 'exportPdf'])
        ->name('admin.users.export.pdf');

    // Data Sampah User
    Route::get('/users/trash', [UserController::class, 'trash'])->name('admin.users.trash');
    Route::post('/users/{id}/restore', [UserController::class, 'restore'])->name('admin.users.restore');
    Route::delete('/users/{id}/force', [UserController::class, 'forceDelete'])->name('admin.users.forceDelete');

    // Export data majalah
    Route::get('/magazines/export/excel', [MagazineController::class, 'exportExcel'])
        ->name('admin.magazines.export.excel');

    // Data Sampah Majalah
    Route::get('/magazines/trash', [MagazineController::class, 'trash'])->name('admin.magazines.trash');
    Route::post('/magazines/{id}/restore', [MagazineController::class, 'restore'])->name('admin.magazines.restore');
    Route::delete('/magazines/{id}/force', [MagazineController::class, 'forceDelete'])->name('admin.magazines.forceDelete');

    // Data Sampah Kategori
    Route::get('/categories/trash', [CategoryController::class, 'trash'])->name('admin.categories.trash');
    Route::post('/categories/{id}/restore', [CategoryController::class, 'restore'])->name('admin.categories.restore');
    Route::delete('/categories/{id}/force', [CategoryController::class, 'forceDelete'])->name('admin.categories.forceDelete');
});

// ==========================
// Like Feature (User) - DI LUAR ADMIN GROUP
// ==========================
Route::post('/magazines/{id}/like', [MagazineController::class, 'toggleLike'])
    ->name('magazines.like')
    ->middleware('auth');

Route::get('/liked-magazines', [MagazineController::class, 'liked'])
    ->name('magazines.liked')
    ->middleware('auth');