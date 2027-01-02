@extends('layouts.admin')

@section('title', 'Customer Reports')
@section('header', 'Customer Reports')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Customer Reports</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Track retention, repeat purchases, acquisition growth, and top buyers.</p>
                    </div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-download mr-2"></i> Export CSV</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">New Customers</h3><p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">248</p><p class="text-sm text-green-500 mt-2">+18.4% this month</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Repeat Rate</h3><p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">62.8%</p><p class="text-sm text-green-500 mt-2">+4.1% lift</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Avg. Order Value</h3><p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">$78.40</p><p class="text-sm text-green-500 mt-2">+$6.20 YoY</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Churn Risk</h3><p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">94</p><p class="text-sm text-orange-500 mt-2">Inactive 60+ days</p></div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Top Spending Customers</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600"><tr><th class="px-6 py-3">Customer</th><th class="px-6 py-3">Orders</th><th class="px-6 py-3">Avg Order</th><th class="px-6 py-3">Lifetime Value</th><th class="px-6 py-3">Segment</th></tr></thead>
                            <tbody>
                                <tr class="border-b dark:border-gray-700"><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Karim Ahmed</td><td class="px-6 py-4">24</td><td class="px-6 py-4">$104.16</td><td class="px-6 py-4 font-bold text-green-600 dark:text-green-400">$2,500.00</td><td class="px-6 py-4"><span class="bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-300 text-xs font-medium px-2.5 py-0.5 rounded">VIP</span></td></tr>
                                <tr class="border-b dark:border-gray-700"><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Farah Khan</td><td class="px-6 py-4">18</td><td class="px-6 py-4">$102.77</td><td class="px-6 py-4 font-bold text-green-600 dark:text-green-400">$1,850.00</td><td class="px-6 py-4"><span class="bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-300 text-xs font-medium px-2.5 py-0.5 rounded">VIP</span></td></tr>
                                <tr><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Nabil Rahman</td><td class="px-6 py-4">15</td><td class="px-6 py-4">$101.33</td><td class="px-6 py-4 font-bold text-green-600 dark:text-green-400">$1,520.00</td><td class="px-6 py-4"><span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 text-xs font-medium px-2.5 py-0.5 rounded">Wholesale</span></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
