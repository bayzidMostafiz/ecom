@extends('layouts.admin')

@section('title', 'Profit / Loss')
@section('header', 'Profit / Loss')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Profit / Loss Statement</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Monthly overview of gross revenue, product costs, expenses, and net profit.</p>
                    </div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-download mr-2"></i> Export P&L</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Gross Revenue</h3><p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">$142,680</p><p class="text-sm text-green-500 mt-2">+14.2% MoM</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Cost of Goods</h3><p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">$78,420</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">54.9% of sales</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Operating Expenses</h3><p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">$21,800</p><p class="text-sm text-red-500 mt-2">Ads, shipping, fees</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Net Profit</h3><p class="text-2xl font-bold text-green-600 dark:text-green-400 mt-3">$42,460</p><p class="text-sm text-green-500 mt-2">29.7% net margin</p></div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Quarterly Breakdown</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600"><tr><th class="px-6 py-3">Month</th><th class="px-6 py-3">Revenue</th><th class="px-6 py-3">COGS</th><th class="px-6 py-3">Expenses</th><th class="px-6 py-3">Net Profit</th><th class="px-6 py-3">Margin</th></tr></thead>
                            <tbody>
                                <tr class="border-b dark:border-gray-700"><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">December 2026</td><td class="px-6 py-4">$54,200</td><td class="px-6 py-4">$29,400</td><td class="px-6 py-4">$8,100</td><td class="px-6 py-4 font-bold text-green-600 dark:text-green-400">$16,700</td><td class="px-6 py-4">30.8%</td></tr>
                                <tr class="border-b dark:border-gray-700"><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">November 2026</td><td class="px-6 py-4">$46,800</td><td class="px-6 py-4">$25,900</td><td class="px-6 py-4">$7,200</td><td class="px-6 py-4 font-bold text-green-600 dark:text-green-400">$13,700</td><td class="px-6 py-4">29.3%</td></tr>
                                <tr><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">October 2026</td><td class="px-6 py-4">$41,680</td><td class="px-6 py-4">$23,120</td><td class="px-6 py-4">$6,500</td><td class="px-6 py-4 font-bold text-green-600 dark:text-green-400">$12,060</td><td class="px-6 py-4">28.9%</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
