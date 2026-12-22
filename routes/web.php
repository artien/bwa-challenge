<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RentReportController;
use App\Http\Controllers\RentReportPdfController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::resource('reports', RentReportController::class);
    Route::get('/reports/{report}/pdf', RentReportPdfController::class)->name('reports.pdf');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});
