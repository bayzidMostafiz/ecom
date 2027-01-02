<?php

namespace App\Providers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer(['layouts.admin', 'admin.*'], function ($view) {
            if (! Schema::hasTable('settings') || ! Schema::hasTable('currencies')) {
                return;
            }

            // Active store currency (settings -> currencies table)
            $defaultCode = Setting::getValue('general', 'default_currency', 'USD');
            $currencyRow = DB::table('currencies')->where('code', $defaultCode)->first()
                ?? DB::table('currencies')->where('is_default', true)->first()
                ?? (object) ['code' => 'USD', 'symbol' => '$', 'name' => 'US Dollar', 'exchange_rate' => 1.0];

            $rate = (float) ($currencyRow->exchange_rate ?: 1.0);
            $symbol = (string) ($currencyRow->symbol ?: '$');
            $storeCurrency = [
                'code' => $currencyRow->code,
                'name' => $currencyRow->name,
                'symbol' => $symbol,
                'exchange_rate' => $rate,
            ];

            $formatMoney = static function (mixed $amount) use ($symbol, $rate): string {
                return $symbol . number_format((float) $amount * $rate, 2);
            };

            // Real admin user for header dropdown
            $headerAdmin = auth()->user()
                ?? User::where('type', 'admin')->first()
                ?? (object) ['name' => 'Admin User', 'email' => 'admin@ebazaar.com'];

            // Real live MySQL notifications for bell dropdown
            $headerNotifications = [];

            $latestOrder = Order::latest('placed_at')->first();
            if ($latestOrder) {
                $headerNotifications[] = [
                    'title' => "Latest order {$latestOrder->order_number}",
                    'meta' => ($latestOrder->placed_at?->diffForHumans() ?? 'Recently') . ' • ' . $formatMoney($latestOrder->grand_total),
                    'url' => '/orders',
                    'icon' => 'fa-bag-shopping',
                    'color' => 'text-blue-500',
                ];
            }

            $pendingProducts = Product::pendingApproval()->count();
            if ($pendingProducts > 0) {
                $headerNotifications[] = [
                    'title' => "{$pendingProducts} vendor product(s) awaiting approval",
                    'meta' => 'Review & approve in Products queue',
                    'url' => '/vendor-products',
                    'icon' => 'fa-box-open',
                    'color' => 'text-amber-500',
                ];
            }

            $pendingVendors = Vendor::where('status', 'pending')->count();
            if ($pendingVendors > 0) {
                $headerNotifications[] = [
                    'title' => "{$pendingVendors} vendor application(s) pending",
                    'meta' => 'Verify & activate seller stores',
                    'url' => '/vendor-requests',
                    'icon' => 'fa-store',
                    'color' => 'text-purple-500',
                ];
            }

            $lowStock = Product::whereColumn('stock_qty', '<=', 'low_stock_threshold')->count();
            if ($lowStock > 0) {
                $headerNotifications[] = [
                    'title' => "{$lowStock} low stock product alert(s)",
                    'meta' => 'Stock at or below threshold',
                    'url' => '/products',
                    'icon' => 'fa-triangle-exclamation',
                    'color' => 'text-red-500',
                ];
            }

            $view->with(compact('storeCurrency', 'formatMoney', 'headerAdmin', 'headerNotifications'));
        });
    }
}
