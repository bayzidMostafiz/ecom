@extends('layouts.admin')

@section('title', 'Stock Alerts')
@section('header', 'Stock Alerts')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Stock Alerts</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Monitor low-stock and out-of-stock SKUs before you lose sales.</p>
                    </div>
                    <a href="/purchases" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-cart-plus mr-2"></i> Create Reorder PO</a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Out of Stock</h3><div class="bg-red-100 dark:bg-red-900/40 text-red-600 dark:text-red-400 rounded-lg p-2"><i class="fa-solid fa-box-open"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">9</p><p class="text-sm text-red-500 mt-2">Urgent restock needed</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Critical Low</h3><div class="bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 rounded-lg p-2"><i class="fa-solid fa-triangle-exclamation"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">12</p><p class="text-sm text-orange-500 mt-2">Under 10 units left</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Reorder Soon</h3><div class="bg-yellow-100 dark:bg-yellow-900/40 text-yellow-600 dark:text-yellow-400 rounded-lg p-2"><i class="fa-solid fa-bell"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">22</p><p class="text-sm text-yellow-500 mt-2">Below threshold</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Alert Threshold</h3><div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-sliders"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">15</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Default min units</p></div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Active Low-Stock Alerts</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600"><tr><th class="px-4 py-3">Product / SKU</th><th class="px-4 py-3">Supplier</th><th class="px-4 py-3">In Stock</th><th class="px-4 py-3">Min Level</th><th class="px-4 py-3">Severity</th><th class="px-4 py-3 text-right">Action</th></tr></thead>
                                <tbody>
                                    <tr class="border-b dark:border-gray-700"><td class="px-4 py-4 font-medium text-gray-900 dark:text-white">Hydrating Face Serum<div class="text-xs text-gray-400">HFS-30ML</div></td><td class="px-4 py-4">Aura Labs</td><td class="px-4 py-4 font-bold text-red-500">0</td><td class="px-4 py-4">15</td><td class="px-4 py-4"><span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Out of Stock</span></td><td class="px-4 py-4 text-right"><a href="/purchases" class="text-xs font-medium bg-blue-600 text-white px-2.5 py-1 rounded hover:bg-blue-700">Reorder</a></td></tr>
                                    <tr class="border-b dark:border-gray-700"><td class="px-4 py-4 font-medium text-gray-900 dark:text-white">Smart Fitness Watch<div class="text-xs text-gray-400">SFW-GRN-42</div></td><td class="px-4 py-4">TechDist BD</td><td class="px-4 py-4 font-bold text-orange-500">9</td><td class="px-4 py-4">20</td><td class="px-4 py-4"><span class="bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Critical</span></td><td class="px-4 py-4 text-right"><a href="/purchases" class="text-xs font-medium bg-blue-600 text-white px-2.5 py-1 rounded hover:bg-blue-700">Reorder</a></td></tr>
                                    <tr><td class="px-4 py-4 font-medium text-gray-900 dark:text-white">Ceramic Coffee Set<div class="text-xs text-gray-400">CCS-BLU-6PC</div></td><td class="px-4 py-4">ClayCraft Co</td><td class="px-4 py-4 font-bold text-yellow-500">18</td><td class="px-4 py-4">25</td><td class="px-4 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Low Stock</span></td><td class="px-4 py-4 text-right"><a href="/purchases" class="text-xs font-medium bg-blue-600 text-white px-2.5 py-1 rounded hover:bg-blue-700">Reorder</a></td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Alert Rules</h3>
                        <div class="space-y-4">
                            <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Default Low-Stock Level</label><input type="number" value="15" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-sm"></div>
                            <div class="flex items-center justify-between"><span class="text-sm font-medium text-gray-700 dark:text-gray-200">Email alert on low stock</span><label class="relative inline-flex items-center cursor-pointer"><input type="checkbox" class="sr-only peer" checked><div class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div></label></div>
                            <div class="flex items-center justify-between"><span class="text-sm font-medium text-gray-700 dark:text-gray-200">Auto-hide out-of-stock</span><label class="relative inline-flex items-center cursor-pointer"><input type="checkbox" class="sr-only peer"><div class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div></label></div>
                            <button type="button" class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">Save Alert Rules</button>
                        </div>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
