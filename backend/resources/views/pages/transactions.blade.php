@extends('layouts.admin')

@section('title', 'Transactions')
@section('header', 'Transactions')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Transactions</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Track incoming payments, gateway fees, and settlement status in real time.</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="relative"><i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i><input type="text" placeholder="Search Txn or Order ID" class="w-full sm:w-56 pl-9 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"></div>
                        <select class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-sm font-medium"><option>All Methods</option><option>bKash</option><option>Nagad</option><option>SSLCommerz</option><option>COD</option></select>
                        <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm text-sm font-medium"><i class="fa-solid fa-download mr-2"></i> Export</button>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Gross Volume</h3><div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-dollar-sign"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$142,680</p><p class="text-sm text-green-500 mt-2">+12.4% this month</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Successful</h3><div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-circle-check"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">3,812</p><p class="text-sm text-green-500 mt-2">98.4% success rate</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Gateway Fees</h3><div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-receipt"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$2,140</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Avg 1.5% blended</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Failed / Pending</h3><div class="bg-red-100 dark:bg-red-900/40 text-red-600 dark:text-red-400 rounded-lg p-2"><i class="fa-solid fa-triangle-exclamation"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">29</p><p class="text-sm text-red-500 mt-2">Needs review</p></div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Transaction Ledger</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600"><tr><th class="px-6 py-3">Transaction ID</th><th class="px-6 py-3">Order</th><th class="px-6 py-3">Customer</th><th class="px-6 py-3">Method</th><th class="px-6 py-3">Amount</th><th class="px-6 py-3">Fee</th><th class="px-6 py-3">Status</th><th class="px-6 py-3 text-right">Action</th></tr></thead>
                            <tbody>
                                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700"><td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-400">TXN-890421</td><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">#ORD-5021</td><td class="px-6 py-4">Karim Ahmed</td><td class="px-6 py-4">bKash</td><td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$150.00</td><td class="px-6 py-4">$2.25</td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Paid</span></td><td class="px-6 py-4 text-right"><button type="button" class="text-gray-500 hover:text-blue-600"><i class="fa-solid fa-eye"></i></button></td></tr>
                                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700"><td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-400">TXN-890420</td><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">#ORD-5020</td><td class="px-6 py-4">Farah Khan</td><td class="px-6 py-4">SSLCommerz</td><td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$220.00</td><td class="px-6 py-4">$5.50</td><td class="px-6 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-1 rounded-full">Pending</span></td><td class="px-6 py-4 text-right"><button type="button" class="text-gray-500 hover:text-blue-600"><i class="fa-solid fa-eye"></i></button></td></tr>
                                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700"><td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-400">TXN-890419</td><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">#ORD-5019</td><td class="px-6 py-4">Nabil Rahman</td><td class="px-6 py-4">Nagad</td><td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$89.50</td><td class="px-6 py-4">$1.12</td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Paid</span></td><td class="px-6 py-4 text-right"><button type="button" class="text-gray-500 hover:text-blue-600"><i class="fa-solid fa-eye"></i></button></td></tr>
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700"><td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-400">TXN-890418</td><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">#ORD-5018</td><td class="px-6 py-4">Asif Iqbal</td><td class="px-6 py-4">SSLCommerz</td><td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$85.00</td><td class="px-6 py-4">$0.00</td><td class="px-6 py-4"><span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300 text-xs font-medium px-2.5 py-1 rounded-full">Failed</span></td><td class="px-6 py-4 text-right"><button type="button" class="text-gray-500 hover:text-blue-600"><i class="fa-solid fa-rotate-right"></i></button></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
