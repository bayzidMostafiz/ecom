@extends('layouts.admin')

@section('title', 'Product Reports')
@section('header', 'Product Reports')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Product Reports</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Analyze SKU velocity, profit margins, category share, and slow movers.</p>
                    </div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-download mr-2"></i> Export Report</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Units Sold</h3><p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">8,420</p><p class="text-sm text-green-500 mt-2">+14.2% this month</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Product Revenue</h3><p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">$142,680</p><p class="text-sm text-green-500 mt-2">+11.8% vs last month</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Avg. Margin</h3><p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">34.6%</p><p class="text-sm text-green-500 mt-2">+2.1% lift</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Slow Movers</h3><p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">24</p><p class="text-sm text-orange-500 mt-2">Zero sales in 30d</p></div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Top Performing Products</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600"><tr><th class="px-4 py-3">Product</th><th class="px-4 py-3">Units</th><th class="px-4 py-3">Revenue</th><th class="px-4 py-3">Margin</th></tr></thead>
                                <tbody>
                                    <tr class="border-b dark:border-gray-700"><td class="px-4 py-4 font-medium text-gray-900 dark:text-white">Wireless Headphones Pro</td><td class="px-4 py-4">412</td><td class="px-4 py-4 font-bold text-gray-800 dark:text-gray-200">$53,148</td><td class="px-4 py-4 text-green-600 dark:text-green-400 font-semibold">38%</td></tr>
                                    <tr class="border-b dark:border-gray-700"><td class="px-4 py-4 font-medium text-gray-900 dark:text-white">Smart Fitness Watch</td><td class="px-4 py-4">320</td><td class="px-4 py-4 font-bold text-gray-800 dark:text-gray-200">$38,400</td><td class="px-4 py-4 text-green-600 dark:text-green-400 font-semibold">41%</td></tr>
                                    <tr><td class="px-4 py-4 font-medium text-gray-900 dark:text-white">Cotton Oversized Tee</td><td class="px-4 py-4">986</td><td class="px-4 py-4 font-bold text-gray-800 dark:text-gray-200">$18,734</td><td class="px-4 py-4 text-green-600 dark:text-green-400 font-semibold">46%</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Category Share</h3>
                        <div class="space-y-4">
                            <div><div class="flex justify-between text-sm mb-1.5"><span class="font-medium text-gray-700 dark:text-gray-200">Electronics</span><span>46%</span></div><div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden"><div class="h-full bg-blue-500 rounded-full" style="width: 46%;"></div></div></div>
                            <div><div class="flex justify-between text-sm mb-1.5"><span class="font-medium text-gray-700 dark:text-gray-200">Fashion</span><span>28%</span></div><div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden"><div class="h-full bg-purple-500 rounded-full" style="width: 28%;"></div></div></div>
                            <div><div class="flex justify-between text-sm mb-1.5"><span class="font-medium text-gray-700 dark:text-gray-200">Home & Living</span><span>16%</span></div><div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden"><div class="h-full bg-green-500 rounded-full" style="width: 16%;"></div></div></div>
                            <div><div class="flex justify-between text-sm mb-1.5"><span class="font-medium text-gray-700 dark:text-gray-200">Beauty</span><span>10%</span></div><div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden"><div class="h-full bg-orange-500 rounded-full" style="width: 10%;"></div></div></div>
                        </div>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
