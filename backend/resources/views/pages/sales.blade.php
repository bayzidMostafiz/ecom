@extends('layouts.admin')

@section('title', 'Sales Analytics')
@section('header', 'Sales Analytics')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                
                <!-- Header & Filters -->
                <div class="flex flex-col md:flex-row md:items-center justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Sales Overview</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Analyze your store's sales performance and revenue.</p>
                    </div>
                    <div class="flex space-x-3 mt-4 md:mt-0">
                        <select class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm font-medium">
                            <option>Last 7 Days</option>
                            <option selected>Last 30 Days</option>
                            <option>This Month</option>
                            <option>Last Year</option>
                        </select>
                        <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center text-sm font-medium">
                            <i class="fa-solid fa-download mr-2"></i> Export Report
                        </button>
                    </div>
                </div>

                <!-- Stat Cards (Sales Focused) -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Gross Revenue</h3>
                            <div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-wallet"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$45,231.89</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +12.5% <span class="text-gray-400 ml-1">from last month</span></p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Net Profit</h3>
                            <div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-sack-dollar"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$12,450.00</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +8.2% <span class="text-gray-400 ml-1">from last month</span></p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Orders</h3>
                            <div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-cart-flatbed"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">842</p>
                        <p class="text-sm text-red-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-down mr-1"></i> -2.4% <span class="text-gray-400 ml-1">from last month</span></p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Avg. Order Value</h3>
                            <div class="bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 rounded-lg p-2"><i class="fa-solid fa-receipt"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$53.71</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +4.1% <span class="text-gray-400 ml-1">from last month</span></p>
                    </div>
                </div>

                <!-- CSS Bar Chart (Mockup) -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 mb-6 transition-colors duration-300">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">Revenue Trend</h3>
                        <span class="text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300 px-2 py-1 rounded">Weekly</span>
                    </div>
                    
                    <!-- Chart Canvas Area -->
                    <div class="h-64 flex items-end justify-between space-x-2 sm:space-x-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                        
                        <div class="w-full bg-blue-50 dark:bg-gray-700 rounded-t-sm relative group h-full flex items-end justify-center">
                            <div class="w-full bg-blue-400 hover:bg-blue-500 rounded-t-sm transition-all duration-300 mx-1 md:mx-4" style="height: 30%;"></div>
                            <span class="absolute top-1/2 transform -translate-y-1/2 opacity-0 group-hover:opacity-100 bg-gray-800 text-white text-xs px-2 py-1 rounded transition-opacity">$1,200</span>
                        </div>
                        <div class="w-full bg-blue-50 dark:bg-gray-700 rounded-t-sm relative group h-full flex items-end justify-center">
                            <div class="w-full bg-blue-400 hover:bg-blue-500 rounded-t-sm transition-all duration-300 mx-1 md:mx-4" style="height: 50%;"></div>
                            <span class="absolute top-1/2 transform -translate-y-1/2 opacity-0 group-hover:opacity-100 bg-gray-800 text-white text-xs px-2 py-1 rounded transition-opacity">$2,450</span>
                        </div>
                        <div class="w-full bg-blue-50 dark:bg-gray-700 rounded-t-sm relative group h-full flex items-end justify-center">
                            <div class="w-full bg-blue-400 hover:bg-blue-500 rounded-t-sm transition-all duration-300 mx-1 md:mx-4" style="height: 40%;"></div>
                            <span class="absolute top-1/2 transform -translate-y-1/2 opacity-0 group-hover:opacity-100 bg-gray-800 text-white text-xs px-2 py-1 rounded transition-opacity">$1,800</span>
                        </div>
                        <div class="w-full bg-blue-50 dark:bg-gray-700 rounded-t-sm relative group h-full flex items-end justify-center">
                            <div class="w-full bg-blue-500 hover:bg-blue-600 rounded-t-sm transition-all duration-300 mx-1 md:mx-4" style="height: 80%;"></div>
                            <span class="absolute top-1/4 transform -translate-y-1/2 opacity-0 group-hover:opacity-100 bg-gray-800 text-white text-xs px-2 py-1 rounded transition-opacity">$4,200</span>
                        </div>
                        <div class="w-full bg-blue-50 dark:bg-gray-700 rounded-t-sm relative group h-full flex items-end justify-center">
                            <div class="w-full bg-blue-400 hover:bg-blue-500 rounded-t-sm transition-all duration-300 mx-1 md:mx-4" style="height: 60%;"></div>
                            <span class="absolute top-1/3 transform -translate-y-1/2 opacity-0 group-hover:opacity-100 bg-gray-800 text-white text-xs px-2 py-1 rounded transition-opacity">$3,100</span>
                        </div>
                        <div class="w-full bg-blue-50 dark:bg-gray-700 rounded-t-sm relative group h-full flex items-end justify-center">
                            <div class="w-full bg-blue-400 hover:bg-blue-500 rounded-t-sm transition-all duration-300 mx-1 md:mx-4" style="height: 70%;"></div>
                            <span class="absolute top-1/3 transform -translate-y-1/2 opacity-0 group-hover:opacity-100 bg-gray-800 text-white text-xs px-2 py-1 rounded transition-opacity">$3,500</span>
                        </div>
                        <div class="w-full bg-blue-50 dark:bg-gray-700 rounded-t-sm relative group h-full flex items-end justify-center">
                            <div class="w-full bg-blue-400 hover:bg-blue-500 rounded-t-sm transition-all duration-300 mx-1 md:mx-4" style="height: 45%;"></div>
                            <span class="absolute top-1/2 transform -translate-y-1/2 opacity-0 group-hover:opacity-100 bg-gray-800 text-white text-xs px-2 py-1 rounded transition-opacity">$2,100</span>
                        </div>
                    </div>
                    <div class="flex justify-between text-sm font-medium text-gray-500 dark:text-gray-400 mt-3 px-2 md:px-8">
                        <span>Mon</span>
                        <span>Tue</span>
                        <span>Wed</span>
                        <span>Thu</span>
                        <span>Fri</span>
                        <span>Sat</span>
                        <span>Sun</span>
                    </div>
                </div>

                <!-- Recent Transactions Table -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">Recent Transactions</h3>
                        <a href="/orders" class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline">View All</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Transaction ID</th>
                                    <th scope="col" class="px-6 py-3">Date</th>
                                    <th scope="col" class="px-6 py-3">Customer</th>
                                    <th scope="col" class="px-6 py-3">Total Amount</th>
                                    <th scope="col" class="px-6 py-3">Payment Status</th>
                                    <th scope="col" class="px-6 py-3">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">TXN-84521</td>
                                    <td class="px-6 py-4">Oct 24, 2023</td>
                                    <td class="px-6 py-4">Shamim Rahman</td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$250.00</td>
                                    <td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Paid</span></td>
                                    <td class="px-6 py-4"><button class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400"><i class="fa-solid fa-file-invoice"></i></button></td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">TXN-84522</td>
                                    <td class="px-6 py-4">Oct 24, 2023</td>
                                    <td class="px-6 py-4">Anika Tabassum</td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$45.50</td>
                                    <td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Paid</span></td>
                                    <td class="px-6 py-4"><button class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400"><i class="fa-solid fa-file-invoice"></i></button></td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">TXN-84523</td>
                                    <td class="px-6 py-4">Oct 23, 2023</td>
                                    <td class="px-6 py-4">Tariqul Islam</td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$850.00</td>
                                    <td class="px-6 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-1 rounded-full">Pending</span></td>
                                    <td class="px-6 py-4"><button class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400"><i class="fa-solid fa-file-invoice"></i></button></td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">TXN-84524</td>
                                    <td class="px-6 py-4">Oct 23, 2023</td>
                                    <td class="px-6 py-4">Nusrat Jahan</td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$120.00</td>
                                    <td class="px-6 py-4"><span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300 text-xs font-medium px-2.5 py-1 rounded-full">Failed</span></td>
                                    <td class="px-6 py-4"><button class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400"><i class="fa-solid fa-file-invoice"></i></button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
