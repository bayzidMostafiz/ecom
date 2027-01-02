@extends('layouts.admin')

@section('title', 'Suppliers')
@section('header', 'Suppliers')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Suppliers</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage wholesale suppliers, lead times, contacts, and open balances.</p>
                    </div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-plus mr-2"></i> Add Supplier</button>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Supplier Directory</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600"><tr><th class="px-4 py-3">Supplier</th><th class="px-4 py-3">Category</th><th class="px-4 py-3">Lead Time</th><th class="px-4 py-3">Orders</th><th class="px-4 py-3">Status</th></tr></thead>
                                <tbody>
                                    <tr class="border-b dark:border-gray-700"><td class="px-4 py-4"><div class="font-medium text-gray-900 dark:text-white">TechDist BD</div><div class="text-xs text-gray-400">orders@techdist.com</div></td><td class="px-4 py-4">Electronics</td><td class="px-4 py-4">4 days</td><td class="px-4 py-4 font-semibold">32</td><td class="px-4 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span></td></tr>
                                    <tr class="border-b dark:border-gray-700"><td class="px-4 py-4"><div class="font-medium text-gray-900 dark:text-white">Aura Labs</div><div class="text-xs text-gray-400">supply@auralabs.bd</div></td><td class="px-4 py-4">Skincare</td><td class="px-4 py-4">6 days</td><td class="px-4 py-4 font-semibold">19</td><td class="px-4 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span></td></tr>
                                    <tr><td class="px-4 py-4"><div class="font-medium text-gray-900 dark:text-white">ClayCraft Co</div><div class="text-xs text-gray-400">hello@claycraft.com</div></td><td class="px-4 py-4">Home & Living</td><td class="px-4 py-4">5 days</td><td class="px-4 py-4 font-semibold">14</td><td class="px-4 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span></td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Add Supplier</h3>
                        <div class="space-y-4">
                            <input type="text" placeholder="Company name" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-sm">
                            <input type="email" placeholder="Contact email" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-sm">
                            <div class="grid grid-cols-2 gap-3"><input type="text" placeholder="Phone" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-sm"><input type="text" placeholder="Lead time" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-sm"></div>
                            <button type="button" class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">Save Supplier</button>
                        </div>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
