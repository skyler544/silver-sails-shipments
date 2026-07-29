<?php

declare(strict_types=1);

use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;

Route::get('/', fn (): Response => Inertia::render('Home'));

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/submit-login', fn (): string => 'success');
Route::get('/admin', fn (): Response => Inertia::render('Admin'))
    ->middleware($middleware = 'auth');
