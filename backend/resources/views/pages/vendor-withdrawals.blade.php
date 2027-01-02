@extends('layouts.admin')

@section('title', 'Vendor Withdrawals')
@section('header', 'Vendor Withdrawals')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <!-- Header & Actions -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Vendor Withdrawals</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Approve payout requests, manage transfer methods, and track settlements.</p>
                    </div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-money-bill-transfer mr-2"></i> Process Batch Payout</button>
                </div>

                <!-- Stat Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Pending Payouts</h3><div class="bg-yellow-100 dark:bg-yellow-900/40 text-yellow-600 dark:text-yellow-400 rounded-lg p-2"><i class="fa-solid fa-clock"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$14,820</p><p class="text-sm text-yellow-500 mt-2">8 pending requests</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Paid This Month</h3><div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-sack-dollar"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$62,400</p><p class="text-sm text-green-500 mt-2">100% reconciled</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Min Threshold</h3><div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-sliders"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$50.00</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Per payout request</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Avg. Processing</h3><div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-bolt"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">1.2 Days</p><p class="text-sm text-green-500 mt-2">Faster than SLA</p></div>
                </div>

                <!-- Withdrawals Table & Policy Card -->
                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Withdrawal Requests</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                    <tr><th class="px-4 py-3">Request ID</th><th class="px-4 py-3">Vendor</th><th class="px-4 py-3">Method</th><th class="px-4 py-3">Amount</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Action</th></tr>
                                </thead>
                                <tbody>
                                    <tr class="border-b dark:border-gray-700"><td class="px-4 py-3 font-medium text-blue-600 dark:text-blue-400">#WD-9041</td><td class="px-4 py-3 font-medium text-gray-900 dark:text-white">TechZone BD</td><td class="px-4 py-3">Bank Transfer</td><td class="px-4 py-3 font-bold text-gray-800 dark:text-gray-200">$4,200.00</td><td class="px-4 py-3"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Pending</span></td><td class="px-4 py-3 text-right whitespace-nowrap"><button type="button" class="text-xs font-medium bg-green-600 text-white px-2.5 py-1 rounded hover:bg-green-700">Pay</button></td></tr>
                                    <tr class="border-b dark:border-gray-700"><td class="px-4 py-3 font-medium text-blue-600 dark:text-blue-400">#WD-9040</td><td class="px-4 py-3 font-medium text-gray-900 dark:text-white">Fashion Hub</td><td class="px-4 py-3">bKash Merchant</td><td class="px-4 py-3 font-bold text-gray-800 dark:text-gray-200">$1,850.00</td><td class="px-4 py-3"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Paid</span></td><td class="px-4 py-3 text-right whitespace-nowrap"><button type="button" class="text-gray-500 hover:text-blue-600"><i class="fa-solid fa-receipt"></i></button></td></tr>
                                    <tr><td class="px-4 py-3 font-medium text-blue-600 dark:text-blue-400">#WD-9039</td><td class="px-4 py-3 font-medium text-gray-900 dark:text-white">HomeCraft Studio</td><td class="px-4 py-3">Bank Transfer</td><td class="px-4 py-3 font-bold text-gray-800 dark:text-gray-200">$920.00</td><td class="px-4 py-3"><span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Processing</span></td><td class="px-4 py-3 text-right whitespace-nowrap"><button type="button" class="text-gray-500 hover:text-blue-600"><i class="fa-solid fa-eye"></i></button></td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Payout Settings</h3>
                        <div class="space-y-4">
                            <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Minimum Withdrawal ($)</label><input type="number" value="50" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"></div>
                            <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Payout Schedule</label><select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"><option selected>Weekly (Every Monday)</option><option>Bi-Weekly</option><option>Monthly</option><option>On Request Only</option></select></div>
                            <div class="flex items-center justify-between pt-1"><span class="text-sm font-medium text-gray-700 dark:text-gray-200">Auto-approve under $200</span><label class="relative inline-flex items-center cursor-pointer"><input type="checkbox" class="sr-only peer"><div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div></label></div>
                            <button type="button" class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">Save Policy</button>
                        </div>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
