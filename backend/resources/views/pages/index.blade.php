@extends('layouts.admin')

@section('title', 'E-Commerce Admin Dashboard')
@section('header', 'Dashboard Overview')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <!-- Stat Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <!-- Total Sales Card -->
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 flex items-center justify-between transition-colors duration-300">
                        <div>
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Sales</h3>
                            <p class="text-2xl font-bold text-gray-800 dark:text-white mt-2">$24,500</p>
                        </div>
                        <div class="bg-blue-100 rounded-full w-12 h-12 flex items-center justify-center">
                            <i class="fa-solid fa-dollar-sign text-blue-500 text-xl"></i>
                        </div>
                    </div>
                    <!-- Total Orders Card -->
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 flex items-center justify-between transition-colors duration-300">
                        <div>
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Orders</h3>
                            <p class="text-2xl font-bold text-gray-800 dark:text-white mt-2">1,240</p>
                        </div>
                        <div class="bg-orange-100 rounded-full w-12 h-12 flex items-center justify-center">
                            <i class="fa-solid fa-bag-shopping text-orange-500 text-xl"></i>
                        </div>
                    </div>
                    <!-- Total Products Card -->
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 flex items-center justify-between transition-colors duration-300">
                        <div>
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Products</h3>
                            <p class="text-2xl font-bold text-gray-800 dark:text-white mt-2">845</p>
                        </div>
                        <div class="bg-green-100 rounded-full w-12 h-12 flex items-center justify-center">
                            <i class="fa-solid fa-box-open text-green-500 text-xl"></i>
                        </div>
                    </div>
                    <!-- Active Customers Card -->
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 flex items-center justify-between transition-colors duration-300">
                        <div>
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Active Customers</h3>
                            <p class="text-2xl font-bold text-gray-800 dark:text-white mt-2">4,210</p>
                        </div>
                        <div class="bg-purple-100 rounded-full w-12 h-12 flex items-center justify-center">
                            <i class="fa-solid fa-users text-purple-500 text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Orders Table -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Recent Orders</h3>
                        <a href="/recent-orders" class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline">View All</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Order ID</th>
                                    <th scope="col" class="px-6 py-3">Customer</th>
                                    <th scope="col" class="px-6 py-3">Amount</th>
                                    <th scope="col" class="px-6 py-3">Status</th>
                                    <th scope="col" class="px-6 py-3">Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700">
                                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 dark:text-white whitespace-nowrap">#12548</th>
                                    <td class="px-6 py-4">Jahid Hasan</td>
                                    <td class="px-6 py-4">$150.00</td>
                                    <td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium mr-2 px-2.5 py-0.5 rounded-full">Completed</span></td>
                                    <td class="px-6 py-4"><a href="/orders" class="font-medium text-blue-600 dark:text-blue-400 hover:underline">View</a></td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700">
                                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 dark:text-white whitespace-nowrap">#12549</th>
                                    <td class="px-6 py-4">Rina Akter</td>
                                    <td class="px-6 py-4">$85.50</td>
                                    <td class="px-6 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium mr-2 px-2.5 py-0.5 rounded-full">Pending</span></td>
                                    <td class="px-6 py-4"><a href="/orders" class="font-medium text-blue-600 dark:text-blue-400 hover:underline">View</a></td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700">
                                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 dark:text-white whitespace-nowrap">#12550</th>
                                    <td class="px-6 py-4">Asif Iqbal</td>
                                    <td class="px-6 py-4">$220.00</td>
                                    <td class="px-6 py-4"><span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 text-xs font-medium mr-2 px-2.5 py-0.5 rounded-full">Processing</span></td>
                                    <td class="px-6 py-4"><a href="/orders" class="font-medium text-blue-600 dark:text-blue-400 hover:underline">View</a></td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800">
                                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 dark:text-white whitespace-nowrap">#12551</th>
                                    <td class="px-6 py-4">Sumaiya Chowdhury</td>
                                    <td class="px-6 py-4">$55.00</td>
                                    <td class="px-6 py-4"><span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300 text-xs font-medium mr-2 px-2.5 py-0.5 rounded-full">Cancelled</span></td>
                                    <td class="px-6 py-4"><a href="/orders" class="font-medium text-blue-600 dark:text-blue-400 hover:underline">View</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Bottom Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
                    <!-- Top Selling Products -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-white">Top Selling Products</h3>
                        <ul class="space-y-4">
                            <li class="flex items-center space-x-4"><div class="w-12 h-12 rounded-lg bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0"><i class="fa-solid fa-shirt text-lg"></i></div><div class="flex-1"><p class="font-medium text-gray-800 dark:text-gray-200">Premium T-Shirt</p><p class="text-sm text-gray-500 dark:text-gray-400">250 Sales</p></div><p class="font-semibold text-gray-700 dark:text-gray-300">$25.00</p></li>
                            <li class="flex items-center space-x-4"><div class="w-12 h-12 rounded-lg bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 flex items-center justify-center shrink-0"><i class="fa-solid fa-clock text-lg"></i></div><div class="flex-1"><p class="font-medium text-gray-800 dark:text-gray-200">Smart Watch</p><p class="text-sm text-gray-500 dark:text-gray-400">180 Sales</p></div><p class="font-semibold text-gray-700 dark:text-gray-300">$120.00</p></li>
                            <li class="flex items-center space-x-4"><div class="w-12 h-12 rounded-lg bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0"><i class="fa-solid fa-headphones text-lg"></i></div><div class="flex-1"><p class="font-medium text-gray-800 dark:text-gray-200">Wireless Earbuds</p><p class="text-sm text-gray-500 dark:text-gray-400">155 Sales</p></div><p class="font-semibold text-gray-700 dark:text-gray-300">$45.00</p></li>
                        </ul>
                    </div>

                    <!-- Top Customers -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-white">Top Customers</h3>
                        <ul class="space-y-4">
                            <li class="flex items-center space-x-4"><div class="w-10 h-10 rounded-full bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">KA</div><div class="flex-1"><p class="font-medium text-gray-800 dark:text-gray-200">Karim Ahmed</p><p class="text-sm text-gray-500 dark:text-gray-400">karim@example.com</p></div><p class="font-semibold text-green-600 dark:text-green-400">$2,500</p></li>
                            <li class="flex items-center space-x-4"><div class="w-10 h-10 rounded-full bg-pink-600 text-white text-sm font-bold flex items-center justify-center shrink-0">FK</div><div class="flex-1"><p class="font-medium text-gray-800 dark:text-gray-200">Farah Khan</p><p class="text-sm text-gray-500 dark:text-gray-400">farah@example.com</p></div><p class="font-semibold text-green-600 dark:text-green-400">$1,850</p></li>
                            <li class="flex items-center space-x-4"><div class="w-10 h-10 rounded-full bg-emerald-600 text-white text-sm font-bold flex items-center justify-center shrink-0">NR</div><div class="flex-1"><p class="font-medium text-gray-800 dark:text-gray-200">Nabil Rahman</p><p class="text-sm text-gray-500 dark:text-gray-400">nabil@example.com</p></div><p class="font-semibold text-green-600 dark:text-green-400">$1,520</p></li>
                        </ul>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
