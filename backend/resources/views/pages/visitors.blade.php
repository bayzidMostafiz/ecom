@extends('layouts.admin')

@section('title', 'Visitors')
@section('header', 'Visitors')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                
                <!-- Header & Filters -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Visitors</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Understand traffic quality, acquisition channels, and visitor behavior.</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="relative">
                            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                            <input type="text" placeholder="Search sessions" class="w-full sm:w-56 pl-9 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                        </div>
                        <select class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm font-medium">
                            <option>Last 7 Days</option>
                            <option selected>Last 30 Days</option>
                            <option>This Quarter</option>
                            <option>This Year</option>
                        </select>
                        <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center text-sm font-medium">
                            <i class="fa-solid fa-download mr-2"></i> Export
                        </button>
                    </div>
                </div>

                <!-- Visitor Stat Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Visitors</h3>
                            <div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-users"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">48,392</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +16.4% <span class="text-gray-400 ml-1">from last month</span></p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Unique Sessions</h3>
                            <div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-fingerprint"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">31,840</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +9.1% <span class="text-gray-400 ml-1">from last month</span></p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Conversion Rate</h3>
                            <div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-bullseye"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">5.9%</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +0.8% <span class="text-gray-400 ml-1">from traffic</span></p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Bounce Rate</h3>
                            <div class="bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 rounded-lg p-2"><i class="fa-solid fa-arrow-right-from-bracket"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">38.2%</p>
                        <p class="text-sm text-red-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +2.1% <span class="text-gray-400 ml-1">needs attention</span></p>
                    </div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
                    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-bold text-gray-800 dark:text-white">Traffic Sources</h3>
                            <span class="text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300 px-2 py-1 rounded">Last 30 Days</span>
                        </div>
                        <div class="space-y-5">
                            <div>
                                <div class="flex items-center justify-between text-sm mb-2">
                                    <span class="font-medium text-gray-700 dark:text-gray-200">Organic Search</span>
                                    <span class="text-gray-500 dark:text-gray-400">18,960 visitors</span>
                                </div>
                                <div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                                    <div class="h-full bg-blue-500 rounded-full" style="width: 78%;"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center justify-between text-sm mb-2">
                                    <span class="font-medium text-gray-700 dark:text-gray-200">Social Media</span>
                                    <span class="text-gray-500 dark:text-gray-400">12,340 visitors</span>
                                </div>
                                <div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                                    <div class="h-full bg-purple-500 rounded-full" style="width: 55%;"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center justify-between text-sm mb-2">
                                    <span class="font-medium text-gray-700 dark:text-gray-200">Direct</span>
                                    <span class="text-gray-500 dark:text-gray-400">9,420 visitors</span>
                                </div>
                                <div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                                    <div class="h-full bg-green-500 rounded-full" style="width: 36%;"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center justify-between text-sm mb-2">
                                    <span class="font-medium text-gray-700 dark:text-gray-200">Paid Ads</span>
                                    <span class="text-gray-500 dark:text-gray-400">7,672 visitors</span>
                                </div>
                                <div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                                    <div class="h-full bg-orange-500 rounded-full" style="width: 29%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Audience Snapshot</h3>
                        <div class="space-y-5">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 flex items-center justify-center mr-3"><i class="fa-solid fa-mobile-screen"></i></div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-800 dark:text-white">Mobile Dominates</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">68% of visits come from mobile devices.</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-lg bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 flex items-center justify-center mr-3"><i class="fa-solid fa-location-dot"></i></div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-800 dark:text-white">Top Region: Dhaka</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">42% of converted traffic is from Dhaka.</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-lg bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 flex items-center justify-center mr-3"><i class="fa-solid fa-clock"></i></div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-800 dark:text-white">Peak Time: 8 PM</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Campaign traffic spikes after evening posts.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Visitors Table -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-4">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">Live Visitor Sessions</h3>
                        <button class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline text-left md:text-right">Export Sessions</button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Visitor</th>
                                    <th scope="col" class="px-6 py-3">Location</th>
                                    <th scope="col" class="px-6 py-3">Source</th>
                                    <th scope="col" class="px-6 py-3">Device</th>
                                    <th scope="col" class="px-6 py-3">Page Views</th>
                                    <th scope="col" class="px-6 py-3">Status</th>
                                    <th scope="col" class="px-6 py-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">VIS-78421</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-800 dark:text-gray-200">Dhaka, BD</div>
                                        <div class="text-xs text-gray-400">Active 3 min ago</div>
                                    </td>
                                    <td class="px-6 py-4">Organic Search</td>
                                    <td class="px-6 py-4">Mobile</td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">12</td>
                                    <td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Browsing</span></td>
                                    <td class="px-6 py-4 text-right">
                                        <button class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-chart-line"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">VIS-78420</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-800 dark:text-gray-200">Chattogram, BD</div>
                                        <div class="text-xs text-gray-400">Active 8 min ago</div>
                                    </td>
                                    <td class="px-6 py-4">Social Media</td>
                                    <td class="px-6 py-4">Mobile</td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">7</td>
                                    <td class="px-6 py-4"><span class="bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-300 text-xs font-medium px-2.5 py-1 rounded-full">Checkout</span></td>
                                    <td class="px-6 py-4 text-right">
                                        <button class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-chart-line"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">VIS-78419</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-800 dark:text-gray-200">Sylhet, BD</div>
                                        <div class="text-xs text-gray-400">Active 12 min ago</div>
                                    </td>
                                    <td class="px-6 py-4">Direct</td>
                                    <td class="px-6 py-4">Desktop</td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">4</td>
                                    <td class="px-6 py-4"><span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 text-xs font-medium px-2.5 py-1 rounded-full">Product View</span></td>
                                    <td class="px-6 py-4 text-right">
                                        <button class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-chart-line"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">VIS-78418</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-800 dark:text-gray-200">Rajshahi, BD</div>
                                        <div class="text-xs text-gray-400">Active 19 min ago</div>
                                    </td>
                                    <td class="px-6 py-4">Paid Ads</td>
                                    <td class="px-6 py-4">Tablet</td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">9</td>
                                    <td class="px-6 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-1 rounded-full">Comparing</span></td>
                                    <td class="px-6 py-4 text-right">
                                        <button class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-chart-line"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">VIS-78417</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-800 dark:text-gray-200">Khulna, BD</div>
                                        <div class="text-xs text-gray-400">Active 25 min ago</div>
                                    </td>
                                    <td class="px-6 py-4">Email</td>
                                    <td class="px-6 py-4">Desktop</td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">2</td>
                                    <td class="px-6 py-4"><span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300 text-xs font-medium px-2.5 py-1 rounded-full">Bounced</span></td>
                                    <td class="px-6 py-4 text-right">
                                        <button class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-chart-line"></i></button>
                                    </td>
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
