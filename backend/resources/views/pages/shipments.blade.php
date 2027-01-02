@extends('layouts.admin')

@section('title', 'Shipments')
@section('header', 'Shipments')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <!-- Header & Actions -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Shipments</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Schedule courier pickups, print labels, and manage outbound order dispatches.</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="relative">
                            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                            <input type="text" placeholder="Search shipment or AWB" class="w-full sm:w-64 pl-9 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                        </div>
                        <select class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm font-medium">
                            <option selected>All Status</option>
                            <option>Ready to Ship</option>
                            <option>Dispatched</option>
                            <option>In Transit</option>
                            <option>Delivered</option>
                            <option>Returned</option>
                        </select>
                        <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium">
                            <i class="fa-solid fa-plus mr-2"></i> Create Shipment
                        </button>
                    </div>
                </div>

                <!-- Shipment Stat Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Shipments</h3>
                            <div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-boxes-packing"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">3,420</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +9.4% <span class="text-gray-400 ml-1">this month</span></p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Ready for Pickup</h3>
                            <div class="bg-yellow-100 dark:bg-yellow-900/40 text-yellow-600 dark:text-yellow-400 rounded-lg p-2"><i class="fa-solid fa-box-open"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">54</p>
                        <p class="text-sm text-yellow-500 mt-2 flex items-center"><i class="fa-solid fa-clock mr-1"></i> Pickup scheduled 5:00 PM</p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Dispatched Today</h3>
                            <div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-truck-ramp-box"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">128</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-check mr-1"></i> 100% labels printed</p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">On-Time Rate</h3>
                            <div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-shield-check"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">96.2%</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +1.8% <span class="text-gray-400 ml-1">vs last month</span></p>
                    </div>
                </div>

                <!-- Dispatch Overview & Quick Create Form -->
                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
                    <!-- Dispatch Queue -->
                    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-6">
                            <h3 class="text-lg font-bold text-gray-800 dark:text-white">Dispatch Queue</h3>
                            <a href="/tracking" class="text-xs font-medium text-blue-600 dark:text-blue-400 hover:underline">Open Live Tracking <i class="fa-solid fa-arrow-right ml-1"></i></a>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="border border-yellow-100 dark:border-yellow-900/40 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg p-4">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-sm font-semibold text-yellow-700 dark:text-yellow-300">Awaiting Pickup</span>
                                    <i class="fa-solid fa-clock text-yellow-500"></i>
                                </div>
                                <p class="text-2xl font-bold text-gray-900 dark:text-white">54</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Packed and labeled parcels</p>
                            </div>
                            <div class="border border-blue-100 dark:border-blue-900/40 bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-sm font-semibold text-blue-700 dark:text-blue-300">Picked Up</span>
                                    <i class="fa-solid fa-truck-fast text-blue-500"></i>
                                </div>
                                <p class="text-2xl font-bold text-gray-900 dark:text-white">128</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Handed over to couriers today</p>
                            </div>
                            <div class="border border-green-100 dark:border-green-900/40 bg-green-50 dark:bg-green-900/20 rounded-lg p-4">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-sm font-semibold text-green-700 dark:text-green-300">Completed</span>
                                    <i class="fa-solid fa-circle-check text-green-500"></i>
                                </div>
                                <p class="text-2xl font-bold text-gray-900 dark:text-white">3,238</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Successfully delivered orders</p>
                            </div>
                        </div>

                        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="flex items-center justify-between p-4 rounded-lg bg-gray-50 dark:bg-gray-700/50">
                                <div>
                                    <p class="text-sm font-semibold text-gray-800 dark:text-white">Next Courier Pickup</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Pathao Express • Mirpur Hub</p>
                                </div>
                                <span class="text-sm font-bold text-blue-600 dark:text-blue-400">5:00 PM</span>
                            </div>
                            <div class="flex items-center justify-between p-4 rounded-lg bg-gray-50 dark:bg-gray-700/50">
                                <div>
                                    <p class="text-sm font-semibold text-gray-800 dark:text-white">Average Delivery Time</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Inside Dhaka vs Nationwide</p>
                                </div>
                                <span class="text-sm font-bold text-green-600 dark:text-green-400">1.4 Days</span>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Shipment Creator -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Quick Dispatch</h3>
                        <div class="space-y-4">
                            <input type="text" placeholder="Order ID (e.g. #ORD-5021)" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                            <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                <option selected>Pathao Express</option>
                                <option>Steadfast</option>
                                <option>RedX</option>
                                <option>DHL Express</option>
                            </select>
                            <div class="grid grid-cols-2 gap-3">
                                <input type="text" placeholder="Weight (kg)" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                    <option selected>Inside Dhaka</option>
                                    <option>Suburbs</option>
                                    <option>Outside Dhaka</option>
                                </select>
                            </div>
                            <div class="flex items-center justify-between pt-1">
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-200">Notify customer via SMS</span>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" class="sr-only peer" checked>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                            <button type="button" class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm text-sm font-medium">
                                <i class="fa-solid fa-paper-plane mr-2"></i> Generate Label & Dispatch
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Shipments Table -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-4">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">Shipment Records</h3>
                        <button type="button" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-blue-600 border border-gray-300 dark:border-gray-600 rounded-md px-3 py-1 transition-colors"><i class="fa-solid fa-print mr-1.5"></i> Print Selected Labels</button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                <tr>
                                    <th scope="col" class="p-4 w-4">
                                        <div class="flex items-center">
                                            <input id="checkbox-all" type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600">
                                        </div>
                                    </th>
                                    <th scope="col" class="px-6 py-3">Shipment ID</th>
                                    <th scope="col" class="px-6 py-3">Order ID</th>
                                    <th scope="col" class="px-6 py-3">Recipient</th>
                                    <th scope="col" class="px-6 py-3">Courier</th>
                                    <th scope="col" class="px-6 py-3">Weight / Fee</th>
                                    <th scope="col" class="px-6 py-3">Status</th>
                                    <th scope="col" class="px-6 py-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="p-4"><input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600"></td>
                                    <td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-400">#SHP-3091</td>
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">#ORD-5021</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900 dark:text-white">John Doe</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">Banani, Dhaka</div>
                                    </td>
                                    <td class="px-6 py-4">Pathao Express</td>
                                    <td class="px-6 py-4">1.2 kg • <span class="font-semibold text-gray-800 dark:text-gray-200">$4.00</span></td>
                                    <td class="px-6 py-4"><span class="bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-300 text-xs font-medium px-2.5 py-1 rounded-full">Dispatched</span></td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <a href="/tracking" title="Track" class="inline-block text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-location-dot"></i></a>
                                        <button type="button" title="Print Label" class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-print"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="p-4"><input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600"></td>
                                    <td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-400">#SHP-3090</td>
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">#ORD-5020</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900 dark:text-white">Jane Smith</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">Uttara, Dhaka</div>
                                    </td>
                                    <td class="px-6 py-4">Steadfast</td>
                                    <td class="px-6 py-4">0.8 kg • <span class="font-semibold text-gray-800 dark:text-gray-200">$3.50</span></td>
                                    <td class="px-6 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-1 rounded-full">Ready to Ship</span></td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <a href="/tracking" title="Track" class="inline-block text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-location-dot"></i></a>
                                        <button type="button" title="Print Label" class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-print"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="p-4"><input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600"></td>
                                    <td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-400">#SHP-3089</td>
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">#ORD-5019</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900 dark:text-white">Bob Johnson</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">Agrabad, Chattogram</div>
                                    </td>
                                    <td class="px-6 py-4">Steadfast</td>
                                    <td class="px-6 py-4">2.4 kg • <span class="font-semibold text-gray-800 dark:text-gray-200">$6.50</span></td>
                                    <td class="px-6 py-4"><span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 text-xs font-medium px-2.5 py-1 rounded-full">In Transit</span></td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <a href="/tracking" title="Track" class="inline-block text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-location-dot"></i></a>
                                        <button type="button" title="Print Label" class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-print"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="p-4"><input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600"></td>
                                    <td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-400">#SHP-3088</td>
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">#ORD-5017</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900 dark:text-white">Charlie Davis</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">Dhanmondi, Dhaka</div>
                                    </td>
                                    <td class="px-6 py-4">Pathao Express</td>
                                    <td class="px-6 py-4">1.5 kg • <span class="font-semibold text-gray-800 dark:text-gray-200">$4.00</span></td>
                                    <td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Delivered</span></td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <a href="/tracking" title="Track" class="inline-block text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-location-dot"></i></a>
                                        <button type="button" title="Print Label" class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-print"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="p-4"><input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600"></td>
                                    <td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-400">#SHP-3087</td>
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">#ORD-5012</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900 dark:text-white">Rina Akter</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">Zindabazar, Sylhet</div>
                                    </td>
                                    <td class="px-6 py-4">RedX</td>
                                    <td class="px-6 py-4">1.0 kg • <span class="font-semibold text-gray-800 dark:text-gray-200">$5.50</span></td>
                                    <td class="px-6 py-4"><span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300 text-xs font-medium px-2.5 py-1 rounded-full">Returned</span></td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <a href="/tracking" title="Track" class="inline-block text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-location-dot"></i></a>
                                        <button type="button" title="Print Label" class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-print"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <!-- Pagination (dummy) -->
                    <div class="flex items-center justify-between pt-4 mt-4 border-t border-gray-100 dark:border-gray-700">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Showing 1 to 5 of 3,420 shipments</span>
                        <div class="flex space-x-1">
                            <button type="button" class="px-3 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded-md text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-700">Prev</button>
                            <button type="button" class="px-3 py-1 text-sm border border-transparent bg-blue-600 text-white rounded-md">1</button>
                            <button type="button" class="px-3 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded-md text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-700">2</button>
                            <button type="button" class="px-3 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded-md text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-700">3</button>
                            <button type="button" class="px-3 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded-md text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-700">Next</button>
                        </div>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
