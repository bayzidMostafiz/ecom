@extends('layouts.admin')

@section('title', 'Customer Groups')
@section('header', 'Customer Groups')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <!-- Header & Actions -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Customer Groups</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Segment shoppers into VIP, wholesale, or custom tiers with automated perks.</p>
                    </div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium self-start lg:self-auto">
                        <i class="fa-solid fa-plus mr-2"></i> New Group
                    </button>
                </div>

                <!-- Stat Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Groups</h3><div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-layer-group"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">4</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">All segments active</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">VIP Members</h3><div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-crown"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">312</p><p class="text-sm text-green-500 mt-2"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +24 this month</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Wholesale Buyers</h3><div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-store"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">86</p><p class="text-sm text-green-500 mt-2">38% revenue share</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Active Discounts</h3><div class="bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 rounded-lg p-2"><i class="fa-solid fa-percent"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">3</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Up to 15% tier discount</p></div>
                </div>

                <!-- Group Cards & Create Form -->
                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
                    <div class="xl:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                            <div class="flex items-center justify-between mb-3"><span class="bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-300 text-xs font-medium px-2.5 py-1 rounded">VIP Members</span><span class="text-xs font-semibold text-green-600 dark:text-green-400">10% Off + Free Ship</span></div>
                            <p class="text-2xl font-bold text-gray-800 dark:text-white">312 <span class="text-sm font-normal text-gray-500 dark:text-gray-400">customers</span></p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Auto-assigned above $1,000 lifetime spend</p>
                            <div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden mt-4"><div class="h-full bg-purple-500 rounded-full" style="width: 72%;"></div></div>
                        </div>
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                            <div class="flex items-center justify-between mb-3"><span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 text-xs font-medium px-2.5 py-1 rounded">Wholesale</span><span class="text-xs font-semibold text-green-600 dark:text-green-400">15% Bulk Off</span></div>
                            <p class="text-2xl font-bold text-gray-800 dark:text-white">86 <span class="text-sm font-normal text-gray-500 dark:text-gray-400">customers</span></p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Manual approval for B2B reseller accounts</p>
                            <div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden mt-4"><div class="h-full bg-blue-500 rounded-full" style="width: 58%;"></div></div>
                        </div>
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                            <div class="flex items-center justify-between mb-3"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded">Regular Shoppers</span><span class="text-xs font-semibold text-gray-500 dark:text-gray-400">Standard Price</span></div>
                            <p class="text-2xl font-bold text-gray-800 dark:text-white">3,564 <span class="text-sm font-normal text-gray-500 dark:text-gray-400">customers</span></p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Default tier for verified returning buyers</p>
                            <div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden mt-4"><div class="h-full bg-green-500 rounded-full" style="width: 85%;"></div></div>
                        </div>
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                            <div class="flex items-center justify-between mb-3"><span class="bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-300 text-xs font-medium px-2.5 py-1 rounded">New Signups</span><span class="text-xs font-semibold text-orange-500">5% Welcome</span></div>
                            <p class="text-2xl font-bold text-gray-800 dark:text-white">248 <span class="text-sm font-normal text-gray-500 dark:text-gray-400">customers</span></p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Joined within the last 30 days</p>
                            <div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden mt-4"><div class="h-full bg-orange-500 rounded-full" style="width: 34%;"></div></div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Create New Group</h3>
                        <div class="space-y-4">
                            <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Group Name</label><input type="text" placeholder="e.g. Gold Members" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"></div>
                            <div class="grid grid-cols-2 gap-3">
                                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Discount %</label><input type="number" placeholder="0" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"></div>
                                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Min Spend ($)</label><input type="number" placeholder="500" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"></div>
                            </div>
                            <div class="flex items-center justify-between pt-1">
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-200">Auto-assign eligible users</span>
                                <label class="relative inline-flex items-center cursor-pointer"><input type="checkbox" class="sr-only peer" checked><div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div></label>
                            </div>
                            <button type="button" class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">Create Group</button>
                        </div>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
