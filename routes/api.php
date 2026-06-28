<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {

    // Public — obtain a token
    Route::post('/login', [AuthController::class, 'login'])->name('api.v1.login');

    // Protected — require a valid Sanctum token
    Route::middleware('auth:sanctum')->group(function (): void {

        Route::post('/logout', [AuthController::class, 'logout'])->name('api.v1.logout');
        Route::get('/me', [AuthController::class, 'me'])->name('api.v1.me');

        Route::get('/users', [UserController::class, 'index'])->name('api.v1.users.index');
        Route::get('/users/{id}', [UserController::class, 'show'])->name('api.v1.users.show');
    });
});
