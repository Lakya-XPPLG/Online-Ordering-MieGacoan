<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\CustomerLoginController;
use App\Http\Controllers\CustomerMenuController;
use App\Http\Controllers\AdminMenuController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AdminOrderController;

// Customer routes
Route::get('/', [CustomerLoginController::class, 'showCustomerLogin'])->name('customer.login');
Route::post('/customer-login', [CustomerLoginController::class, 'customerLogin'])->name('customer.store');
Route::get('/admin-access', [CustomerLoginController::class, 'showAdminAccess'])->name('admin.access');
Route::post('/admin-verify', [CustomerLoginController::class, 'verifyAdminCode'])->name('admin.verify');
Route::post('/customer-logout', [CustomerLoginController::class, 'logout'])->name('customer.logout');

// Customer menu routes
Route::get('/menu', [CustomerMenuController::class, 'index'])->name('customer.menu');
Route::get('/api/menu-data', [CustomerMenuController::class, 'getMenuData'])->name('api.menu-data');
Route::post('/api/cart/save', [CustomerMenuController::class, 'saveCart'])->name('api.cart.save');

// Checkout routes
Route::get('/checkout', [CheckoutController::class, 'showCheckoutForm'])->name('checkout.form');
Route::post('/checkout', [CheckoutController::class, 'storeOrder'])->name('checkout.store');

// Admin authentication routes (only accessible after admin code verification)
Auth::routes();

// Admin menu routes
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::resource('menus', AdminMenuController::class);
    Route::post('menus/{id}/toggle-availability', [AdminMenuController::class, 'toggleAvailability'])->name('menus.toggle-availability');
    Route::post('menus/{id}/update-stock', [AdminMenuController::class, 'updateStock'])->name('menus.update-stock');
    
    // Admin order routes
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::put('orders/{order}/payment-status', [AdminOrderController::class, 'updatePaymentStatus'])->name('orders.updatePaymentStatus');
    Route::delete('orders/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
