<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RevenueController;
use App\Http\Controllers\Admin\TopProductsController;
use Illuminate\Support\Facades\Route;

// Core Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
Route::get('/index', [DashboardController::class, 'index']);
Route::get('/admin', fn () => redirect()->route('admin.dashboard'));

// Live MySQL Revenue Reports (filter + Chart.js + CSV export)
Route::get('/revenue', [RevenueController::class, 'index'])->name('admin.revenue');
Route::get('/revenue/export', [RevenueController::class, 'export'])->name('admin.revenue.export');

// Live MySQL Top Products (filter + search + CSV export)
Route::get('/top-products', [TopProductsController::class, 'index'])->name('admin.top-products');
Route::get('/top-products/export', [TopProductsController::class, 'export'])->name('admin.top-products.export');

// Live MySQL Products & Catalog
Route::get('/products', [DashboardController::class, 'products'])->name('admin.products');
Route::get('/add-product', [DashboardController::class, 'createProduct'])->name('admin.products.create');
Route::post('/products', [DashboardController::class, 'storeProduct'])->name('admin.products.store');
Route::patch('/products/{product}/approval', [DashboardController::class, 'approveProduct'])->name('admin.products.approval');
Route::get('/vendor-products', fn () => app(DashboardController::class)->products(request()->merge(['approval' => 'pending'])));
Route::get('/categories', [DashboardController::class, 'categories'])->name('admin.categories');

// Live MySQL Vendors
Route::get('/vendors', [DashboardController::class, 'vendors'])->name('admin.vendors');
Route::get('/vendor-requests', fn () => app(DashboardController::class)->vendors(request()->merge(['status' => 'pending'])));
Route::patch('/vendors/{vendor}/status', [DashboardController::class, 'updateVendorStatus'])->name('admin.vendors.status');

// Live MySQL Customers
Route::get('/customers', [DashboardController::class, 'customers'])->name('admin.customers');

// Live MySQL Orders & Invoices
Route::get('/orders', [DashboardController::class, 'orders'])->name('admin.orders');
Route::get('/orders/export', [DashboardController::class, 'exportOrders'])->name('admin.orders.export');
Route::get('/recent-orders', [DashboardController::class, 'recentOrders'])->name('admin.recent-orders');
Route::get('/pending-orders', fn () => app(DashboardController::class)->orders('pending', 'pending-orders'));
Route::get('/processing-orders', fn () => app(DashboardController::class)->orders('processing', 'processing-orders'));
Route::get('/completed-orders', fn () => app(DashboardController::class)->orders('completed', 'completed-orders'));
Route::get('/cancelled-orders', fn () => app(DashboardController::class)->orders('cancelled', 'cancelled-orders'));
Route::get('/returned-orders', fn () => app(DashboardController::class)->orders('returned', 'returned-orders'));
Route::patch('/orders/{order}/status', [DashboardController::class, 'updateOrderStatus'])->name('admin.orders.status');
Route::get('/invoices', [DashboardController::class, 'invoices'])->name('admin.invoices');

// Live MySQL Coupons
Route::get('/coupons', [DashboardController::class, 'coupons'])->name('admin.coupons');
Route::post('/coupons', [DashboardController::class, 'storeCoupon'])->name('admin.coupons.store');
Route::delete('/coupons/{coupon}', [DashboardController::class, 'destroyCoupon'])->name('admin.coupons.destroy');

// Live MySQL Settings & Currency Switcher
Route::get('/settings', [DashboardController::class, 'settings'])->name('admin.settings');
Route::post('/settings', [DashboardController::class, 'saveSettings'])->name('admin.settings.save');
Route::get('/currency-settings', [DashboardController::class, 'currencySettings'])->name('admin.currency-settings');
Route::post('/currency-settings/default', [DashboardController::class, 'setDefaultCurrency'])->name('admin.currency.default');
Route::patch('/currency-settings/{id}/toggle', [DashboardController::class, 'toggleCurrency'])->name('admin.currency.toggle');

// All remaining eBazaar pages (exact converted Tailwind Blade views — 92/92 complete!)
Route::get('/{slug}', [DashboardController::class, 'page'])
    ->where('slug', '[a-z0-9\-]+')
    ->name('admin.page');
