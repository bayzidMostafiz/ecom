@extends('layouts.admin')

@section('title', 'Referrals')
@section('header', 'Referrals')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Referrals</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Reward customers who invite friends and track word-of-mouth sales.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Referrals</h3><div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-user-group"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">842</p><p class="text-sm text-green-500 mt-2">+64 this month</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Converted Buyers</h3><div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-user-check"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">418</p><p class="text-sm text-green-500 mt-2">49.6% conversion</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Rewards Paid</h3><div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-gift"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$2,090</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">$5 per referral</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Revenue Earned</h3><div class="bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 rounded-lg p-2"><i class="fa-solid fa-sack-dollar"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$24,600</p><p class="text-sm text-green-500 mt-2">11.7x ROI</p></div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Top Referrers</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600"><tr><th class="px-4 py-3">Customer</th><th class="px-4 py-3">Referral Code</th><th class="px-4 py-3">Invites</th><th class="px-4 py-3">Orders</th><th class="px-4 py-3">Reward Earned</th></tr></thead>
                                <tbody>
                                    <tr class="border-b dark:border-gray-700"><td class="px-4 py-4 font-medium text-gray-900 dark:text-white">Karim Ahmed</td><td class="px-4 py-4 text-blue-600 dark:text-blue-400 font-semibold">KARIM5</td><td class="px-4 py-4">42</td><td class="px-4 py-4 font-semibold">28</td><td class="px-4 py-4 text-green-600 dark:text-green-400 font-bold">$140.00</td></tr>
                                    <tr class="border-b dark:border-gray-700"><td class="px-4 py-4 font-medium text-gray-900 dark:text-white">Farah Khan</td><td class="px-4 py-4 text-blue-600 dark:text-blue-400 font-semibold">FARAH5</td><td class="px-4 py-4">31</td><td class="px-4 py-4 font-semibold">19</td><td class="px-4 py-4 text-green-600 dark:text-green-400 font-bold">$95.00</td></tr>
                                    <tr><td class="px-4 py-4 font-medium text-gray-900 dark:text-white">Nabil Rahman</td><td class="px-4 py-4 text-blue-600 dark:text-blue-400 font-semibold">NABIL5</td><td class="px-4 py-4">24</td><td class="px-4 py-4 font-semibold">15</td><td class="px-4 py-4 text-green-600 dark:text-green-400 font-bold">$75.00</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Program Rules</h3>
                        <div class="space-y-4">
                            <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Referrer Reward ($)</label><input type="number" value="5" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-sm"></div>
                            <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Friend Welcome Discount ($)</label><input type="number" value="5" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-sm"></div>
                            <div class="flex items-center justify-between pt-1"><span class="text-sm font-medium text-gray-700 dark:text-gray-200">Program Active</span><label class="relative inline-flex items-center cursor-pointer"><input type="checkbox" class="sr-only peer" checked><div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div></label></div>
                            <button type="button" class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">Save Settings</button>
                        </div>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
