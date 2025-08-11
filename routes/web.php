<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\admin\LoginController as AdminLoginController;
use App\Http\Controllers\admin\DashboardController as AdminDashboardController;

Route::get('/', function () {
    return redirect()->route('account.login');
});

//guest middleware
Route::group(['prefix' => 'account'], function () {
    Route::group(['middleware' => 'guest'], function () {
        Route::get('/', [LoginController::class, 'index'])->name('account.login');
        Route::get('register', [LoginController::class, 'register'])->name('account.register');
        Route::post('process-register', [LoginController::class, 'processRegister'])->name('account.processRegister');
        Route::post('authenticate', [LoginController::class, 'authenticate'])->name('account.authenticate');
    });

    //Authenticated middleware
    Route::group(['middleware' => 'auth'], function () {
        Route::get('logout', [LoginController::class, 'logout'])->name('account.logout');
        Route::get('dashboard', [DashboardController::class, 'index'])->name('account.dashboard');
        Route::get('sppt', [DashboardController::class, 'sppt'])->name('account.sppt');
        Route::get('profile', [DashboardController::class, 'profile'])->name('account.profile');
        Route::get('lebihbayar', [DashboardController::class, 'lebihbayar'])->name('account.lebihbayar');
        Route::get('kurangbayar', [DashboardController::class, 'kurangbayar'])->name('account.kurangbayar');
        Route::get('tagihan', [DashboardController::class, 'tagihan'])->name('account.tagihan');
        Route::post('proccess-inquiry', [DashboardController::class, 'inquiry'])->name('account.inquiry');
        Route::post('proccess-payment', [DashboardController::class, 'payment'])->name('account.payment');
        Route::get('pembayaran', [DashboardController::class, 'pembayaran'])->name('account.pembayaran');
        Route::get('api/pembayaran', [PembayaranController::class, 'getPembayaran']);
    });
});

//admin middleware
Route::group(['prefix' => 'admin'], function () {
    Route::group(['middleware' => 'admin.guest'], function () {
        Route::get('login', [AdminLoginController::class, 'index'])->name('admin.login');
        Route::post('authenticate', [AdminLoginController::class, 'authenticate'])->name('admin.authenticate');
    });

    //Authenticated middleware
    Route::group(['middleware' => 'admin.auth'], function () {
        Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('logout', [AdminLoginController::class, 'logout'])->name('admin.logout');
    });
});
