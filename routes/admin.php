<?php

use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Products\Index as ProductsIndex;
use App\Livewire\Admin\Roles\Index as RolesIndex;
use App\Livewire\Admin\Users\Index as UsersIndex;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'verified', 'admin'])
    ->group(function (): void {
        Route::livewire('/', Dashboard::class)->name('dashboard');
        Route::livewire('/users', UsersIndex::class)->name('users.index');
        Route::livewire('/products', ProductsIndex::class)->name('products.index');
        Route::livewire('/roles', RolesIndex::class)->name('roles.index');
    });
