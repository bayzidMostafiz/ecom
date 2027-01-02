@extends('layouts.admin')

@section('title', 'Order Tracking')
@section('header', 'Order Tracking')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <!-- Header & Actions -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Order Tracking</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Monitor live courier checkpoints, delivery ETAs, and transit exceptions.</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="relative">
                            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                            <input type="text" placeholder="Search tracking or order ID" class="w-full sm:w-64 pl-9 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                        </div>
                        <select class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm font-medium">
                            <option selected>All Couriers</option>
                            <option>Pathao Express</option>
                            <option>Steadfast</option>
                            <option>RedX</option>
                            <option>DHL Express</option>
                        </select>
                        <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium">
                            <i class="fa-solid fa-rotate mr-2"></i> Sync Status
                        </button>
                    </div>
                </div>

                <!-- Tracking Stat Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">In Transit</h3>
                            <div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-truck-fast"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">186</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +14 <span class="text-gray-400 ml-1">picked up today</span></p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Out for Delivery</h3>
                            <div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-route"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">42</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2 flex items-center"><i class="fa-solid fa-clock mr-1 text-purple-500"></i> ETA before 8:00 PM</p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Delivered Today</h3>
                            <div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-circle-check"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">94</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-check-double mr-1"></i> 96.2% <span class="text-gray-400 ml-1">on-time rate</span></p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Delayed / Hold</h3>
                            <div class="bg-red-100 dark:bg-red-900/40 text-red-600 dark:text-red-400 rounded-lg p-2"><i class="fa-solid fa-triangle-exclamation"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">7</p>
                        <p class="text-sm text-red-500 mt-2 flex items-center"><i class="fa-solid fa-circle-exclamation mr-1"></i> Action required</p>
                    </div>
                </div>

                <!-- Live Timeline & Courier Breakdown -->
                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
                    <!-- Featured Live Tracking Timeline -->
                    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 mb-5 border-b border-gray-100 dark:border-gray-700">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-lg font-bold text-gray-800 dark:text-white">#TRK-88412</h3>
                                    <span class="bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Out for Delivery</span>
                                </div>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Order #ORD-5021 • Pathao Express • Destination: Banani, Dhaka</p>
                            </div>
                            <div class="text-left sm:text-right">
                                <p class="text-xs text-gray-500 dark:text-gray-400">Estimated Delivery</p>
                                <p class="text-sm font-bold text-green-600 dark:text-green-400">Today, 6:00 PM</p>
                            </div>
                        </div>

                        <!-- Vertical Timeline -->
                        <div class="space-y-5">
                            <div class="flex gap-4">
                                <div class="flex flex-col items-center">
                                    <span class="w-8 h-8 rounded-full bg-purple-600 text-white flex items-center justify-center text-xs shrink-0"><i class="fa-solid fa-motorcycle"></i></span>
                                    <span class="w-0.5 flex-1 bg-purple-200 dark:bg-purple-900 mt-1"></span>
                                </div>
                                <div class="pb-1">
                                    <p class="text-sm font-semibold text-gray-800 dark:text-white">Out for Delivery — Rider Assigned</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Banani Delivery Hub • Today, 2:15 PM</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <div class="flex flex-col items-center">
                                    <span class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center text-xs shrink-0"><i class="fa-solid fa-warehouse"></i></span>
                                    <span class="w-0.5 flex-1 bg-gray-200 dark:bg-gray-700 mt-1"></span>
                                </div>
                                <div class="pb-1">
                                    <p class="text-sm font-semibold text-gray-800 dark:text-white">Arrived at Central Sorting Hub</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Dhaka Hub • Today, 9:40 AM</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <div class="flex flex-col items-center">
                                    <span class="w-8 h-8 rounded-full bg-green-600 text-white flex items-center justify-center text-xs shrink-0"><i class="fa-solid fa-box"></i></span>
                                    <span class="w-0.5 flex-1 bg-gray-200 dark:bg-gray-700 mt-1"></span>
                                </div>
                                <div class="pb-1">
                                    <p class="text-sm font-semibold text-gray-800 dark:text-white">Picked Up by Courier</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Mirpur Warehouse • Yesterday, 6:10 PM</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <div class="flex flex-col items-center">
                                    <span class="w-8 h-8 rounded-full bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-300 flex items-center justify-center text-xs shrink-0"><i class="fa-solid fa-check"></i></span>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-800 dark:text-white">Order Confirmed & Packed</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">eBazaar Fulfillment • Yesterday, 11:30 AM</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Courier Load & Quick Lookup -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Courier Performance</h3>
                        <div class="space-y-4">
                            <div>
                                <div class="flex items-center justify-between text-sm mb-1.5">
                                    <span class="font-medium text-gray-700 dark:text-gray-200">Pathao Express</span>
                                    <span class="text-gray-500 dark:text-gray-400">84 active</span>
                                </div>
                                <div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                                    <div class="h-full bg-blue-500 rounded-full" style="width: 78%;"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center justify-between text-sm mb-1.5">
                                    <span class="font-medium text-gray-700 dark:text-gray-200">Steadfast</span>
                                    <span class="text-gray-500 dark:text-gray-400">62 active</span>
                                </div>
                                <div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                                    <div class="h-full bg-green-500 rounded-full" style="width: 64%;"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center justify-between text-sm mb-1.5">
                                    <span class="font-medium text-gray-700 dark:text-gray-200">RedX</span>
                                    <span class="text-gray-500 dark:text-gray-400">28 active</span>
                                </div>
                                <div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                                    <div class="h-full bg-purple-500 rounded-full" style="width: 42%;"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center justify-between text-sm mb-1.5">
                                    <span class="font-medium text-gray-700 dark:text-gray-200">DHL Express</span>
                                    <span class="text-gray-500 dark:text-gray-400">12 active</span>
                                </div>
                                <div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                                    <div class="h-full bg-orange-500 rounded-full" style="width: 24%;"></div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 pt-5 border-t border-gray-100 dark:border-gray-700">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Quick Track Lookup</label>
                            <div class="flex gap-2">
                                <input type="text" placeholder="e.g. TRK-88412" class="flex-1 min-w-0 px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">Track</button>
                            </div>
                            <a href="/shipments" class="inline-block mt-3 text-xs font-medium text-blue-600 dark:text-blue-400 hover:underline">Manage shipments <i class="fa-solid fa-arrow-right ml-1"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Active Tracking Table -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-4">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">Active Tracking List</h3>
                        <div class="flex flex-wrap gap-2 text-xs font-medium">
                            <button type="button" class="px-3 py-1.5 rounded-md bg-gray-900 text-white dark:bg-blue-600">All</button>
                            <button type="button" class="px-3 py-1.5 rounded-md bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200">In Transit</button>
                            <button type="button" class="px-3 py-1.5 rounded-md bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200">Out for Delivery</button>
                            <button type="button" class="px-3 py-1.5 rounded-md bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200">Delayed</button>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Tracking ID</th>
                                    <th scope="col" class="px-6 py-3">Order / Customer</th>
                                    <th scope="col" class="px-6 py-3">Courier</th>
                                    <th scope="col" class="px-6 py-3">Last Checkpoint</th>
                                    <th scope="col" class="px-6 py-3">ETA</th>
                                    <th scope="col" class="px-6 py-3">Status</th>
                                    <th scope="col" class="px-6 py-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-400">#TRK-88412</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900 dark:text-white">#ORD-5021 • John Doe</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">Banani, Dhaka</div>
                                    </td>
                                    <td class="px-6 py-4">Pathao Express</td>
                                    <td class="px-6 py-4">Rider Assigned • 2:15 PM</td>
                                    <td class="px-6 py-4 font-medium text-gray-800 dark:text-gray-200">Today, 6:00 PM</td>
                                    <td class="px-6 py-4"><span class="bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-300 text-xs font-medium px-2.5 py-1 rounded-full">Out for Delivery</span></td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <button type="button" title="View Timeline" class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button type="button" title="Refresh" class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-rotate"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-400">#TRK-88411</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900 dark:text-white">#ORD-5019 • Bob Johnson</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">Agrabad, Chattogram</div>
                                    </td>
                                    <td class="px-6 py-4">Steadfast</td>
                                    <td class="px-6 py-4">Departed Dhaka Hub • 11:05 AM</td>
                                    <td class="px-6 py-4 font-medium text-gray-800 dark:text-gray-200">Tomorrow</td>
                                    <td class="px-6 py-4"><span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 text-xs font-medium px-2.5 py-1 rounded-full">In Transit</span></td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <button type="button" title="View Timeline" class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button type="button" title="Refresh" class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-rotate"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-400">#TRK-88408</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900 dark:text-white">#ORD-5017 • Charlie Davis</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">Dhanmondi, Dhaka</div>
                                    </td>
                                    <td class="px-6 py-4">Pathao Express</td>
                                    <td class="px-6 py-4">Signed by Customer • 10:20 AM</td>
                                    <td class="px-6 py-4 font-medium text-gray-800 dark:text-gray-200">Delivered</td>
                                    <td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Delivered</span></td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <button type="button" title="View Timeline" class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button type="button" title="Proof of Delivery" class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-receipt"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-400">#TRK-88404</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900 dark:text-white">#ORD-5012 • Rina Akter</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">Zindabazar, Sylhet</div>
                                    </td>
                                    <td class="px-6 py-4">RedX</td>
                                    <td class="px-6 py-4">Address Unreachable • Yesterday</td>
                                    <td class="px-6 py-4 font-medium text-red-500">On Hold</td>
                                    <td class="px-6 py-4"><span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300 text-xs font-medium px-2.5 py-1 rounded-full">Delayed</span></td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <button type="button" title="View Timeline" class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button type="button" title="Contact Courier" class="text-gray-500 hover:text-orange-500"><i class="fa-solid fa-phone"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <!-- Pagination (dummy) -->
                    <div class="flex items-center justify-between pt-4 mt-4 border-t border-gray-100 dark:border-gray-700">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Showing 1 to 4 of 235 active trackings</span>
                        <div class="flex space-x-1">
                            <button type="button" class="px-3 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded-md text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-700">Prev</button>
                            <button type="button" class="px-3 py-1 text-sm border border-transparent bg-blue-600 text-white rounded-md">1</button>
                            <button type="button" class="px-3 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded-md text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-700">2</button>
                            <button type="button" class="px-3 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded-md text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-700">Next</button>
                        </div>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
