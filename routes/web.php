<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\ReferralController;
use App\Http\Controllers\AdminController;

// Auth Routes
Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard Routes
Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
Route::get('/payment-success', [DashboardController::class, 'processPaymentSuccess'])->name('payment.success');

// Wallet Routes
Route::get('/wallet', [WalletController::class, 'wallet'])->name('wallet');
Route::post('/withdraw', [WalletController::class, 'withdrawRequest'])->name('withdraw');

// Referral Routes
Route::get('/referrals', [ReferralController::class, 'referrals'])->name('referrals');

// Admin Routes
Route::get('/admin', [AdminController::class, 'adminPanel'])->name('admin');
Route::get('/admin/approve-withdrawal/{id}', [AdminController::class, 'approveWithdrawal']);
Route::get('/admin/reject-withdrawal/{id}', [AdminController::class, 'rejectWithdrawal']);

// Monthly Bonus (Cron Job)
Route::get('/cron/monthly-bonus', [AdminController::class, 'monthlyBonus']);