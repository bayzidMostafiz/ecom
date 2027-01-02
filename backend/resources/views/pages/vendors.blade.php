@extends('layouts.admin')

@section('title', 'All Vendors')
@section('header', 'All Vendors')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <!-- Header & Actions -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">All Vendors</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage marketplace sellers, store health, ratings, and commissions.</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="relative">
                            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                            <input type="text" placeholder="Search store or owner" class="w-full sm:w-56 pl-9 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                        </div>
                        <select class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm font-medium">
                            <option selected>All Status</option>
                            <option>Active</option>
                            <option>Pending</option>
                            <option>Suspended</option>
                        </select>
                        <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium">
                            <i class="fa-solid fa-store mr-2"></i> Add Vendor
                        </button>
                    </div>
                </div>

                <!-- Vendor Stat Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Vendors</h3><div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-store"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">142</p><p class="text-sm text-green-500 mt-2"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +9 this month</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Active Stores</h3><div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-circle-check"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">124</p><p class="text-sm text-green-500 mt-2">87.3% selling live</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Pending Requests</h3><div class="bg-yellow-100 dark:bg-yellow-900/40 text-yellow-600 dark:text-yellow-400 rounded-lg p-2"><i class="fa-solid fa-clock"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">12</p><p class="text-sm text-yellow-500 mt-2"><a href="/vendor-requests" class="hover:underline">Review queue →</a></p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Vendor Sales</h3><div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-sack-dollar"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$184,200</p><p class="text-sm text-green-500 mt-2"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +14.2% this month</p></div>
                </div>

                <!-- Vendor Directory Table -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-4">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">Vendor Directory</h3>
                        <a href="/import-export" class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline"><i class="fa-solid fa-download mr-1"></i> Export List</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                <tr><th class="px-6 py-3">Vendor Store</th><th class="px-6 py-3">Category</th><th class="px-6 py-3">Products</th><th class="px-6 py-3">Total Sales</th><th class="px-6 py-3">Rating</th><th class="px-6 py-3">Commission</th><th class="px-6 py-3">Status</th><th class="px-6 py-3 text-right">Action</th></tr>
                            </thead>
                            <tbody>
                                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700"><td class="px-6 py-4"><a href="/vendor-details?id=VND-2001" class="flex items-center gap-3 group"><span class="w-9 h-9 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center shrink-0">TZ</span><div><div class="font-medium text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400">TechZone BD</div><div class="text-xs text-gray-500 dark:text-gray-400">Rafiq Islam • techzone@ebazaar.com</div></div></a></td><td class="px-6 py-4">Electronics</td><td class="px-6 py-4 font-semibold text-gray-800 dark:text-gray-200">128</td><td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$48,500</td><td class="px-6 py-4 text-yellow-400 whitespace-nowrap"><i class="fa-solid fa-star"></i> 4.9</td><td class="px-6 py-4">8%</td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Active</span></td><td class="px-6 py-4 text-right whitespace-nowrap"><a href="/vendor-details?id=VND-2001" title="View Details" class="inline-block text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></a><button type="button" title="Edit" class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-pen-to-square"></i></button></td></tr>
                                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700"><td class="px-6 py-4"><a href="/vendor-details?id=VND-2002" class="flex items-center gap-3 group"><span class="w-9 h-9 rounded-full bg-purple-600 text-white text-xs font-bold flex items-center justify-center shrink-0">FH</span><div><div class="font-medium text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400">Fashion Hub</div><div class="text-xs text-gray-500 dark:text-gray-400">Nadia Sultana • fhub@ebazaar.com</div></div></a></td><td class="px-6 py-4">Fashion</td><td class="px-6 py-4 font-semibold text-gray-800 dark:text-gray-200">214</td><td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$36,240</td><td class="px-6 py-4 text-yellow-400 whitespace-nowrap"><i class="fa-solid fa-star"></i> 4.7</td><td class="px-6 py-4">10%</td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Active</span></td><td class="px-6 py-4 text-right whitespace-nowrap"><a href="/vendor-details?id=VND-2002" title="View Details" class="inline-block text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></a><button type="button" title="Edit" class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-pen-to-square"></i></button></td></tr>
                                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700"><td class="px-6 py-4"><a href="/vendor-details?id=VND-2003" class="flex items-center gap-3 group"><span class="w-9 h-9 rounded-full bg-emerald-600 text-white text-xs font-bold flex items-center justify-center shrink-0">HC</span><div><div class="font-medium text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400">HomeCraft Studio</div><div class="text-xs text-gray-500 dark:text-gray-400">Tanvir Hossain • hc@ebazaar.com</div></div></a></td><td class="px-6 py-4">Home & Living</td><td class="px-6 py-4 font-semibold text-gray-800 dark:text-gray-200">76</td><td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$21,800</td><td class="px-6 py-4 text-yellow-400 whitespace-nowrap"><i class="fa-solid fa-star"></i> 4.6</td><td class="px-6 py-4">12%</td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Active</span></td><td class="px-6 py-4 text-right whitespace-nowrap"><a href="/vendor-details?id=VND-2003" title="View Details" class="inline-block text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></a><button type="button" title="Edit" class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-pen-to-square"></i></button></td></tr>
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700"><td class="px-6 py-4"><a href="/vendor-details?id=VND-2004" class="flex items-center gap-3 group"><span class="w-9 h-9 rounded-full bg-orange-500 text-white text-xs font-bold flex items-center justify-center shrink-0">BG</span><div><div class="font-medium text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400">Beauty Glow</div><div class="text-xs text-gray-500 dark:text-gray-400">Sadia Rahman • glow@ebazaar.com</div></div></a></td><td class="px-6 py-4">Skincare</td><td class="px-6 py-4 font-semibold text-gray-800 dark:text-gray-200">42</td><td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$6,920</td><td class="px-6 py-4 text-yellow-400 whitespace-nowrap"><i class="fa-solid fa-star"></i> 3.9</td><td class="px-6 py-4">10%</td><td class="px-6 py-4"><span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300 text-xs font-medium px-2.5 py-1 rounded-full">Suspended</span></td><td class="px-6 py-4 text-right whitespace-nowrap"><a href="/vendor-details?id=VND-2004" title="View Details" class="inline-block text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></a><button type="button" title="Edit" class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-pen-to-square"></i></button></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
