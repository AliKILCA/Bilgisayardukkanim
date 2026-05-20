<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\PaymentMethodController;
use Illuminate\Support\Facades\Route;

// --- E-TİCARET VİTRİN ROTALARIMIZ ---
Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::get('/kategori/{category}', [ProductController::class, 'category'])->name('products.category');
Route::get('/product/{product:slug}', [ProductController::class, 'show'])->name('products.show');

// --- SEPET ROTALARIMIZ (all cart actions require authentication) ---
Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/update/{product}', [CartController::class, 'updateQuantity'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
});

// --- SİPARİŞ VE ÖDEME ROTALARIMIZ ---
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success')->middleware('auth');

// --- ADMIN KONTROL PANELİ ROTALARIMIZ ---
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::resource('products', AdminProductController::class);
    Route::get('/users', [\App\Http\Controllers\AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [\App\Http\Controllers\AdminUserController::class, 'show'])->name('users.show');
    Route::get('/orders', [\App\Http\Controllers\AdminOrderController::class, 'index'])->name('orders.index');
    Route::post('/orders/{order}/status', [\App\Http\Controllers\AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
});

// --- BREEZE (GİRİŞ/KAYIT/PROFİL) ROTALARI ---
Route::get('/dashboard', function (\Illuminate\Http\Request $request) {
    if (auth()->check() && auth()->user()->is_admin == 1) {
        return redirect()->route('admin.dashboard');
    }

    $user = auth()->user();
    $activeOrdersCount = $user->orders()->where('status', '!=', 'delivered')->count();
    $addressesCount = $user->addresses()->count();
    $cartItemsCount = collect($request->session()->get('cart', []))->sum('quantity');
    $recentOrders = $user->orders()->latest()->take(3)->get();

    return view('dashboard', compact('activeOrdersCount', 'addressesCount', 'cartItemsCount', 'recentOrders'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/siparislerim', function () {
        $orders = auth()->user()->orders()->latest()->get();
        return view('user.orders', compact('orders'));
    })->name('user.orders');
    Route::get('/siparislerim/{order}', function (\App\Models\Order $order) { if ($order->user_id !== auth()->id()) abort(403); return view('user.order_detail', compact('order')); })->name('user.orders.show');
    Route::resource('adreslerim', AddressController::class)->names('user.addresses');
    Route::get('/odeme-yontemleri', [PaymentMethodController::class, 'index'])->name('user.payments');
    Route::get('/odeme-yontemleri/yeni', [PaymentMethodController::class, 'create'])->name('user.payments.create');
    Route::post('/odeme-yontemleri', [PaymentMethodController::class, 'store'])->name('user.payments.store');
    Route::delete('/odeme-yontemleri/{paymentMethod}', [PaymentMethodController::class, 'destroy'])->name('user.payments.destroy');
});

// --- TEMPORARY ADMIN-MAKER ROUTE (REMOVE AFTER USE) ---
Route::get('/make-me-admin', function () {
    $user = \App\Models\User::where('email', 'darkbyte101010@gmail.com')->first();
    if ($user) {
        $user->update(['is_admin' => 1]);
        return "Success! Darkbyte is now an admin. Go back and login again.";
    }
    return "User not found!";
});

require __DIR__.'/auth.php';
