<?php

use App\Http\Controllers\PraktikumAuthController;
use App\Http\Controllers\PraktikumPostController;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/login', 'praktikum.auth.login')->name('login');
    Route::post('/login', [PraktikumAuthController::class, 'store'])
        ->middleware('throttle:praktikum-login')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [PraktikumAuthController::class, 'destroy'])->name('logout');

    Route::prefix('praktikum/auth')->name('praktikum.auth.')->group(function () {
        Route::view('/', 'praktikum.auth.dashboard')->name('dashboard');

        Route::get('/users', function () {
            return view('praktikum.auth.users', [
                'users' => User::orderBy('name')->paginate(15),
            ]);
        })->middleware(['role:admin', 'can:view-admin-dashboard'])->name('users');

        Route::get('/reports', function () {
            return view('praktikum.auth.reports', [
                'postCount' => Post::count(),
            ]);
        })->middleware('can:reports.view')->name('reports');

        Route::resource('posts', PraktikumPostController::class)
            ->middlewareFor(['create', 'store', 'edit', 'update'], 'role:admin,staff')
            ->middlewareFor('destroy', 'role:admin');
    });
});
