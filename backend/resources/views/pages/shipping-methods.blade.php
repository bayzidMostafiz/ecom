@extends('layouts.admin')

@section('title', 'Shipping Methods')
@section('header', 'Shipping Methods')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Shipping Methods</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Configure delivery options available to customers during checkout.</p>
                    </div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-plus mr-2"></i> Add Method</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Methods</h3><div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-truck"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">4</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">All configured</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Active Live</h3><div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-circle-check"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">4</p><p class="text-sm text-green-500 mt-2">Shown at checkout</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Free Ship Min</h3><div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-gift"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$50</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Inside Dhaka</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Avg. Transit</h3><div class="bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 rounded-lg p-2"><i class="fa-solid fa-clock"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">1.4d</p><p class="text-sm text-green-500 mt-2">On-time 96.2%</p></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <div class="flex items-start justify-between"><div class="flex items-center gap-3"><span class="w-11 h-11 rounded-lg bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 flex items-center justify-center"><i class="fa-solid fa-truck text-lg"></i></span><div><h3 class="font-bold text-gray-800 dark:text-white">Standard Delivery</h3><p class="text-xs text-gray-500 dark:text-gray-400">24–48 hrs Dhaka • 2–4 days outside</p></div></div><label class="relative inline-flex items-center cursor-pointer"><input type="checkbox" class="sr-only peer" checked><div class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div></label></div>
                        <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700 flex items-center justify-between text-xs"><span class="font-semibold text-gray-700 dark:text-gray-200">Base Fee: $3.50 – $6.50</span><a href="/shipping-charges" class="text-blue-600 dark:text-blue-400 hover:underline">Edit Rates</a></div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <div class="flex items-start justify-between"><div class="flex items-center gap-3"><span class="w-11 h-11 rounded-lg bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 flex items-center justify-center"><i class="fa-solid fa-bolt text-lg"></i></span><div><h3 class="font-bold text-gray-800 dark:text-white">Express Same-Day</h3><p class="text-xs text-gray-500 dark:text-gray-400">Same-day inside Dhaka (order before 12 PM)</p></div></div><label class="relative inline-flex items-center cursor-pointer"><input type="checkbox" class="sr-only peer" checked><div class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div></label></div>
                        <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700 flex items-center justify-between text-xs"><span class="font-semibold text-gray-700 dark:text-gray-200">Base Fee: $6.00</span><a href="/shipping-charges" class="text-blue-600 dark:text-blue-400 hover:underline">Edit Rates</a></div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <div class="flex items-start justify-between"><div class="flex items-center gap-3"><span class="w-11 h-11 rounded-lg bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 flex items-center justify-center"><i class="fa-solid fa-gift text-lg"></i></span><div><h3 class="font-bold text-gray-800 dark:text-white">Free Shipping</h3><p class="text-xs text-gray-500 dark:text-gray-400">Auto-applied for eligible cart totals</p></div></div><label class="relative inline-flex items-center cursor-pointer"><input type="checkbox" class="sr-only peer" checked><div class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div></label></div>
                        <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700 flex items-center justify-between text-xs"><span class="font-semibold text-gray-700 dark:text-gray-200">Min Order: $50.00</span><a href="/shipping-charges" class="text-blue-600 dark:text-blue-400 hover:underline">Edit Rule</a></div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <div class="flex items-start justify-between"><div class="flex items-center gap-3"><span class="w-11 h-11 rounded-lg bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 flex items-center justify-center"><i class="fa-solid fa-store text-lg"></i></span><div><h3 class="font-bold text-gray-800 dark:text-white">Store Pickup</h3><p class="text-xs text-gray-500 dark:text-gray-400">Collect from Banani or Mirpur Hub</p></div></div><label class="relative inline-flex items-center cursor-pointer"><input type="checkbox" class="sr-only peer" checked><div class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div></label></div>
                        <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700 flex items-center justify-between text-xs"><span class="font-semibold text-green-600 dark:text-green-400">Free Pickup</span><button type="button" class="text-blue-600 dark:text-blue-400 hover:underline">Manage Hubs</button></div>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
