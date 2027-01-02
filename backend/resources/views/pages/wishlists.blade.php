@extends('layouts.admin')

@section('title', 'Wishlists')
@section('header', 'Wishlists')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <!-- Header & Actions -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Customer Wishlists</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Discover high-intent saved items and convert wishlists into orders.</p>
                    </div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-bell mr-2"></i> Send Price Drop Alert</button>
                </div>

                <!-- Stat Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Saved Items</h3><div class="bg-red-100 dark:bg-red-900/40 text-red-600 dark:text-red-400 rounded-lg p-2"><i class="fa-solid fa-heart"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">1,842</p><p class="text-sm text-green-500 mt-2"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +16% this month</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Active Customers</h3><div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-users"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">694</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Avg 2.6 items each</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Most Saved</h3><div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-fire"></i></div></div><p class="text-xl font-bold text-gray-800 dark:text-white mt-4 truncate">Smart Watch</p><p class="text-sm text-purple-500 mt-2">128 saves</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Conversion Rate</h3><div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-bag-shopping"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">24.8%</p><p class="text-sm text-green-500 mt-2">+3.1% after alerts</p></div>
                </div>

                <!-- Wishlist Demand & Quick Campaign -->
                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
                    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Most Wishlisted Products</h3>
                        <div class="space-y-4">
                            <div><div class="flex justify-between text-sm mb-1.5"><span class="font-medium text-gray-700 dark:text-gray-200">Smart Fitness Watch</span><span class="text-gray-500 dark:text-gray-400">128 saves</span></div><div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden"><div class="h-full bg-blue-500 rounded-full" style="width: 84%;"></div></div></div>
                            <div><div class="flex justify-between text-sm mb-1.5"><span class="font-medium text-gray-700 dark:text-gray-200">Wireless Headphones Pro</span><span class="text-gray-500 dark:text-gray-400">96 saves</span></div><div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden"><div class="h-full bg-purple-500 rounded-full" style="width: 68%;"></div></div></div>
                            <div><div class="flex justify-between text-sm mb-1.5"><span class="font-medium text-gray-700 dark:text-gray-200">Hydrating Face Serum</span><span class="text-gray-500 dark:text-gray-400">74 saves</span></div><div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden"><div class="h-full bg-red-500 rounded-full" style="width: 54%;"></div></div></div>
                            <div><div class="flex justify-between text-sm mb-1.5"><span class="font-medium text-gray-700 dark:text-gray-200">Ceramic Coffee Set</span><span class="text-gray-500 dark:text-gray-400">52 saves</span></div><div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden"><div class="h-full bg-green-500 rounded-full" style="width: 40%;"></div></div></div>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Wishlist Alert</h3>
                        <div class="space-y-4">
                            <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"><option selected>Smart Fitness Watch (128)</option><option>Wireless Headphones Pro (96)</option><option>Hydrating Face Serum (74)</option></select>
                            <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"><option selected>Back in Stock Notification</option><option>5% Off Limited Coupon</option><option>Low Stock Reminder</option></select>
                            <button type="button" class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium"><i class="fa-solid fa-paper-plane mr-2"></i> Send to Saved Users</button>
                        </div>
                    </div>
                </div>

                <!-- Wishlist Table -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Recent Wishlist Entries</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                <tr><th class="px-6 py-3">Customer</th><th class="px-6 py-3">Product</th><th class="px-6 py-3">Price</th><th class="px-6 py-3">Stock</th><th class="px-6 py-3">Saved Date</th><th class="px-6 py-3 text-right">Action</th></tr>
                            </thead>
                            <tbody>
                                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700"><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Karim Ahmed</td><td class="px-6 py-4">Smart Fitness Watch</td><td class="px-6 py-4 font-semibold text-gray-800 dark:text-gray-200">$120.00</td><td class="px-6 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-1 rounded-full">Low Stock</span></td><td class="px-6 py-4">Today</td><td class="px-6 py-4 text-right whitespace-nowrap"><button type="button" class="text-gray-500 hover:text-blue-600 mr-3"><i class="fa-solid fa-envelope"></i></button><button type="button" class="text-gray-500 hover:text-red-500"><i class="fa-solid fa-trash"></i></button></td></tr>
                                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700"><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Farah Khan</td><td class="px-6 py-4">Hydrating Face Serum</td><td class="px-6 py-4 font-semibold text-gray-800 dark:text-gray-200">$24.00</td><td class="px-6 py-4"><span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300 text-xs font-medium px-2.5 py-1 rounded-full">Out of Stock</span></td><td class="px-6 py-4">Yesterday</td><td class="px-6 py-4 text-right whitespace-nowrap"><button type="button" class="text-gray-500 hover:text-blue-600 mr-3"><i class="fa-solid fa-envelope"></i></button><button type="button" class="text-gray-500 hover:text-red-500"><i class="fa-solid fa-trash"></i></button></td></tr>
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700"><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Nabil Rahman</td><td class="px-6 py-4">Wireless Headphones Pro</td><td class="px-6 py-4 font-semibold text-gray-800 dark:text-gray-200">$129.00</td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">In Stock</span></td><td class="px-6 py-4">Dec 27, 2026</td><td class="px-6 py-4 text-right whitespace-nowrap"><button type="button" class="text-gray-500 hover:text-blue-600 mr-3"><i class="fa-solid fa-envelope"></i></button><button type="button" class="text-gray-500 hover:text-red-500"><i class="fa-solid fa-trash"></i></button></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
