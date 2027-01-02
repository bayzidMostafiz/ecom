@extends('layouts.admin')

@section('title', 'Top Products')
@section('header', 'Top Products')

@section('content')
<div class="flex-1 overflow-y-auto p-6">

    <!-- Header & Filters (Exact static/top-products.html Design) -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Top Products</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Monitor best sellers, profit contribution, and inventory pressure ({{ $rangeLabel }}).</p>
        </div>
        <form method="GET" action="{{ route('admin.top-products') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="text" name="search" value="{{ $search }}" placeholder="Search products" class="w-full sm:w-56 pl-9 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
            </div>
            <select name="range" onchange="this.form.submit()" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm font-medium">
                <option value="7d" {{ $range === '7d' ? 'selected' : '' }}>Last 7 Days</option>
                <option value="30d" {{ $range === '30d' ? 'selected' : '' }}>Last 30 Days</option>
                <option value="quarter" {{ $range === 'quarter' ? 'selected' : '' }}>This Quarter</option>
                <option value="year" {{ $range === 'year' ? 'selected' : '' }}>This Year</option>
                <option value="all" {{ $range === 'all' ? 'selected' : '' }}>All Time</option>
            </select>
            <a href="{{ route('admin.top-products.export', ['range' => $range, 'search' => $search]) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium whitespace-nowrap">
                <i class="fa-solid fa-download mr-2"></i> Export
            </a>
        </form>
    </div>

    <!-- Product Stat Cards (Live MySQL + Active Currency) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
            <div class="flex items-center justify-between">
                <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Units Sold</h3>
                <div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2 shrink-0"><i class="fa-solid fa-box"></i></div>
            </div>
            <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">{{ number_format($stats['units_sold']) }}</p>
            <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> {{ $stats['active_count'] }} <span class="text-gray-400 ml-1">selling products</span></p>
        </div>

        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
            <div class="flex items-center justify-between">
                <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Product Revenue</h3>
                <div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2 shrink-0"><i class="fa-solid fa-sack-dollar"></i></div>
            </div>
            <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">{{ $formatMoney($stats['revenue']) }}</p>
            <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-check mr-1"></i> Live <span class="text-gray-400 ml-1">from order items</span></p>
        </div>

        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
            <div class="flex items-center justify-between">
                <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Avg Unit Revenue</h3>
                <div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2 shrink-0"><i class="fa-solid fa-bullseye"></i></div>
            </div>
            <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">{{ $formatMoney($stats['avg_unit_revenue']) }}</p>
            <p class="text-sm text-gray-400 mt-2">Per sold unit</p>
        </div>

        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
            <div class="flex items-center justify-between">
                <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Low Stock Winners</h3>
                <div class="bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 rounded-lg p-2 shrink-0"><i class="fa-solid fa-triangle-exclamation"></i></div>
            </div>
            <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">{{ $stats['low_stock_winners'] }}</p>
            <p class="text-sm text-orange-500 mt-2 flex items-center"><i class="fa-solid fa-clock mr-1"></i> Restock <span class="text-gray-400 ml-1">recommended</span></p>
        </div>
    </div>

    <!-- Middle Grid: Category Performance & Best Seller Snapshot -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
        <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-bold text-gray-800 dark:text-white">Category Performance</h3>
                <span class="text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300 px-2 py-1 rounded">Revenue Share</span>
            </div>
            <div class="space-y-5">
                @forelse ($topCategories as $cat)
                    <div>
                        <div class="flex items-center justify-between text-sm mb-2">
                            <span class="font-medium text-gray-700 dark:text-gray-200">{{ $cat['name'] }} <span class="text-xs text-gray-400 ml-1">({{ $cat['units'] }} sold)</span></span>
                            <span class="text-gray-500 dark:text-gray-400 font-medium">{{ $formatMoney($cat['revenue']) }}</span>
                        </div>
                        <div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                            <div class="h-full {{ $cat['color'] }} rounded-full transition-all" style="width: {{ $cat['pct'] }}%;"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No category revenue data yet.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
            <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Best Seller Snapshot</h3>
            <div class="space-y-5">
                @php
                    $snapIcons = [
                        ['bg' => 'bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400', 'icon' => 'fa-trophy'],
                        ['bg' => 'bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400', 'icon' => 'fa-award'],
                        ['bg' => 'bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400', 'icon' => 'fa-medal'],
                    ];
                @endphp
                @forelse ($snapshot as $i => $item)
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-lg {{ $snapIcons[$i % 3]['bg'] }} flex items-center justify-center mr-3 shrink-0">
                            <i class="fa-solid {{ $snapIcons[$i % 3]['icon'] }}"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-gray-800 dark:text-white truncate">{{ $item->name }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ (int) $item->units_sold }} sold · {{ $formatMoney($item->revenue) }} · {{ (int) $item->stock_qty }} left</p>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">No products found.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Ranked Product Performance Table -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-4">
            <h3 class="text-lg font-bold text-gray-800 dark:text-white">Ranked Product Performance</h3>
            <a href="{{ route('admin.top-products.export', ['range' => $range, 'search' => $search]) }}" class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline text-left md:text-right"><i class="fa-solid fa-download mr-1"></i> Export Products</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                    <tr>
                        <th scope="col" class="px-6 py-3">Rank</th>
                        <th scope="col" class="px-6 py-3">Product</th>
                        <th scope="col" class="px-6 py-3">Category</th>
                        <th scope="col" class="px-6 py-3">Sold</th>
                        <th scope="col" class="px-6 py-3">Revenue</th>
                        <th scope="col" class="px-6 py-3">Stock</th>
                        <th scope="col" class="px-6 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $idx => $p)
                        @php
                            $stockClass = $p->stock_qty <= 15
                                ? 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300'
                                : ($p->stock_qty <= 35
                                    ? 'bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-300'
                                    : 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300');
                        @endphp
                        <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 last:border-b-0 hover:bg-gray-50 dark:hover:bg-gray-700/40 transition-colors">
                            <td class="px-6 py-4 font-bold text-gray-900 dark:text-white">#{{ $idx + 1 }}</td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-800 dark:text-gray-200">{{ $p->name }}</div>
                                <div class="text-xs text-gray-400">SKU: {{ $p->sku }}</div>
                            </td>
                            <td class="px-6 py-4">{{ $p->category_name ?: 'Uncategorized' }}</td>
                            <td class="px-6 py-4 font-medium text-gray-800 dark:text-gray-200">{{ number_format((int) $p->units_sold) }}</td>
                            <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">{{ $formatMoney($p->revenue) }}</td>
                            <td class="px-6 py-4">
                                <span class="{{ $stockClass }} text-xs font-medium px-2.5 py-1 rounded-full">{{ (int) $p->stock_qty }} left</span>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <a href="{{ route('admin.products') }}" title="View Products" class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></a>
                                <a href="{{ route('admin.products') }}" title="Manage Product" class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-pen-to-square"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-6 py-8 text-center text-gray-500">No matching products found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
