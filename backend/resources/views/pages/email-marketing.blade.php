@extends('layouts.admin')

@section('title', 'Email Marketing')
@section('header', 'Email Marketing')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Email Marketing</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Send newsletters, abandoned cart reminders, and promotional broadcasts.</p>
                    </div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-paper-plane mr-2"></i> New Email Blast</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Subscribers</h3><div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-users"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">14,820</p><p class="text-sm text-green-500 mt-2">+412 this month</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Open Rate</h3><div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-envelope-open"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">38.4%</p><p class="text-sm text-green-500 mt-2">+4.2% vs industry</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Click Rate</h3><div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-arrow-pointer"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">7.6%</p><p class="text-sm text-green-500 mt-2">1,126 avg clicks</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Emails Sent</h3><div class="bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 rounded-lg p-2"><i class="fa-solid fa-paper-plane"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">52,400</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Last 30 days</p></div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Recent Broadcasts</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600"><tr><th class="px-4 py-3">Subject</th><th class="px-4 py-3">Audience</th><th class="px-4 py-3">Open Rate</th><th class="px-4 py-3">Clicks</th><th class="px-4 py-3">Status</th></tr></thead>
                                <tbody>
                                    <tr class="border-b dark:border-gray-700"><td class="px-4 py-4 font-medium text-gray-900 dark:text-white">Winter Clearance Starts Now!</td><td class="px-4 py-4">All Subscribers</td><td class="px-4 py-4 font-semibold text-green-600 dark:text-green-400">42.1%</td><td class="px-4 py-4">1,284</td><td class="px-4 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Sent</span></td></tr>
                                    <tr class="border-b dark:border-gray-700"><td class="px-4 py-4 font-medium text-gray-900 dark:text-white">You left items in your cart</td><td class="px-4 py-4">Abandoned Cart</td><td class="px-4 py-4 font-semibold text-green-600 dark:text-green-400">49.3%</td><td class="px-4 py-4">418</td><td class="px-4 py-4"><span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Automated</span></td></tr>
                                    <tr><td class="px-4 py-4 font-medium text-gray-900 dark:text-white">VIP Early Access Preview</td><td class="px-4 py-4">VIP Members</td><td class="px-4 py-4 text-gray-400">—</td><td class="px-4 py-4">—</td><td class="px-4 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Scheduled</span></td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Quick Compose</h3>
                        <div class="space-y-4">
                            <input type="text" placeholder="Email subject line" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                            <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"><option>All Subscribers (14,820)</option><option>VIP Members (312)</option><option>Recent Buyers (1,420)</option></select>
                            <textarea rows="4" placeholder="Write email message..." class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"></textarea>
                            <button type="button" class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">Send Email</button>
                        </div>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
