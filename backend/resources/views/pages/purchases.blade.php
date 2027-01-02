@extends('layouts.admin')

@section('title', 'Purchase Orders')
@section('header', 'Purchase Orders')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Purchase Orders</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Create supplier POs, track incoming shipments, and receive stock.</p>
                    </div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-plus mr-2"></i> New Purchase Order</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total POs</h3><div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-file-invoice"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">86</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">This quarter</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">In Transit</h3><div class="bg-yellow-100 dark:bg-yellow-900/40 text-yellow-600 dark:text-yellow-400 rounded-lg p-2"><i class="fa-solid fa-truck-fast"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">6</p><p class="text-sm text-yellow-500 mt-2">1,420 units incoming</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Received</h3><div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-circle-check"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">74</p><p class="text-sm text-green-500 mt-2">Stock synced</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Purchase Spend</h3><div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-sack-dollar"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$94,200</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Last 90 days</p></div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Purchase Order Log</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600"><tr><th class="px-6 py-3">PO ID</th><th class="px-6 py-3">Supplier</th><th class="px-6 py-3">Units</th><th class="px-6 py-3">Total Cost</th><th class="px-6 py-3">Expected</th><th class="px-6 py-3">Status</th><th class="px-6 py-3 text-right">Action</th></tr></thead>
                            <tbody>
                                <tr class="border-b dark:border-gray-700"><td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-400">#PO-5104</td><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">TechDist BD</td><td class="px-6 py-4">300</td><td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$12,400</td><td class="px-6 py-4">Jan 05, 2027</td><td class="px-6 py-4"><span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 text-xs font-medium px-2.5 py-1 rounded-full">In Transit</span></td><td class="px-6 py-4 text-right"><button type="button" class="text-xs font-medium bg-green-600 text-white px-2.5 py-1 rounded hover:bg-green-700">Receive</button></td></tr>
                                <tr class="border-b dark:border-gray-700"><td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-400">#PO-5103</td><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Aura Labs</td><td class="px-6 py-4">500</td><td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$6,200</td><td class="px-6 py-4">Jan 08, 2027</td><td class="px-6 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-1 rounded-full">Ordered</span></td><td class="px-6 py-4 text-right"><button type="button" class="text-gray-500 hover:text-blue-600"><i class="fa-solid fa-eye"></i></button></td></tr>
                                <tr><td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-400">#PO-5102</td><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">ClayCraft Co</td><td class="px-6 py-4">240</td><td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$4,800</td><td class="px-6 py-4">Dec 28, 2026</td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Received</span></td><td class="px-6 py-4 text-right"><button type="button" class="text-gray-500 hover:text-blue-600"><i class="fa-solid fa-receipt"></i></button></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
