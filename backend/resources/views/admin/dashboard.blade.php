@extends('layouts.admin')

@section('title', 'Dashboard Overview')
@section('header', 'Dashboard Overview')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
    <!-- Stat Cards (Clean Live MySQL Counts + Dynamic Currency) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 flex items-center justify-between transition-colors duration-300">
            <div>
                <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Sales</h3>
                <p class="text-2xl font-bold text-gray-800 dark:text-white mt-2">{{ $formatMoney($stats['total_sales']) }}</p>
            </div>
            <div class="bg-blue-100 rounded-full w-12 h-12 flex items-center justify-center">
                <i class="fa-solid fa-dollar-sign text-blue-500 text-xl"></i>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 flex items-center justify-between transition-colors duration-300">
            <div>
                <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Orders</h3>
                <p class="text-2xl font-bold text-gray-800 dark:text-white mt-2">{{ number_format($stats['total_orders']) }}</p>
            </div>
            <div class="bg-orange-100 rounded-full w-12 h-12 flex items-center justify-center">
                <i class="fa-solid fa-bag-shopping text-orange-500 text-xl"></i>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 flex items-center justify-between transition-colors duration-300">
            <div>
                <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Products</h3>
                <p class="text-2xl font-bold text-gray-800 dark:text-white mt-2">{{ number_format($stats['total_products']) }}</p>
            </div>
            <div class="bg-green-100 rounded-full w-12 h-12 flex items-center justify-center">
                <i class="fa-solid fa-box-open text-green-500 text-xl"></i>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 flex items-center justify-between transition-colors duration-300">
            <div>
                <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Active Customers</h3>
                <p class="text-2xl font-bold text-gray-800 dark:text-white mt-2">{{ number_format($stats['total_customers']) }}</p>
            </div>
            <div class="bg-purple-100 rounded-full w-12 h-12 flex items-center justify-center">
                <i class="fa-solid fa-users text-purple-500 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Recent Orders Table (Live MySQL) -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Recent Orders</h3>
            <a href="{{ route('admin.orders') }}" class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline">View All</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th scope="col" class="px-6 py-3">Order ID</th>
                        <th scope="col" class="px-6 py-3">Customer</th>
                        <th scope="col" class="px-6 py-3">Amount</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                        <th scope="col" class="px-6 py-3">Details</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $badgeMap = [
                            'completed' => 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300',
                            'pending' => 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300',
                            'processing' => 'bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300',
                            'shipped' => 'bg-indigo-100 dark:bg-indigo-900 text-indigo-800 dark:text-indigo-300',
                            'cancelled' => 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300',
                            'returned' => 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300',
                        ];
                    @endphp
                    @forelse ($recentOrders as $order)
                        <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 last:border-b-0">
                            <th scope="row" class="px-6 py-4 font-medium text-gray-900 dark:text-white whitespace-nowrap">{{ $order->order_number }}</th>
                            <td class="px-6 py-4">{{ $order->customer_name }}</td>
                            <td class="px-6 py-4 font-semibold">{{ $formatMoney($order->grand_total) }}</td>
                            <td class="px-6 py-4"><span class="{{ $badgeMap[$order->status] ?? 'bg-gray-100' }} text-xs font-medium px-2.5 py-0.5 rounded-full">{{ ucfirst($order->status) }}</span></td>
                            <td class="px-6 py-4"><a href="{{ route('admin.orders') }}" class="font-medium text-blue-600 dark:text-blue-400 hover:underline">View</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-6 text-center text-gray-500">No orders yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bottom Grid: Top 10 Products (by Orders) & Top 10 Customers (by Spend) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Top 10 Products</h3>
                <a href="{{ route('admin.products') }}" class="text-xs font-medium text-blue-600 dark:text-blue-400 hover:underline">All Products</a>
            </div>
            <ul class="space-y-4">
                @php $iconColors = ['bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400', 'bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400', 'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400', 'bg-amber-100 dark:bg-amber-900/40 text-amber-600 dark:text-amber-400', 'bg-rose-100 dark:bg-rose-900/40 text-rose-600 dark:text-rose-400']; @endphp
                @foreach ($topProducts as $idx => $tp)
                    <li class="flex items-center space-x-3">
                        <span class="w-5 text-xs font-bold text-gray-400 text-center shrink-0">#{{ $idx + 1 }}</span>
                        <div class="w-10 h-10 rounded-lg {{ $iconColors[$idx % 5] }} flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-box text-sm"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-gray-800 dark:text-gray-200 truncate">{{ $tp->name }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ (int) $tp->total_ordered_qty }} sold • {{ (int) $tp->order_count }} orders</p>
                        </div>
                        <p class="font-semibold text-sm text-gray-700 dark:text-gray-300 shrink-0">{{ $formatMoney($tp->price) }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Top 10 Customers</h3>
                <a href="{{ route('admin.customers') }}" class="text-xs font-medium text-blue-600 dark:text-blue-400 hover:underline">All Customers</a>
            </div>
            <ul class="space-y-4">
                @php $avatarColors = ['bg-blue-600', 'bg-pink-600', 'bg-emerald-600', 'bg-purple-600', 'bg-amber-600']; @endphp
                @foreach ($topCustomers as $idx => $cust)
                    @php
                        $parts = preg_split('/\s+/', trim($cust->name));
                        $initials = strtoupper(substr($parts[0] ?? 'U', 0, 1) . substr($parts[1] ?? '', 0, 1));
                    @endphp
                    <li class="flex items-center space-x-3">
                        <span class="w-5 text-xs font-bold text-gray-400 text-center shrink-0">#{{ $idx + 1 }}</span>
                        <div class="w-10 h-10 rounded-full {{ $avatarColors[$idx % 5] }} text-white text-xs font-bold flex items-center justify-center shrink-0">{{ $initials }}</div>
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-gray-800 dark:text-gray-200 truncate">{{ $cust->name }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ (int) $cust->orders_count }} orders • {{ $cust->email }}</p>
                        </div>
                        <p class="font-semibold text-sm text-green-600 dark:text-green-400 shrink-0">{{ $formatMoney($cust->total_spent) }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
@endsection
