@extends('layouts.admin')

@section('title', 'Revenue Reports')
@section('header', 'Revenue Reports')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                
                <!-- Header & Filters -->
                <div class="flex flex-col md:flex-row md:items-center justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Revenue Overview</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Detailed breakdown of your store's revenue streams.</p>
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

                <!-- Revenue Stat Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Revenue</h3>
                            <div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-money-bill-wave"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$45,231.89</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +12.5% <span class="text-gray-400 ml-1">from last month</span></p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Monthly Recurring Revenue (MRR)</h3>
                            <div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-arrows-rotate"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$5,120.00</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +8.2% <span class="text-gray-400 ml-1">from last month</span></p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Average Revenue Per User (ARPU)</h3>
                            <div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-user-tag"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$53.71</p>
                        <p class="text-sm text-red-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-down mr-1"></i> -2.4% <span class="text-gray-400 ml-1">from last month</span></p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Revenue Growth</h3>
                            <div class="bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 rounded-lg p-2"><i class="fa-solid fa-chart-line-up"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">+10.5%</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +4.1% <span class="text-gray-400 ml-1">from last quarter</span></p>
                    </div>
                </div>

                <!-- Revenue Trend Line Chart (Mockup) -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 mb-6 transition-colors duration-300">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">Revenue Over Time</h3>
                        <span class="text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300 px-2 py-1 rounded">Last 12 Months</span>
                    </div>
                    
                    <!-- Chart Canvas Area (Simple Line Chart Mockup) -->
                    <div class="h-64 relative">
                        <div class="absolute inset-0 flex flex-col justify-between py-2 text-xs text-gray-400 dark:text-gray-500">
                            <span>$50k</span>
                            <span>$40k</span>
                            <span>$30k</span>
                            <span>$20k</span>
                            <span>$10k</span>
                            <span>$0</span>
                        </div>
                        <div class="absolute inset-0 flex items-end justify-between px-8 pb-2">
                            <!-- Example line segments (simplified for CSS mockup) -->
                            <div class="absolute bottom-0 left-0 right-0 h-px bg-gray-200 dark:bg-gray-700"></div>
                            <div class="absolute bottom-0 left-0 w-full h-full">
                                <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                                    <polyline fill="none" stroke="#3B82F6" stroke-width="2" points="0,80 10,60 20,75 30,50 40,65 50,40 60,55 70,30 80,45 90,20 100,35" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-between text-sm font-medium text-gray-500 dark:text-gray-400 mt-3 px-2 md:px-8">
                        <span>Jan</span>
                        <span>Feb</span>
                        <span>Mar</span>
                        <span>Apr</span>
                        <span>May</span>
                        <span>Jun</span>
                        <span>Jul</span>
                        <span>Aug</span>
                        <span>Sep</span>
                        <span>Oct</span>
                        <span>Nov</span>
                        <span>Dec</span>
                    </div>
                </div>

                <!-- Revenue Breakdown Table -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">Monthly Revenue Breakdown</h3>
                        <a href="/profit-loss" class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline">View Full Report</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Month</th>
                                    <th scope="col" class="px-6 py-3">Gross Revenue</th>
                                    <th scope="col" class="px-6 py-3">Net Profit</th>
                                    <th scope="col" class="px-6 py-3">Orders</th>
                                    <th scope="col" class="px-6 py-3">Growth (%)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">October 2023</td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$15,200.00</td>
                                    <td class="px-6 py-4">$4,500.00</td>
                                    <td class="px-6 py-4">320</td>
                                    <td class="px-6 py-4 text-green-500">+5.2%</td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">September 2023</td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$14,500.00</td>
                                    <td class="px-6 py-4">$4,200.00</td>
                                    <td class="px-6 py-4">300</td>
                                    <td class="px-6 py-4 text-green-500">+3.1%</td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">August 2023</td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$14,000.00</td>
                                    <td class="px-6 py-4">$4,000.00</td>
                                    <td class="px-6 py-4">290</td>
                                    <td class="px-6 py-4 text-red-500">-1.5%</td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">July 2023</td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$14,200.00</td>
                                    <td class="px-6 py-4">$4,100.00</td>
                                    <td class="px-6 py-4">310</td>
                                    <td class="px-6 py-4 text-green-500">+2.8%</td>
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
