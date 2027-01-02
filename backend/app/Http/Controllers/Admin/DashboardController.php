<?php

namespace App\Http\Controllers\Admin;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_sales' => (float) Order::where('payment_status', 'paid')->sum('grand_total'),
            'total_orders' => Order::count(),
            'total_products' => Product::count(),
            'published_products' => Product::published()->count(),
            'pending_products' => Product::pendingApproval()->count(),
            'total_vendors' => Vendor::count(),
            'active_vendors' => Vendor::where('status', 'active')->count(),
            'total_customers' => User::where('type', 'customer')->where('status', 'active')->count(),
            'total_categories' => Category::count(),
            'total_brands' => Brand::count(),
        ];

        $recentOrders = Order::latest('placed_at')->limit(5)->get();

        // Top 10 Products ranked strictly by highest total ordered qty (order_items)
        $topProducts = Product::query()
            ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->select(
                'products.id',
                'products.name',
                'products.price',
                'products.stock_qty',
                'categories.name as category_name',
                DB::raw('COALESCE(SUM(order_items.qty), 0) as total_ordered_qty'),
                DB::raw('COUNT(DISTINCT order_items.order_id) as order_count')
            )
            ->whereNull('products.deleted_at')
            ->groupBy('products.id', 'products.name', 'products.price', 'products.stock_qty', 'categories.name')
            ->orderByDesc('total_ordered_qty')
            ->orderByDesc('order_count')
            ->orderByDesc('products.id')
            ->limit(10)
            ->get();

        // Top 10 Customers ranked strictly by highest total spend (non-cancelled/non-returned orders)
        $topCustomers = User::query()
            ->where('users.type', 'customer')
            ->whereNull('users.deleted_at')
            ->leftJoin('orders', function ($join) {
                $join->on('users.id', '=', 'orders.user_id')
                    ->whereNull('orders.deleted_at')
                    ->whereNotIn('orders.status', ['cancelled', 'returned']);
            })
            ->leftJoin('customer_groups', 'users.customer_group_id', '=', 'customer_groups.id')
            ->select(
                'users.id',
                'users.name',
                'users.email',
                'customer_groups.name as group_name',
                DB::raw('COALESCE(SUM(orders.grand_total), 0) as total_spent'),
                DB::raw('COUNT(orders.id) as orders_count')
            )
            ->groupBy('users.id', 'users.name', 'users.email', 'customer_groups.name')
            ->orderByDesc('total_spent')
            ->orderByDesc('orders_count')
            ->orderByDesc('users.id')
            ->limit(10)
            ->get();

        return view('admin.dashboard', [
            'currentSlug' => 'index',
            'stats' => $stats,
            'recentOrders' => $recentOrders,
            'topProducts' => $topProducts,
            'topCustomers' => $topCustomers,
        ]);
    }

    public function products(Request $request): View
    {
        $query = Product::with(['vendor:id,store_name', 'category:id,name', 'brand:id,name'])->latest();
        $approvalFilter = $request->string('approval')->value();
        if ($approvalFilter) {
            $query->where('approval_status', $approvalFilter);
        }

        return view('admin.products', [
            'currentSlug' => $approvalFilter === 'pending' ? 'vendor-products' : 'products',
            'products' => $query->paginate(20),
            'approvalFilter' => $approvalFilter,
        ]);
    }

    public function createProduct(): View
    {
        return view('admin.add-product', [
            'currentSlug' => 'add-product',
            'categories' => Category::orderBy('name')->get(),
            'brands' => Brand::orderBy('name')->get(),
            'vendors' => Vendor::orderBy('store_name')->get(),
        ]);
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:100', 'unique:products,sku'],
            'category_id' => ['required', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'vendor_id' => ['nullable', 'exists:vendors,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'compare_price' => ['nullable', 'numeric', 'min:0'],
            'stock_qty' => ['required', 'integer', 'min:0'],
            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'status' => ['in:draft,published'],
        ]);

        $data['slug'] = Str::slug($data['name']) . '-' . Str::lower(Str::random(4));
        $data['approval_status'] = 'approved';
        $data['status'] = $data['status'] ?? 'published';

        Product::create($data);

        return redirect()->route('admin.products')->with('success', "Product \"{$data['name']}\" created successfully.");
    }

    public function approveProduct(Request $request, Product $product): RedirectResponse
    {
        $status = $request->validate([
            'approval_status' => ['required', 'in:approved,rejected,pending'],
        ])['approval_status'];

        $product->update([
            'approval_status' => $status,
            'status' => $status === 'approved' ? 'published' : 'draft',
        ]);

        return back()->with('success', "Product \"{$product->name}\" marked as {$status}.");
    }

    public function vendors(Request $request): View
    {
        $query = Vendor::with('user:id,name,email')->withCount('products')->latest();
        $statusFilter = $request->string('status')->value();
        if ($statusFilter) {
            $query->where('status', $statusFilter);
        }

        return view('admin.vendors', [
            'currentSlug' => $statusFilter === 'pending' ? 'vendor-requests' : 'vendors',
            'vendors' => $query->paginate(20),
            'statusFilter' => $statusFilter,
        ]);
    }

    public function updateVendorStatus(Request $request, Vendor $vendor): RedirectResponse
    {
        $status = $request->validate([
            'status' => ['required', 'in:active,suspended,pending,rejected'],
        ])['status'];

        $vendor->update([
            'status' => $status,
            'verified_at' => $status === 'active' ? ($vendor->verified_at ?? now()) : $vendor->verified_at,
        ]);

        return back()->with('success', "Vendor \"{$vendor->store_name}\" updated to {$status}.");
    }

    public function customers(): View
    {
        return view('admin.customers', [
            'currentSlug' => 'customers',
            'customers' => User::where('type', 'customer')->with('customerGroup:id,name,discount_percent')->latest()->paginate(20),
        ]);
    }

    public function categories(): View
    {
        return view('admin.categories', [
            'currentSlug' => 'categories',
            'categories' => Category::with('parent:id,name')->withCount('products')->orderBy('sort_order')->get(),
        ]);
    }

    public function recentOrders(Request $request): View
    {
        $allOrders = Order::withCount('items')->latest('placed_at')->get();
        $totalOrders = max(1, $allOrders->count());

        $newCount = $allOrders->where('status', 'pending')->count();
        $processingCount = $allOrders->where('status', 'processing')->count();
        $shippedCount = $allOrders->whereIn('status', ['shipped', 'completed'])->count();
        $delayedCount = $allOrders->whereIn('status', ['cancelled', 'returned'])->count();
        $confirmedCount = $allOrders->where('payment_status', 'paid')->count();
        $orderValue = (float) $allOrders->whereNotIn('status', ['cancelled', 'returned'])->sum('grand_total');
        $unpaidCount = $allOrders->where('payment_status', 'unpaid')->count();
        $assignedCouriers = DB::table('shipments')->count();
        $pendingApprovals = Product::pendingApproval()->count();
        $lowStockProduct = Product::orderBy('stock_qty')->first();

        $query = Order::withCount('items')->latest('placed_at');
        if ($status = $request->string('status')->value()) {
            $query->where('status', $status);
        }
        if ($search = $request->string('search')->trim()->value()) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }

        return view('admin.recent-orders', [
            'currentSlug' => 'recent-orders',
            'orders' => $query->paginate(20)->withQueryString(),
            'statusFilter' => $status ?? '',
            'search' => $search ?? '',
            'stats' => [
                'new_orders' => $newCount,
                'total_orders' => $allOrders->count(),
                'processing' => $processingCount,
                'ready_to_ship' => $shippedCount,
                'assigned_couriers' => $assignedCouriers,
                'order_value' => $orderValue,
                'unpaid_reviews' => $unpaidCount,
                'pending_approvals' => $pendingApprovals,
                'low_stock_product' => $lowStockProduct,
            ],
            'queue' => [
                ['label' => 'Confirmed (Paid)', 'count' => $confirmedCount, 'pct' => (int) round(($confirmedCount / $totalOrders) * 100), 'color' => 'bg-blue-500'],
                ['label' => 'Processing', 'count' => $processingCount, 'pct' => (int) round(($processingCount / $totalOrders) * 100), 'color' => 'bg-purple-500'],
                ['label' => 'Shipped / Completed', 'count' => $shippedCount, 'pct' => (int) round(($shippedCount / $totalOrders) * 100), 'color' => 'bg-green-500'],
                ['label' => 'Cancelled / Returned', 'count' => $delayedCount, 'pct' => (int) round(($delayedCount / $totalOrders) * 100), 'color' => 'bg-red-500'],
            ],
        ]);
    }

    public function exportOrders()
    {
        $orders = Order::withCount('items')->latest('placed_at')->get();
        $defaultCode = Setting::getValue('general', 'default_currency', 'USD');
        $cur = DB::table('currencies')->where('code', $defaultCode)->first();
        $rate = (float) ($cur->exchange_rate ?? 1.0);
        $code = $cur->code ?? 'USD';

        return response()->streamDownload(function () use ($orders, $rate, $code) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Order ID', 'Customer', 'Email', 'Items', "Amount ({$code})", 'Payment', 'Status', 'Placed At']);
            foreach ($orders as $o) {
                fputcsv($out, [
                    $o->order_number,
                    $o->customer_name,
                    $o->customer_email,
                    $o->items_count,
                    number_format((float) $o->grand_total * $rate, 2, '.', ''),
                    ucfirst($o->payment_status),
                    ucfirst($o->status),
                    $o->placed_at?->format('Y-m-d H:i') ?? '',
                ]);
            }
            fclose($out);
        }, 'ebazaar-recent-orders.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function orders(?string $status = null, string $slug = 'orders'): View
    {
        $query = Order::latest('placed_at');
        if ($status) {
            $query->where('status', $status);
        }

        return view('admin.orders', [
            'currentSlug' => $slug,
            'orders' => $query->paginate(20),
            'statusFilter' => $status,
            'pageTitle' => $status ? ucfirst($status) . ' Orders' : ($slug === 'recent-orders' ? 'Recent Orders' : 'All Orders'),
        ]);
    }

    public function updateOrderStatus(Request $request, Order $order): RedirectResponse
    {
        $status = $request->validate([
            'status' => ['required', 'in:pending,processing,shipped,completed,cancelled,returned'],
        ])['status'];

        $order->update(['status' => $status]);

        return back()->with('success', "Order {$order->order_number} updated to {$status}.");
    }

    public function invoices(): View
    {
        return view('admin.invoices', [
            'currentSlug' => 'invoices',
            'invoices' => Invoice::with('order:id,order_number,customer_name')->latest()->paginate(20),
        ]);
    }

    public function coupons(): View
    {
        return view('admin.coupons', [
            'currentSlug' => 'coupons',
            'coupons' => Coupon::latest()->get(),
        ]);
    }

    public function storeCoupon(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:coupons,code'],
            'type' => ['required', 'in:fixed,percent'],
            'value' => ['required', 'numeric', 'min:0.01'],
            'min_spend' => ['nullable', 'numeric', 'min:0'],
        ]);
        $data['code'] = strtoupper($data['code']);
        $data['min_spend'] = $data['min_spend'] ?? 0;
        Coupon::create($data);

        return back()->with('success', "Coupon {$data['code']} created.");
    }

    public function destroyCoupon(Coupon $coupon): RedirectResponse
    {
        $coupon->delete();

        return back()->with('success', "Coupon deleted.");
    }

    public function settings(): View
    {
        $currencies = DB::table('currencies')->where('is_active', true)->orderByDesc('is_default')->orderBy('code')->get();

        return view('admin.settings', [
            'currentSlug' => 'settings',
            'currencies' => $currencies,
            'settings' => [
                'store_name' => Setting::getValue('general', 'store_name', 'eBazaar Online Store'),
                'contact_email' => Setting::getValue('general', 'contact_email', 'support@ebazaar.com'),
                'contact_phone' => Setting::getValue('general', 'contact_phone', '+880 1712-345678'),
                'default_currency' => Setting::getValue('general', 'default_currency', 'USD'),
                'timezone' => Setting::getValue('general', 'timezone', 'Asia/Dhaka'),
            ],
        ]);
    }

    public function saveSettings(Request $request)
    {
        $request->validate([
            'store_name' => ['required', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'default_currency' => ['required', 'string', 'exists:currencies,code'],
            'timezone' => ['nullable', 'string', 'max:100'],
        ]);

        foreach (['store_name', 'contact_email', 'contact_phone', 'default_currency', 'timezone'] as $key) {
            if ($request->has($key)) {
                Setting::setValue('general', $key, $request->input($key));
            }
        }

        $code = $request->input('default_currency');
        DB::table('currencies')->update(['is_default' => false]);
        DB::table('currencies')->where('code', $code)->update(['is_default' => true, 'is_active' => true]);
        $currency = DB::table('currencies')->where('code', $code)->first();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Settings saved! Active currency is now {$currency->symbol} {$currency->code}.",
                'currency' => [
                    'code' => $currency->code,
                    'symbol' => $currency->symbol,
                    'name' => $currency->name,
                    'exchange_rate' => (float) $currency->exchange_rate,
                ],
            ]);
        }

        return back()->with('success', 'General settings & active currency saved to MySQL.');
    }

    public function currencySettings(): View
    {
        $currencies = DB::table('currencies')->orderByDesc('is_default')->orderByDesc('is_active')->orderBy('code')->get();
        $defaultCode = Setting::getValue('general', 'default_currency', 'USD');

        return view('admin.currency-settings', [
            'currentSlug' => 'currency-settings',
            'currencies' => $currencies,
            'defaultCode' => $defaultCode,
        ]);
    }

    public function setDefaultCurrency(Request $request)
    {
        $code = $request->validate([
            'code' => ['required', 'string', 'exists:currencies,code'],
        ])['code'];

        DB::table('currencies')->update(['is_default' => false]);
        DB::table('currencies')->where('code', $code)->update(['is_default' => true, 'is_active' => true]);
        Setting::setValue('general', 'default_currency', $code);
        $currency = DB::table('currencies')->where('code', $code)->first();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Default store currency changed to {$currency->symbol} {$currency->code}.",
                'currency' => [
                    'code' => $currency->code,
                    'symbol' => $currency->symbol,
                    'name' => $currency->name,
                    'exchange_rate' => (float) $currency->exchange_rate,
                ],
            ]);
        }

        return back()->with('success', "Default store currency changed to {$code}.");
    }

    public function toggleCurrency(int $id): RedirectResponse
    {
        $row = DB::table('currencies')->where('id', $id)->first();
        abort_unless($row, 404);
        if ($row->is_default) {
            return back()->with('error', 'Cannot disable the default currency.');
        }

        DB::table('currencies')->where('id', $id)->update(['is_active' => ! $row->is_active]);

        return back()->with('success', "Currency {$row->code} status updated.");
    }

    public function page(string $slug): View
    {
        $slugFile = storage_path('app/page_slugs.json');
        $allowed = file_exists($slugFile) ? (json_decode(file_get_contents($slugFile), true) ?: []) : [];
        abort_unless(in_array($slug, $allowed, true) && view()->exists("pages.$slug"), 404);

        return view("pages.$slug", ['currentSlug' => $slug]);
    }
}
