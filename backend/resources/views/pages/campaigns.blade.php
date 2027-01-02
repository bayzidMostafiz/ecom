@extends('layouts.admin')

@section('title', 'Campaigns')
@section('header', 'Campaigns')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Campaigns</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Plan seasonal sales, track ROI, and manage multi-channel promotions.</p>
                    </div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-bullhorn mr-2"></i> New Campaign</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Active Campaigns</h3><div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-bullhorn"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">6</p><p class="text-sm text-green-500 mt-2">3 ending this week</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Attributed Sales</h3><div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-dollar-sign"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$64,280</p><p class="text-sm text-green-500 mt-2">+28.4% lift</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Conversion Rate</h3><div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-chart-line"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">4.8%</p><p class="text-sm text-green-500 mt-2">+0.9% vs avg</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Ad Spend ROI</h3><div class="bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 rounded-lg p-2"><i class="fa-solid fa-rocket"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">4.2x</p><p class="text-sm text-green-500 mt-2">Healthy return</p></div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Campaign Performance</h3>
                        <div class="space-y-5">
                            <div class="p-4 rounded-xl border border-gray-100 dark:border-gray-700"><div class="flex flex-wrap items-center justify-between gap-2 mb-2"><div><p class="font-bold text-gray-800 dark:text-white">Winter Clearance 2027</p><p class="text-xs text-gray-500 dark:text-gray-400">Jan 01 – Jan 20 • Email + Banner + SMS</p></div><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Live</span></div><div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mb-1.5"><span>$32,400 / $40,000 goal</span><span class="font-semibold text-blue-600 dark:text-blue-400">81%</span></div><div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden"><div class="h-full bg-blue-500 rounded-full" style="width: 81%;"></div></div></div>
                            <div class="p-4 rounded-xl border border-gray-100 dark:border-gray-700"><div class="flex flex-wrap items-center justify-between gap-2 mb-2"><div><p class="font-bold text-gray-800 dark:text-white">New Year Tech Bundle</p><p class="text-xs text-gray-500 dark:text-gray-400">Dec 26 – Jan 10 • Push + Social</p></div><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Live</span></div><div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mb-1.5"><span>$21,880 / $30,000 goal</span><span class="font-semibold text-purple-600 dark:text-purple-400">73%</span></div><div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden"><div class="h-full bg-purple-500 rounded-full" style="width: 73%;"></div></div></div>
                            <div class="p-4 rounded-xl border border-gray-100 dark:border-gray-700"><div class="flex flex-wrap items-center justify-between gap-2 mb-2"><div><p class="font-bold text-gray-800 dark:text-white">Pohela Boishakh Preview</p><p class="text-xs text-gray-500 dark:text-gray-400">Starts Feb 01 • Scheduled</p></div><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Scheduled</span></div><div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mb-1.5"><span>Budget: $2,500</span><span>Target: $50,000</span></div><div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden"><div class="h-full bg-yellow-500 rounded-full" style="width: 10%;"></div></div></div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Launch Campaign</h3>
                        <div class="space-y-4">
                            <input type="text" placeholder="Campaign name" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                            <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"><option>All Channels</option><option>Email + Push</option><option>SMS Only</option><option>On-Site Banner</option></select>
                            <div class="grid grid-cols-2 gap-3"><input type="date" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-sm"><input type="number" placeholder="Budget $" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-sm"></div>
                            <textarea rows="3" placeholder="Goal & offer details..." class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"></textarea>
                            <button type="button" class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">Create Campaign</button>
                        </div>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
