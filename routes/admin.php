<?php

// Admin panel routes, mounted under /admin behind ['auth', 'admin'] middleware.

use App\Livewire\Admin\Categories;
use App\Livewire\Admin\Announcements;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\OrderDetail;
use App\Livewire\Admin\Orders;
use App\Livewire\Admin\Products;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\HeroSettingsController;

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Dashboard::class)->name('dashboard');
    Route::get('/homepage-video', [HeroSettingsController::class, 'edit'])->name('hero');
    Route::put('/homepage-video', [HeroSettingsController::class, 'update'])->name('hero.update');
    Route::get('/announcements', Announcements::class)->name('announcements');
    Route::get('/products', Products::class)->name('products');
    Route::get('/categories', Categories::class)->name('categories');
    Route::get('/orders', Orders::class)->name('orders');
    Route::get('/orders/{order}', OrderDetail::class)->name('orders.show');
});
