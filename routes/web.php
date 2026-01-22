<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AIController;
use Illuminate\Support\Facades\Auth;


// الصفحة الرئيسية - Dashboard
Route::get('/', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// تسجيل الدخول، التسجيل، تسجيل الخروج
Auth::routes();

// --------------------
// Incomes Routes
// --------------------
Route::middleware('auth')->group(function () {

    // Incomes
    Route::get('/incomes', [IncomeController::class, 'index'])->name('incomes.index');
    Route::post('/incomes', [IncomeController::class, 'store'])->name('incomes.store');

    // Categories
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');

    // Expenses
    Route::get('/expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
    Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');

    // AI Optimization
    Route::match(['get', 'post'], '/ai-optimize', [AIController::class, 'optimize'])->name('ai.optimize');
    
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
