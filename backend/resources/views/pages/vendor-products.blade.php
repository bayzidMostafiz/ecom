@extends('layouts.admin')

@section('title', 'Vendor Products')
@section('header', 'Vendor Products')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <!-- Header & Actions -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Vendor Products</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Review and approve products submitted by marketplace vendors.</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <select class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm font-medium"><option selected>All Vendors</option><option>TechZone BD</option><option>Fashion Hub</option><option>HomeCraft Studio</option></select>
                        <select class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm font-medium"><option selected>All Status</option><option>Approved</option><option>Pending</option><option>Rejected</option></select>
                    </div>
                </div>

                <!-- Stat Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Vendor Listings</h3><div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-boxes-stacked"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">1,840</p><p class="text-sm text-green-500 mt-2">+112 this week</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Live & Approved</h3><div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-circle-check"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">1,765</p><p class="text-sm text-green-500 mt-2">95.9% live</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Pending Approval</h3><div class="bg-yellow-100 dark:bg-yellow-900/40 text-yellow-600 dark:text-yellow-400 rounded-lg p-2"><i class="fa-solid fa-clock"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">58</p><p class="text-sm text-yellow-500 mt-2">Needs review</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Flagged Items</h3><div class="bg-red-100 dark:bg-red-900/40 text-red-600 dark:text-red-400 rounded-lg p-2"><i class="fa-solid fa-flag"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">17</p><p class="text-sm text-red-500 mt-2">Policy check</p></div>
                </div>

                <!-- Vendor Products Table -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Submitted Products</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                <tr><th class="px-6 py-3">Product</th><th class="px-6 py-3">Vendor</th><th class="px-6 py-3">Category</th><th class="px-6 py-3">Price</th><th class="px-6 py-3">Stock</th><th class="px-6 py-3">Status</th><th class="px-6 py-3 text-right">Action</th></tr>
                            </thead>
                            <tbody>
                                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700"><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Mechanical Keyboard RGB</td><td class="px-6 py-4">TechZone BD</td><td class="px-6 py-4">Electronics</td><td class="px-6 py-4 font-semibold text-gray-800 dark:text-gray-200">$68.00</td><td class="px-6 py-4">45</td><td class="px-6 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-1 rounded-full">Pending</span></td><td class="px-6 py-4 text-right whitespace-nowrap"><button type="button" title="Approve" class="text-gray-500 hover:text-green-600 mr-3"><i class="fa-solid fa-check"></i></button><button type="button" title="Reject" class="text-gray-500 hover:text-red-500"><i class="fa-solid fa-xmark"></i></button></td></tr>
                                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700"><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Linen Summer Shirt</td><td class="px-6 py-4">Fashion Hub</td><td class="px-6 py-4">Fashion</td><td class="px-6 py-4 font-semibold text-gray-800 dark:text-gray-200">$29.00</td><td class="px-6 py-4">120</td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Approved</span></td><td class="px-6 py-4 text-right whitespace-nowrap"><button type="button" title="View" class="text-gray-500 hover:text-blue-600 mr-3"><i class="fa-solid fa-eye"></i></button><button type="button" title="Edit" class="text-gray-500 hover:text-green-600"><i class="fa-solid fa-pen-to-square"></i></button></td></tr>
                                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700"><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Handmade Bamboo Lamp</td><td class="px-6 py-4">HomeCraft Studio</td><td class="px-6 py-4">Home & Living</td><td class="px-6 py-4 font-semibold text-gray-800 dark:text-gray-200">$42.00</td><td class="px-6 py-4">34</td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Approved</span></td><td class="px-6 py-4 text-right whitespace-nowrap"><button type="button" title="View" class="text-gray-500 hover:text-blue-600 mr-3"><i class="fa-solid fa-eye"></i></button><button type="button" title="Edit" class="text-gray-500 hover:text-green-600"><i class="fa-solid fa-pen-to-square"></i></button></td></tr>
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700"><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Unbranded Glow Cream</td><td class="px-6 py-4">Beauty Glow</td><td class="px-6 py-4">Skincare</td><td class="px-6 py-4 font-semibold text-gray-800 dark:text-gray-200">$15.00</td><td class="px-6 py-4">88</td><td class="px-6 py-4"><span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300 text-xs font-medium px-2.5 py-1 rounded-full">Flagged</span></td><td class="px-6 py-4 text-right whitespace-nowrap"><button type="button" title="Review" class="text-gray-500 hover:text-blue-600 mr-3"><i class="fa-solid fa-eye"></i></button><button type="button" title="Remove" class="text-gray-500 hover:text-red-500"><i class="fa-solid fa-trash"></i></button></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
