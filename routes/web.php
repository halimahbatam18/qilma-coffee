<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\RawMaterialController;
use App\Http\Controllers\MaterialPurchaseController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\ProductRecipeController;
use App\Models\Customer;


// ==========================================
// DASHBOARD ADMIN
// ==========================================

Route::get('/', [DashboardController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('dashboard');


// ==========================================
// DASHBOARD DAN TRANSAKSI KASIR
// ==========================================

Route::middleware(['auth', 'role:kasir'])->group(function () {

    // Dashboard Kasir
    Route::get('/cashier/dashboard', [CashierController::class, 'dashboard'])
        ->name('cashier.dashboard');

    // Transaksi Baru
    Route::get('/cashier/transactions/create', [CashierController::class, 'create'])
        ->name('cashier.transactions.create');

    Route::post('/cashier/transactions', [CashierController::class, 'store'])
        ->name('cashier.transactions.store');

    // Pesanan Kasir
    Route::get('/cashier/orders', [CashierController::class, 'orders'])
        ->name('cashier.orders');

    // Verifikasi Pembayaran Transaksi Offline
    Route::post(
        '/cashier/orders/{order}/verify',
        [OrderController::class, 'verifyOfflinePayment']
    )->name('cashier.orders.verify');

    // Riwayat Transaksi
    Route::get('/cashier/history', [CashierController::class, 'history'])
        ->name('cashier.history');

});


// ==========================================
// HALAMAN CUSTOMER
// ==========================================

Route::get('/shop', [ProductController::class, 'shop'])
    ->name('shop');


// ==========================================
// KHUSUS ADMIN
// ==========================================

Route::middleware(['auth', 'role:admin'])->group(function () {

    // DASHBOARD DAN PRODUK
    Route::resource('products', ProductController::class);

    // PESANAN ADMIN
    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::resource('orders', OrderController::class)
        ->except(['index']);

    // Verifikasi Pembayaran Online
    Route::post(
        '/orders/{order}/verify-payment',
        [OrderController::class, 'verifyPayment']
    )->name('orders.verifyPayment');

    // PELANGGAN
    Route::get(
        '/customers/{customer}/orders',
        [CustomerController::class, 'orders']
    )->name('customers.orders');

    Route::resource('customers', CustomerController::class);

    // STOK BAHAN BAKU
    Route::resource('raw-materials', RawMaterialController::class);

    // PEMBELIAN BAHAN BAKU
    Route::resource(
        'material-purchases',
        MaterialPurchaseController::class
    )->only(['index', 'create', 'store']);

    // RESEP PRODUK

     Route::resource(
         'product-recipes',
        ProductRecipeController::class );

    // PENGELUARAN
    Route::resource('expenses', ExpenseController::class);

    });
  

// ==========================================
// KERANJANG
// ==========================================

Route::post('/cart/add/{product}', [CartController::class, 'add'])
    ->name('cart.add');

Route::get('/cart', [CartController::class, 'index'])
    ->name('cart.index');

Route::patch('/cart/update/{id}', [CartController::class, 'update'])
    ->name('cart.update');

Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])
    ->name('cart.remove');


// ==========================================
// CHECKOUT
// ==========================================

Route::get('/checkout', [CheckoutController::class, 'index'])
    ->name('checkout.index');

Route::post('/checkout', [CheckoutController::class, 'store'])
    ->name('checkout.store');


// ==========================================
// PEMBAYARAN TRANSFER
// ==========================================

Route::get('/transfer/{order}', [CheckoutController::class, 'transfer'])
    ->name('checkout.transfer');

Route::post(
    '/transfer/{order}/confirm',
    [CheckoutController::class, 'confirmTransfer']
)->name('checkout.transfer.confirm');

Route::get(
    '/transfer/{order}/status',
    [CheckoutController::class, 'paymentStatus']
)->name('checkout.transfer.status');


// ==========================================
// PROFILE
// ==========================================

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});


// ==========================================
// CUSTOMER ACCOUNT
// ==========================================

Route::get('/my-account', function () {

    $user = auth()->user();

    $customer = Customer::where('email', $user->email)->first();

    $orders = $customer
        ? $customer->orders()->latest('tanggal_pesanan')->get()
        : collect();

    return view('customer.dashboard', compact(
        'user',
        'customer',
        'orders'
    ));

})->middleware(['auth', 'role:user'])
  ->name('customer.dashboard');


// ==========================================
// AUTHENTICATION
// ==========================================

require __DIR__.'/auth.php';