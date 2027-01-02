@extends('layouts.admin')

@section('title', 'Store Wallet')
@section('header', 'Store Wallet')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Store Wallet</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Monitor available balance, pending settlements, and customer store credits.</p>
                    </div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-arrow-up-right-from-square mr-2"></i> Withdraw Funds</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-gradient-to-br from-blue-600 to-indigo-600 text-white p-6 rounded-xl shadow-sm"><p class="text-sm text-blue-100 font-medium">Available Balance</p><p class="text-3xl font-bold mt-3">$64,820</p><p class="text-xs text-blue-100 mt-2">Ready to withdraw</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Pending Clearance</h3><div class="bg-yellow-100 dark:bg-yellow-900/40 text-yellow-600 dark:text-yellow-400 rounded-lg p-2"><i class="fa-solid fa-hourglass-half"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$12,450</p><p class="text-sm text-yellow-500 mt-2">Clears in 48 hours</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Customer Credits</h3><div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-gift"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$3,120</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Active store credits</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Withdrawn</h3><div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-building-columns"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$284,500</p><p class="text-sm text-green-500 mt-2">All-time payouts</p></div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Wallet Activity</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600"><tr><th class="px-4 py-3">Description</th><th class="px-4 py-3">Type</th><th class="px-4 py-3">Date</th><th class="px-4 py-3 text-right">Amount</th></tr></thead>
                                <tbody>
                                    <tr class="border-b dark:border-gray-700"><td class="px-4 py-4 font-medium text-gray-900 dark:text-white">bKash Settlement Batch #412</td><td class="px-4 py-4">Credit</td><td class="px-4 py-4">Today</td><td class="px-4 py-4 text-right font-bold text-green-600 dark:text-green-400">+$8,420.00</td></tr>
                                    <tr class="border-b dark:border-gray-700"><td class="px-4 py-4 font-medium text-gray-900 dark:text-white">Vendor Payout — TechZone BD</td><td class="px-4 py-4">Debit</td><td class="px-4 py-4">Yesterday</td><td class="px-4 py-4 text-right font-bold text-red-500">-$4,200.00</td></tr>
                                    <tr><td class="px-4 py-4 font-medium text-gray-900 dark:text-white">SSLCommerz Daily Payout</td><td class="px-4 py-4">Credit</td><td class="px-4 py-4">Dec 30, 2026</td><td class="px-4 py-4 text-right font-bold text-green-600 dark:text-green-400">+$5,190.00</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Issue Store Credit</h3>
                        <div class="space-y-4">
                            <input type="text" placeholder="Customer email or ID" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-sm">
                            <input type="number" placeholder="Amount ($)" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-sm">
                            <input type="text" placeholder="Reason (e.g. Loyalty bonus)" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-sm">
                            <button type="button" class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">Add Credit</button>
                        </div>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
