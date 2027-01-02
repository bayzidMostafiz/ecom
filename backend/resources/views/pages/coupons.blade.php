@extends('layouts.admin')

@section('title', 'Coupons')
@section('header', 'Coupons')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Coupons</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Create promo codes, percentage discounts, and free shipping vouchers.</p>
                    </div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-plus mr-2"></i> Create Coupon</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Coupons</h3><div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-ticket"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">34</p><p class="text-sm text-green-500 mt-2">+5 created this month</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Active Codes</h3><div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-circle-check"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">18</p><p class="text-sm text-green-500 mt-2">Ready at checkout</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Redeemed</h3><div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-tag"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">1,842</p><p class="text-sm text-green-500 mt-2">+22% vs last month</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Discount Given</h3><div class="bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 rounded-lg p-2"><i class="fa-solid fa-percent"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$9,420</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Avg $5.11 / order</p></div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Active Promo Codes</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                    <tr><th class="px-4 py-3">Code</th><th class="px-4 py-3">Discount</th><th class="px-4 py-3">Min Spend</th><th class="px-4 py-3">Usage</th><th class="px-4 py-3">Expiry</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Action</th></tr>
                                </thead>
                                <tbody>
                                    <tr class="border-b dark:border-gray-700"><td class="px-4 py-4 font-bold text-blue-600 dark:text-blue-400">WINTER25</td><td class="px-4 py-4 font-semibold text-gray-800 dark:text-gray-200">25% Off</td><td class="px-4 py-4">$50</td><td class="px-4 py-4">342 / 500</td><td class="px-4 py-4">Jan 31, 2027</td><td class="px-4 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span></td><td class="px-4 py-4 text-right whitespace-nowrap"><button type="button" class="text-gray-500 hover:text-blue-600 mr-2"><i class="fa-solid fa-pen-to-square"></i></button><button type="button" class="text-gray-500 hover:text-red-500"><i class="fa-solid fa-trash"></i></button></td></tr>
                                    <tr class="border-b dark:border-gray-700"><td class="px-4 py-4 font-bold text-blue-600 dark:text-blue-400">FREESHIP</td><td class="px-4 py-4 font-semibold text-gray-800 dark:text-gray-200">Free Ship</td><td class="px-4 py-4">$30</td><td class="px-4 py-4">618 / ∞</td><td class="px-4 py-4">Feb 28, 2027</td><td class="px-4 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span></td><td class="px-4 py-4 text-right whitespace-nowrap"><button type="button" class="text-gray-500 hover:text-blue-600 mr-2"><i class="fa-solid fa-pen-to-square"></i></button><button type="button" class="text-gray-500 hover:text-red-500"><i class="fa-solid fa-trash"></i></button></td></tr>
                                    <tr class="border-b dark:border-gray-700"><td class="px-4 py-4 font-bold text-blue-600 dark:text-blue-400">WELCOME10</td><td class="px-4 py-4 font-semibold text-gray-800 dark:text-gray-200">$10 Off</td><td class="px-4 py-4">$40</td><td class="px-4 py-4">190 / 300</td><td class="px-4 py-4">Mar 15, 2027</td><td class="px-4 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span></td><td class="px-4 py-4 text-right whitespace-nowrap"><button type="button" class="text-gray-500 hover:text-blue-600 mr-2"><i class="fa-solid fa-pen-to-square"></i></button><button type="button" class="text-gray-500 hover:text-red-500"><i class="fa-solid fa-trash"></i></button></td></tr>
                                    <tr><td class="px-4 py-4 font-bold text-gray-400">NEWYEAR20</td><td class="px-4 py-4 font-semibold text-gray-500">20% Off</td><td class="px-4 py-4">$60</td><td class="px-4 py-4">400 / 400</td><td class="px-4 py-4">Jan 01, 2027</td><td class="px-4 py-4"><span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Expired</span></td><td class="px-4 py-4 text-right whitespace-nowrap"><button type="button" class="text-gray-500 hover:text-blue-600 mr-2"><i class="fa-solid fa-rotate-right"></i></button><button type="button" class="text-gray-500 hover:text-red-500"><i class="fa-solid fa-trash"></i></button></td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Quick Create Coupon</h3>
                        <div class="space-y-4">
                            <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Coupon Code</label><input type="text" placeholder="e.g. SAVE15" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm uppercase"></div>
                            <div class="grid grid-cols-2 gap-3">
                                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Type</label><select class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"><option>Percent %</option><option>Fixed $</option><option>Free Ship</option></select></div>
                                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Value</label><input type="number" placeholder="15" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"></div>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Min Spend</label><input type="number" placeholder="50" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"></div>
                                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Usage Limit</label><input type="number" placeholder="500" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"></div>
                            </div>
                            <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Expiry Date</label><input type="date" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"></div>
                            <button type="button" class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">Publish Coupon</button>
                        </div>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
