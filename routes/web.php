<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SessionController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;

Route::get('/', fn (): Response => Inertia::render('Home'));

Route::middleware('guest')->group(function (): void {
    Route::get('/admin/login', [SessionController::class, 'show'])->name('login');
    Route::post('/admin/login', [SessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::delete('/admin/logout', [SessionController::class, 'destroy'])->name('logout');
    Route::get('/admin', [DashboardController::class, 'show'])->name('admin.dashboard');
});
