@extends('layouts.admin')

@section('title', 'Refunds')
@section('header', 'Refunds')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Refunds</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Review customer refund requests, verify returns, and issue payouts.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Pending Requests</h3><div class="bg-yellow-100 dark:bg-yellow-900/40 text-yellow-600 dark:text-yellow-400 rounded-lg p-2"><i class="fa-solid fa-clock"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">9</p><p class="text-sm text-yellow-500 mt-2">$642 total value</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Refunded This Month</h3><div class="bg-red-100 dark:bg-red-900/40 text-red-600 dark:text-red-400 rounded-lg p-2"><i class="fa-solid fa-rotate-left"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$2,180</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">34 orders refunded</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Refund Rate</h3><div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-percent"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">1.5%</p><p class="text-sm text-green-500 mt-2">-0.4% vs last month</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Avg. Resolution</h3><div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-bolt"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">2.1 Days</p><p class="text-sm text-green-500 mt-2">Within 5-day SLA</p></div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Refund Requests</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600"><tr><th class="px-6 py-3">Refund ID</th><th class="px-6 py-3">Order</th><th class="px-6 py-3">Customer</th><th class="px-6 py-3">Reason</th><th class="px-6 py-3">Amount</th><th class="px-6 py-3">Status</th><th class="px-6 py-3 text-right">Action</th></tr></thead>
                            <tbody>
                                <tr class="border-b dark:border-gray-700"><td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-400">#RF-3021</td><td class="px-6 py-4">#ORD-5016</td><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Sumaiya Chowdhury</td><td class="px-6 py-4">Damaged packaging</td><td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$55.00</td><td class="px-6 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-1 rounded-full">Pending</span></td><td class="px-6 py-4 text-right whitespace-nowrap"><button type="button" class="text-xs font-medium bg-green-600 text-white px-2.5 py-1 rounded hover:bg-green-700 mr-2">Approve</button><button type="button" class="text-xs font-medium bg-red-600 text-white px-2.5 py-1 rounded hover:bg-red-700">Decline</button></td></tr>
                                <tr class="border-b dark:border-gray-700"><td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-400">#RF-3020</td><td class="px-6 py-4">#ORD-5011</td><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Rina Akter</td><td class="px-6 py-4">Wrong size received</td><td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$42.00</td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Refunded</span></td><td class="px-6 py-4 text-right"><button type="button" class="text-gray-500 hover:text-blue-600"><i class="fa-solid fa-receipt"></i></button></td></tr>
                                <tr><td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-400">#RF-3019</td><td class="px-6 py-4">#ORD-5008</td><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Asif Iqbal</td><td class="px-6 py-4">Changed mind (late)</td><td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$85.00</td><td class="px-6 py-4"><span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300 text-xs font-medium px-2.5 py-1 rounded-full">Declined</span></td><td class="px-6 py-4 text-right"><button type="button" class="text-gray-500 hover:text-blue-600"><i class="fa-solid fa-eye"></i></button></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
