<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Categories
    Route::get('/categories', fn() => view('categories.index'))->name('categories.index');

    // Products
    Route::get('/products', fn() => view('products.index'))->name('products.index');
    Route::get('/products/create', fn() => view('products.create'))->name('products.create');
    Route::get('/products/{product}/edit', fn($product) => view('products.edit', ['productId' => $product]))->name('products.edit');

    // Inventory
    Route::get('/inventory', fn() => view('inventory.index'))->name('inventory.index');
    Route::get('/suppliers', fn() => view('inventory.suppliers'))->name('suppliers.index');
    Route::get('/purchase-orders', fn() => view('inventory.purchase-orders'))->name('purchase-orders.index');

    // POS & Sales
    Route::get('/pos', fn() => view('pos.index'))->name('pos');
    Route::get('/sales', fn() => view('sales.index'))->name('sales.index');
    Route::get('/sales/{sale}/receipt', [SaleController::class, 'receipt'])->name('sales.receipt');

    // Refunds
    Route::get('/refunds', fn() => view('refunds.index'))->name('refunds.index');

    // Reports
    Route::get('/reports/daily', fn() => view('reports.daily'))->name('reports.daily');
    Route::get('/reports/products', fn() => view('reports.products'))->name('reports.products');
    Route::get('/reports/stock', fn() => view('reports.stock'))->name('reports.stock');
    Route::get('/reports/airtime', fn() => view('reports.airtime'))->name('reports.airtime');
    Route::get('/reports/profit', fn() => view('reports.profit'))->name('reports.profit');
});

require __DIR__.'/auth.php';
