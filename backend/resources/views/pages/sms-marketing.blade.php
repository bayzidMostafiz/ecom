@extends('layouts.admin')

@section('title', 'SMS Marketing')
@section('header', 'SMS Marketing')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">SMS Marketing</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Send bulk SMS broadcasts, OTP updates, and promo alerts across Bangladesh.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">SMS Credits</h3><div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-comment-sms"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">28,450</p><p class="text-sm text-green-500 mt-2">Active balance</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Delivery Rate</h3><div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-check-double"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">98.6%</p><p class="text-sm text-green-500 mt-2">Masking enabled</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Sent This Month</h3><div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-paper-plane"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">16,200</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Promo & order alerts</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Sender ID</h3><div class="bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 rounded-lg p-2"><i class="fa-solid fa-shield-halved"></i></div></div><p class="text-xl font-bold text-gray-800 dark:text-white mt-4">eBazaar</p><p class="text-sm text-green-500 mt-2">Approved</p></div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">SMS Campaign Log</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600"><tr><th class="px-4 py-3">Campaign</th><th class="px-4 py-3">Recipients</th><th class="px-4 py-3">Delivered</th><th class="px-4 py-3">Date</th><th class="px-4 py-3">Status</th></tr></thead>
                                <tbody>
                                    <tr class="border-b dark:border-gray-700"><td class="px-4 py-4 font-medium text-gray-900 dark:text-white">WINTER25 Code Reminder</td><td class="px-4 py-4">4,210</td><td class="px-4 py-4 text-green-600 dark:text-green-400 font-semibold">4,158</td><td class="px-4 py-4">Today</td><td class="px-4 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Sent</span></td></tr>
                                    <tr class="border-b dark:border-gray-700"><td class="px-4 py-4 font-medium text-gray-900 dark:text-white">Flash Sale Early Access</td><td class="px-4 py-4">312</td><td class="px-4 py-4 text-green-600 dark:text-green-400 font-semibold">310</td><td class="px-4 py-4">Yesterday</td><td class="px-4 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Sent</span></td></tr>
                                    <tr><td class="px-4 py-4 font-medium text-gray-900 dark:text-white">Order Delivery Follow-up</td><td class="px-4 py-4">186</td><td class="px-4 py-4 text-gray-400">—</td><td class="px-4 py-4">Scheduled</td><td class="px-4 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Queued</span></td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Send SMS Broadcast</h3>
                        <div class="space-y-4">
                            <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-sm"><option>All Customers (4,210)</option><option>VIP Members (312)</option><option>Custom Numbers</option></select>
                            <div><textarea rows="4" maxlength="160" placeholder="Type SMS text (max 160 chars)..." class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"></textarea><p class="text-xs text-gray-400 mt-1 text-right">160 characters / 1 SMS credit</p></div>
                            <button type="button" class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">Send SMS Now</button>
                        </div>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
