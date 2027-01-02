@extends('layouts.admin')

@section('title', 'Vendor Commissions')
@section('header', 'Vendor Commissions')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <!-- Header & Actions -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Vendor Commissions</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Configure marketplace commission tiers, category rates, and earnings.</p>
                    </div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-plus mr-2"></i> Add Commission Rule</button>
                </div>

                <!-- Stat Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Commission Earned</h3><div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-coins"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$18,420</p><p class="text-sm text-green-500 mt-2">+14.2% this month</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Default Rate</h3><div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-percent"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">10%</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Global standard</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Custom Tier Vendors</h3><div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-user-gear"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">19</p><p class="text-sm text-purple-500 mt-2">Special contracts</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Pending Settlement</h3><div class="bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 rounded-lg p-2"><i class="fa-solid fa-scale-balanced"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$3,180</p><p class="text-sm text-orange-500 mt-2">Auto-clears Monday</p></div>
                </div>

                <!-- Category Rates & Rule Builder -->
                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
                    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Category Commission Rates</h3>
                        <div class="space-y-4">
                            <div><div class="flex justify-between text-sm mb-1.5"><span class="font-medium text-gray-700 dark:text-gray-200">Electronics</span><span class="font-semibold text-blue-600 dark:text-blue-400">8%</span></div><div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden"><div class="h-full bg-blue-500 rounded-full" style="width: 53%;"></div></div></div>
                            <div><div class="flex justify-between text-sm mb-1.5"><span class="font-medium text-gray-700 dark:text-gray-200">Fashion & Apparel</span><span class="font-semibold text-purple-600 dark:text-purple-400">10%</span></div><div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden"><div class="h-full bg-purple-500 rounded-full" style="width: 67%;"></div></div></div>
                            <div><div class="flex justify-between text-sm mb-1.5"><span class="font-medium text-gray-700 dark:text-gray-200">Home & Living</span><span class="font-semibold text-green-600 dark:text-green-400">12%</span></div><div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden"><div class="h-full bg-green-500 rounded-full" style="width: 80%;"></div></div></div>
                            <div><div class="flex justify-between text-sm mb-1.5"><span class="font-medium text-gray-700 dark:text-gray-200">Beauty & Skincare</span><span class="font-semibold text-orange-500">15%</span></div><div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden"><div class="h-full bg-orange-500 rounded-full" style="width: 100%;"></div></div></div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Set Commission Rule</h3>
                        <div class="space-y-4">
                            <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Apply To</label><select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"><option selected>Specific Category</option><option>Specific Vendor</option><option>Global Default</option></select></div>
                            <div class="grid grid-cols-2 gap-3">
                                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Rate (%)</label><input type="number" value="10" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"></div>
                                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Fixed Fee ($)</label><input type="number" value="0" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"></div>
                            </div>
                            <div class="flex items-center justify-between pt-1"><span class="text-sm font-medium text-gray-700 dark:text-gray-200">Rule Active</span><label class="relative inline-flex items-center cursor-pointer"><input type="checkbox" class="sr-only peer" checked><div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div></label></div>
                            <button type="button" class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">Save Rule</button>
                        </div>
                    </div>
                </div>

                <!-- Ledger Table -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Commission Ledger</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                <tr><th class="px-6 py-3">Vendor</th><th class="px-6 py-3">Sales Volume</th><th class="px-6 py-3">Rate</th><th class="px-6 py-3">Commission Earned</th><th class="px-6 py-3">Vendor Net</th><th class="px-6 py-3">Status</th></tr>
                            </thead>
                            <tbody>
                                <tr class="border-b dark:border-gray-700"><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">TechZone BD</td><td class="px-6 py-4">$48,500.00</td><td class="px-6 py-4">8%</td><td class="px-6 py-4 font-bold text-green-600 dark:text-green-400">$3,880.00</td><td class="px-6 py-4 font-semibold text-gray-800 dark:text-gray-200">$44,620.00</td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Settled</span></td></tr>
                                <tr class="border-b dark:border-gray-700"><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Fashion Hub</td><td class="px-6 py-4">$36,240.00</td><td class="px-6 py-4">10%</td><td class="px-6 py-4 font-bold text-green-600 dark:text-green-400">$3,624.00</td><td class="px-6 py-4 font-semibold text-gray-800 dark:text-gray-200">$32,616.00</td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Settled</span></td></tr>
                                <tr><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">HomeCraft Studio</td><td class="px-6 py-4">$21,800.00</td><td class="px-6 py-4">12%</td><td class="px-6 py-4 font-bold text-green-600 dark:text-green-400">$2,616.00</td><td class="px-6 py-4 font-semibold text-gray-800 dark:text-gray-200">$19,184.00</td><td class="px-6 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-1 rounded-full">Pending</span></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
