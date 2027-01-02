@extends('layouts.admin')

@section('title', 'Affiliates')
@section('header', 'Affiliates')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Affiliates</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage creator partners, tracking links, conversions, and commission payouts.</p>
                    </div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-user-plus mr-2"></i> Invite Affiliate</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Active Partners</h3><div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-handshake"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">64</p><p class="text-sm text-green-500 mt-2">+7 this month</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Link Clicks</h3><div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-link"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">28,940</p><p class="text-sm text-green-500 mt-2">+19.4% traffic</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Affiliate Sales</h3><div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-bag-shopping"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$42,100</p><p class="text-sm text-green-500 mt-2">3.4% conversion</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Pending Payouts</h3><div class="bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 rounded-lg p-2"><i class="fa-solid fa-wallet"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$2,840</p><p class="text-sm text-orange-500 mt-2">Default 7% rate</p></div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Affiliate Partners</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600"><tr><th class="px-6 py-3">Partner</th><th class="px-6 py-3">Clicks</th><th class="px-6 py-3">Orders</th><th class="px-6 py-3">Rate</th><th class="px-6 py-3">Commission</th><th class="px-6 py-3">Status</th><th class="px-6 py-3 text-right">Action</th></tr></thead>
                            <tbody>
                                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700"><td class="px-6 py-4"><div class="font-medium text-gray-900 dark:text-white">TechReview BD</div><div class="text-xs text-gray-500 dark:text-gray-400">YouTube • ref=techrev</div></td><td class="px-6 py-4">12,480</td><td class="px-6 py-4 font-semibold">342</td><td class="px-6 py-4">8%</td><td class="px-6 py-4 font-bold text-green-600 dark:text-green-400">$1,280.00</td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Active</span></td><td class="px-6 py-4 text-right whitespace-nowrap"><button type="button" class="text-gray-500 hover:text-blue-600 mr-3"><i class="fa-solid fa-eye"></i></button><button type="button" class="text-gray-500 hover:text-green-600"><i class="fa-solid fa-money-bill-wave"></i></button></td></tr>
                                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700"><td class="px-6 py-4"><div class="font-medium text-gray-900 dark:text-white">StyleWithSadia</div><div class="text-xs text-gray-500 dark:text-gray-400">Instagram • ref=sadia</div></td><td class="px-6 py-4">8,120</td><td class="px-6 py-4 font-semibold">215</td><td class="px-6 py-4">7%</td><td class="px-6 py-4 font-bold text-green-600 dark:text-green-400">$840.00</td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Active</span></td><td class="px-6 py-4 text-right whitespace-nowrap"><button type="button" class="text-gray-500 hover:text-blue-600 mr-3"><i class="fa-solid fa-eye"></i></button><button type="button" class="text-gray-500 hover:text-green-600"><i class="fa-solid fa-money-bill-wave"></i></button></td></tr>
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700"><td class="px-6 py-4"><div class="font-medium text-gray-900 dark:text-white">GadgetBlog Daily</div><div class="text-xs text-gray-500 dark:text-gray-400">Blog • ref=gblog</div></td><td class="px-6 py-4">4,310</td><td class="px-6 py-4 font-semibold">96</td><td class="px-6 py-4">6%</td><td class="px-6 py-4 font-bold text-gray-700 dark:text-gray-300">$380.00</td><td class="px-6 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-1 rounded-full">Pending</span></td><td class="px-6 py-4 text-right whitespace-nowrap"><button type="button" class="text-gray-500 hover:text-green-600 mr-3"><i class="fa-solid fa-check"></i></button><button type="button" class="text-gray-500 hover:text-red-500"><i class="fa-solid fa-xmark"></i></button></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
