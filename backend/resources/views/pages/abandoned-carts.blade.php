@extends('layouts.admin')

@section('title', 'Abandoned Carts')
@section('header', 'Abandoned Carts')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Abandoned Carts</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Recover lost checkouts with automated email and SMS reminders.</p>
                    </div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-paper-plane mr-2"></i> Send All Reminders</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Abandoned Carts</h3><p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">148</p><p class="text-sm text-orange-500 mt-2">Last 7 days</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Potential Revenue</h3><p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">$11,420</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Recoverable</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Recovered</h3><p class="text-2xl font-bold text-green-600 dark:text-green-400 mt-3">$3,280</p><p class="text-sm text-green-500 mt-2">28.7% recovery rate</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Reminders Sent</h3><p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">112</p><p class="text-sm text-blue-500 mt-2">Auto-sequence active</p></div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Recoverable Checkouts</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600"><tr><th class="px-6 py-3">Customer</th><th class="px-6 py-3">Items</th><th class="px-6 py-3">Cart Value</th><th class="px-6 py-3">Abandoned</th><th class="px-6 py-3">Status</th><th class="px-6 py-3 text-right">Action</th></tr></thead>
                            <tbody>
                                <tr class="border-b dark:border-gray-700"><td class="px-6 py-4"><div class="font-medium text-gray-900 dark:text-white">Jahid Hasan</div><div class="text-xs text-gray-400">jahid@example.com</div></td><td class="px-6 py-4">2 items</td><td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$145.00</td><td class="px-6 py-4">2 hours ago</td><td class="px-6 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-1 rounded-full">Not Sent</span></td><td class="px-6 py-4 text-right"><button type="button" class="text-xs font-medium bg-blue-600 text-white px-2.5 py-1 rounded hover:bg-blue-700">Remind</button></td></tr>
                                <tr class="border-b dark:border-gray-700"><td class="px-6 py-4"><div class="font-medium text-gray-900 dark:text-white">Sadia Rahman</div><div class="text-xs text-gray-400">sadia@example.com</div></td><td class="px-6 py-4">3 items</td><td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$92.50</td><td class="px-6 py-4">6 hours ago</td><td class="px-6 py-4"><span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 text-xs font-medium px-2.5 py-1 rounded-full">Reminded</span></td><td class="px-6 py-4 text-right"><button type="button" class="text-gray-500 hover:text-blue-600"><i class="fa-solid fa-eye"></i></button></td></tr>
                                <tr><td class="px-6 py-4"><div class="font-medium text-gray-900 dark:text-white">Asif Iqbal</div><div class="text-xs text-gray-400">asif@example.com</div></td><td class="px-6 py-4">1 item</td><td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$129.00</td><td class="px-6 py-4">Yesterday</td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Recovered</span></td><td class="px-6 py-4 text-right"><button type="button" class="text-gray-500 hover:text-blue-600"><i class="fa-solid fa-receipt"></i></button></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
