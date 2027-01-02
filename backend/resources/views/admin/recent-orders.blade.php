@extends('layouts.admin')

@section('title', 'Recent Orders')
@section('header', 'Recent Orders')

@section('content')
<div class="flex-1 overflow-y-auto p-6">

    <!-- Header & Filters (Exact static/recent-orders.html Design) -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Recent Orders</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Track new purchases, fulfillment status, and payment progress.</p>
        </div>
        <form method="GET" action="{{ route('admin.recent-orders') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="text" name="search" value="{{ $search }}" placeholder="Search orders" class="w-full sm:w-56 pl-9 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
            </div>
            <select name="status" onchange="this.form.submit()" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm font-medium">
                <option value="">All Status</option>
                @foreach (['pending', 'processing', 'shipped', 'completed', 'cancelled', 'returned'] as $st)
                    <option value="{{ $st }}" {{ $statusFilter === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
            <a href="{{ route('admin.orders') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium whitespace-nowrap">
                <i class="fa-solid fa-plus mr-2"></i> Add Order
            </a>
        </form>
    </div>

    <!-- Order Stat Cards (Live MySQL + Active Currency) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
            <div class="flex items-center justify-between">
                <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">New Orders</h3>
                <div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2 shrink-0"><i class="fa-solid fa-cart-shopping"></i></div>
            </div>
            <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">{{ $stats['new_orders'] }}</p>
            <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> {{ $stats['total_orders'] }} <span class="text-gray-400 ml-1">total orders</span></p>
        </div>

        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
            <div class="flex items-center justify-between">
                <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Processing</h3>
                <div class="bg-yellow-100 dark:bg-yellow-900/40 text-yellow-600 dark:text-yellow-400 rounded-lg p-2 shrink-0"><i class="fa-solid fa-boxes-packing"></i></div>
            </div>
            <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">{{ $stats['processing'] }}</p>
            <p class="text-sm text-yellow-500 mt-2 flex items-center"><i class="fa-solid fa-clock mr-1"></i> {{ $stats['new_orders'] }} pending <span class="text-gray-400 ml-1">need packing</span></p>
        </div>

        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
            <div class="flex items-center justify-between">
                <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Ready to Ship</h3>
                <div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2 shrink-0"><i class="fa-solid fa-truck-fast"></i></div>
            </div>
            <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">{{ $stats['ready_to_ship'] }}</p>
            <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-circle-check mr-1"></i> {{ $stats['assigned_couriers'] }} assigned <span class="text-gray-400 ml-1">to courier</span></p>
        </div>

        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
            <div class="flex items-center justify-between">
                <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Order Value</h3>
                <div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2 shrink-0"><i class="fa-solid fa-wallet"></i></div>
            </div>
            <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">{{ $formatMoney($stats['order_value']) }}</p>
            <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> Live <span class="text-gray-400 ml-1">valid orders</span></p>
        </div>
    </div>

    <!-- Middle Grid: Fulfillment Queue & Priority Notes -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
        <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-bold text-gray-800 dark:text-white">Fulfillment Queue</h3>
                <span class="text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300 px-2 py-1 rounded">Live</span>
            </div>
            <div class="space-y-5">
                @foreach ($queue as $q)
                    <div>
                        <div class="flex items-center justify-between text-sm mb-2">
                            <span class="font-medium text-gray-700 dark:text-gray-200">{{ $q['label'] }}</span>
                            <span class="text-gray-500 dark:text-gray-400">{{ $q['count'] }} orders ({{ $q['pct'] }}%)</span>
                        </div>
                        <div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                            <div class="h-full {{ $q['color'] }} rounded-full transition-all" style="width: {{ max($q['count'] > 0 ? 4 : 0, $q['pct']) }}%;"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
            <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Priority Notes</h3>
            <div class="space-y-4">
                <a href="{{ route('admin.recent-orders', ['status' => 'pending']) }}" class="flex items-start hover:opacity-85 transition-opacity">
                    <div class="w-9 h-9 rounded-lg bg-red-100 dark:bg-red-900/40 text-red-600 dark:text-red-400 flex items-center justify-center mr-3 shrink-0"><i class="fa-solid fa-triangle-exclamation"></i></div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800 dark:text-white">{{ $stats['unpaid_reviews'] }} payment reviews</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Verify unpaid or pending orders before dispatch.</p>
                    </div>
                </a>
                <a href="{{ url('/vendor-products') }}" class="flex items-start hover:opacity-85 transition-opacity">
                    <div class="w-9 h-9 rounded-lg bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 flex items-center justify-center mr-3 shrink-0"><i class="fa-solid fa-store"></i></div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800 dark:text-white">{{ $stats['pending_approvals'] }} product approvals</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Vendor submissions waiting for admin review.</p>
                    </div>
                </a>
                <a href="{{ route('admin.products') }}" class="flex items-start hover:opacity-85 transition-opacity">
                    <div class="w-9 h-9 rounded-lg bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 flex items-center justify-center mr-3 shrink-0"><i class="fa-solid fa-box"></i></div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800 dark:text-white">Low stock warning</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            @if ($stats['low_stock_product'])
                                {{ $stats['low_stock_product']->name }} has {{ $stats['low_stock_product']->stock_qty }} units left.
                            @else
                                All products are well stocked.
                            @endif
                        </p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Latest Customer Orders Table (Live MySQL) -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-4">
            <h3 class="text-lg font-bold text-gray-800 dark:text-white">Latest Customer Orders</h3>
            <a href="{{ route('admin.orders.export') }}" class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline text-left md:text-right"><i class="fa-solid fa-download mr-1"></i> Export Orders</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                    <tr>
                        <th scope="col" class="px-6 py-3">Order ID</th>
                        <th scope="col" class="px-6 py-3">Customer</th>
                        <th scope="col" class="px-6 py-3">Items</th>
                        <th scope="col" class="px-6 py-3">Amount</th>
                        <th scope="col" class="px-6 py-3">Payment</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                        <th scope="col" class="px-6 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $statusBadge = [
                            'completed' => 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300',
                            'pending' => 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300',
                            'processing' => 'bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300',
                            'shipped' => 'bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-300',
                            'cancelled' => 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300',
                            'returned' => 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300',
                        ];
                    @endphp
                    @forelse ($orders as $order)
                        <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 last:border-b-0 hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors">
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $order->order_number }}</td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-800 dark:text-gray-200">{{ $order->customer_name }}</div>
                                <div class="text-xs text-gray-400">{{ $order->customer_email }}</div>
                            </td>
                            <td class="px-6 py-4">{{ $order->items_count }} {{ $order->items_count === 1 ? 'product' : 'products' }}</td>
                            <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">{{ $formatMoney($order->grand_total) }}</td>
                            <td class="px-6 py-4">
                                <span class="text-xs font-medium px-2.5 py-1 rounded-full {{ $order->payment_status === 'paid' ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300' : ($order->payment_status === 'refunded' ? 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300' : 'bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300') }}">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="{{ $statusBadge[$order->status] ?? 'bg-gray-100' }} text-xs font-medium px-2.5 py-1 rounded-full">{{ ucfirst($order->status) }}</span>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <a href="{{ route('admin.orders') }}" title="Manage Order" class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></a>
                                <a href="{{ route('admin.invoices') }}" title="View Invoice" class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-print"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-6 py-8 text-center text-gray-500">No matching orders found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $orders->links() }}</div>
    </div>
</div>
@endsection
