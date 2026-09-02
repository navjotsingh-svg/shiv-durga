<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepositController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\FestivalController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('donations/import', [DonationController::class, 'importForm'])->name('donations.import');
    Route::post('donations/import', [DonationController::class, 'import'])->name('donations.import.store');
    Route::get('donations/template', [DonationController::class, 'downloadTemplate'])->name('donations.template');
    Route::get('donations/export', [DonationController::class, 'export'])->name('donations.export');
    Route::get('donations/{donation}/receipt', [DonationController::class, 'receipt'])->name('donations.receipt');
    Route::post('donations/{donation}/whatsapp-share', [DonationController::class, 'recordWhatsappShare'])->name('donations.whatsapp-share');

    Route::resource('donations', DonationController::class);
    Route::get('expenses/import', [ExpenseController::class, 'importForm'])->name('expenses.import');
    Route::post('expenses/import', [ExpenseController::class, 'import'])->name('expenses.import.store');
    Route::get('expenses/template', [ExpenseController::class, 'downloadTemplate'])->name('expenses.template');
    Route::get('expenses/export', [ExpenseController::class, 'export'])->name('expenses.export');
    Route::get('expenses/{expense}/bill-photo/{path}', [ExpenseController::class, 'billPhoto'])->name('expenses.bill-photo');

    Route::resource('expenses', ExpenseController::class);

    Route::resource('festivals', FestivalController::class)->except(['show']);

    Route::resource('expense-categories', ExpenseCategoryController::class)->except(['show']);

    Route::get('deposits/{deposit}/slip-photo/{path}', [DepositController::class, 'slipPhoto'])->name('deposits.slip-photo');
    Route::resource('deposits', DepositController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
