@extends('layouts.admin')

@section('title', 'Flash Sales')
@section('header', 'Flash Sales')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Flash Sales</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Run time-limited lightning deals with stock caps and countdowns.</p>
                    </div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-bolt mr-2"></i> Schedule Flash Sale</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Live Events</h3><div class="bg-red-100 dark:bg-red-900/40 text-red-600 dark:text-red-400 rounded-lg p-2"><i class="fa-solid fa-bolt"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">2</p><p class="text-sm text-red-500 mt-2">Ending in 04h 18m</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Items Claimed</h3><div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-fire"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">412</p><p class="text-sm text-green-500 mt-2">82% stock sold</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Flash Revenue</h3><div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-sack-dollar"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$18,950</p><p class="text-sm text-green-500 mt-2">+41% hourly spike</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Upcoming Deals</h3><div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-clock"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">4</p><p class="text-sm text-purple-500 mt-2">Next at 8:00 PM</p></div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <div class="flex items-center justify-between mb-4"><div><span class="bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300 text-xs font-bold px-2.5 py-0.5 rounded-full"><i class="fa-solid fa-circle text-[8px] mr-1"></i>LIVE</span><h3 class="text-lg font-bold text-gray-800 dark:text-white mt-2">Midnight Audio Madness</h3></div><div class="bg-gray-900 text-white px-3 py-2 rounded-lg text-sm font-bold tracking-wider">04:18:22</div></div>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Up to 45% off earbuds, headsets, and Bluetooth speakers.</p>
                        <div class="flex justify-between text-xs mb-1.5"><span class="text-gray-600 dark:text-gray-300 font-medium">Claimed: 164 / 200 units</span><span class="font-bold text-red-500">82% Sold</span></div>
                        <div class="h-2.5 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden"><div class="h-full bg-gradient-to-r from-orange-500 to-red-500 rounded-full" style="width: 82%;"></div></div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <div class="flex items-center justify-between mb-4"><div><span class="bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300 text-xs font-bold px-2.5 py-0.5 rounded-full"><i class="fa-solid fa-circle text-[8px] mr-1"></i>LIVE</span><h3 class="text-lg font-bold text-gray-800 dark:text-white mt-2">Winter Hoodie Drop</h3></div><div class="bg-gray-900 text-white px-3 py-2 rounded-lg text-sm font-bold tracking-wider">09:42:10</div></div>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Flat 30% discount on oversized hoodies & sweatshirts.</p>
                        <div class="flex justify-between text-xs mb-1.5"><span class="text-gray-600 dark:text-gray-300 font-medium">Claimed: 248 / 300 units</span><span class="font-bold text-orange-500">83% Sold</span></div>
                        <div class="h-2.5 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden"><div class="h-full bg-gradient-to-r from-amber-500 to-orange-500 rounded-full" style="width: 83%;"></div></div>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
