@extends('layouts.admin')

@section('title', 'Tax Reports')
@section('header', 'Tax Reports')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Tax Reports</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Review collected VAT/sales tax summaries for monthly filings.</p>
                    </div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-file-pdf mr-2"></i> Download Summary</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Taxable Sales</h3><p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">$128,400</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">This quarter</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">VAT Collected</h3><p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">$9,630</p><p class="text-sm text-green-500 mt-2">7.5% avg rate</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Tax Exempt</h3><p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">$14,280</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Exempt orders</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Next Filing</h3><p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">Jan 15</p><p class="text-sm text-yellow-500 mt-2">13 days left</p></div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Monthly Tax Breakdown</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600"><tr><th class="px-6 py-3">Period</th><th class="px-6 py-3">Taxable Sales</th><th class="px-6 py-3">VAT Rate</th><th class="px-6 py-3">Tax Collected</th><th class="px-6 py-3">Status</th></tr></thead>
                            <tbody>
                                <tr class="border-b dark:border-gray-700"><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">December 2026</td><td class="px-6 py-4">$48,200</td><td class="px-6 py-4">7.5%</td><td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$3,615</td><td class="px-6 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-1 rounded-full">Due Soon</span></td></tr>
                                <tr class="border-b dark:border-gray-700"><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">November 2026</td><td class="px-6 py-4">$42,100</td><td class="px-6 py-4">7.5%</td><td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$3,157</td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Filed</span></td></tr>
                                <tr><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">October 2026</td><td class="px-6 py-4">$38,100</td><td class="px-6 py-4">7.5%</td><td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$2,858</td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Filed</span></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
