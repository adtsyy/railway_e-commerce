<?php

use App\Http\Controllers\API\MidtransController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', function () {
    // Jika user login, redirect ke dashboard sesuai role
    if (auth()->check()) {
        // Cek role admin
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin-dashboard');
        }
        // Kalau ada role lain, bisa redirect ke user dashboard
        return redirect('/home'); 
    }
    return redirect()->route('login'); // belum login
});

// Dashboard (admin)
Route::prefix('dashboard')
    ->middleware(['auth:sanctum','admin'])
    ->group(function() {
        Route::get('/', [DashboardController::class, 'index'])
            ->name('admin-dashboard');
        Route::resource('food', FoodController::class);
        Route::resource('users', UserController::class);

        Route::get('transactions/{id}/status/{status}', [TransactionController::class, 'changeStatus'])
            ->name('transactions.changeStatus');
        Route::resource('transactions', TransactionController::class);
    });

// Midtrans Related (bebas akses)
Route::get('midtrans/success', [MidtransController::class, 'success']);
Route::get('midtrans/unfinish', [MidtransController::class, 'unfinish']);
Route::get('midtrans/error', [MidtransController::class, 'error']);
