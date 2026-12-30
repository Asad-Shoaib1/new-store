<?php

// Public storefront routes (guest checkout, no auth required).

use App\Http\Controllers\StripeCheckoutController;
use App\Livewire\Storefront\CartPage;
use App\Livewire\Storefront\CategoryPage;
use App\Livewire\Storefront\Checkout;
use App\Livewire\Storefront\Home;
use App\Livewire\Storefront\OrderConfirmation;
use App\Livewire\Storefront\ProductDetail;
use Illuminate\Support\Facades\Route;

Route::get('/', Home::class)->name('home');
Route::view('/zulf-kahani', 'zulf-kahani')->name('zulf-kahani');
Route::get('/recent-purchases', \App\Http\Controllers\RecentPurchasesController::class)
    ->middleware('throttle:30,1')->name('recent-purchases');

Route::get('/category/{category}', CategoryPage::class)->name('category');
Route::get('/products/{product}', ProductDetail::class)->name('products.show');

Route::get('/cart', CartPage::class)->name('cart');
Route::get('/checkout', Checkout::class)->name('checkout');
Route::get('/checkout/stripe/success', [StripeCheckoutController::class, 'success'])->name('checkout.stripe.success');

Route::get('/orders/{orderNumber}', OrderConfirmation::class)->name('orders.show');
