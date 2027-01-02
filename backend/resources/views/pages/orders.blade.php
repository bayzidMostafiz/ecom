@extends('layouts.admin')

@section('title', 'All Orders')
@section('header', 'All Orders')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                
                <!-- Header & Actions -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">All Orders</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage and track all customer orders in one place.</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="relative">
                            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                            <input type="text" placeholder="Search order ID or customer" class="w-full sm:w-64 pl-9 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                        </div>
                        <select class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm font-medium">
                            <option selected>All Status</option>
                            <option>Pending</option>
                            <option>Processing</option>
                            <option>Shipped</option>
                            <option>Delivered</option>
                            <option>Cancelled</option>
                        </select>
                        <select class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm font-medium">
                            <option selected>Last 30 Days</option>
                            <option>This Month</option>
                            <option>Last Month</option>
                            <option>This Year</option>
                        </select>
                        <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center text-sm font-medium">
                            <i class="fa-solid fa-download mr-2"></i> Export
                        </button>
                    </div>
                </div>

                <!-- Order Stat Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Orders</h3>
                            <div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-bag-shopping"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">12,450</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +8.5% <span class="text-gray-400 ml-1">this month</span></p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Pending Processing</h3>
                            <div class="bg-yellow-100 dark:bg-yellow-900/40 text-yellow-600 dark:text-yellow-400 rounded-lg p-2"><i class="fa-solid fa-clock-rotate-left"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">45</p>
                        <p class="text-sm text-yellow-500 mt-2 flex items-center"><i class="fa-solid fa-circle-exclamation mr-1"></i> Needs attention</p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Completed</h3>
                            <div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-check-double"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">11,200</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +12% <span class="text-gray-400 ml-1">this month</span></p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Cancelled / Returned</h3>
                            <div class="bg-red-100 dark:bg-red-900/40 text-red-600 dark:text-red-400 rounded-lg p-2"><i class="fa-solid fa-ban"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">150</p>
                        <p class="text-sm text-red-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-down mr-1"></i> -1.2% <span class="text-gray-400 ml-1">this month</span></p>
                    </div>
                </div>

                <!-- Orders Table -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-4">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">Order List</h3>
                        <div class="flex space-x-2">
                            <button class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-blue-600 border border-gray-300 dark:border-gray-600 rounded-md px-3 py-1 transition-colors">Bulk Actions</button>
                        </div>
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
                                    <th scope="col" class="px-6 py-3">Order ID</th>
                                    <th scope="col" class="px-6 py-3">Customer</th>
                                    <th scope="col" class="px-6 py-3">Date</th>
                                    <th scope="col" class="px-6 py-3">Total</th>
                                    <th scope="col" class="px-6 py-3">Payment</th>
                                    <th scope="col" class="px-6 py-3">Fulfillment</th>
                                    <th scope="col" class="px-6 py-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="p-4"><input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600"></td>
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">#ORD-5021</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900 dark:text-white">John Doe</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">john@example.com</div>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 dark:text-gray-300">Oct 24, 2023 <span class="text-xs block text-gray-400">10:45 AM</span></td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$150.00</td>
                                    <td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Paid</span></td>
                                    <td class="px-6 py-4"><span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 text-xs font-medium px-2.5 py-1 rounded-full">Processing</span></td>
                                    <td class="px-6 py-4 text-right">
                                        <button class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-pen-to-square"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="p-4"><input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600"></td>
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">#ORD-5020</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900 dark:text-white">Jane Smith</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">jane@example.com</div>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 dark:text-gray-300">Oct 24, 2023 <span class="text-xs block text-gray-400">09:12 AM</span></td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$45.50</td>
                                    <td class="px-6 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-1 rounded-full">Pending</span></td>
                                    <td class="px-6 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-1 rounded-full">Pending</span></td>
                                    <td class="px-6 py-4 text-right">
                                        <button class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-pen-to-square"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="p-4"><input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600"></td>
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">#ORD-5019</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900 dark:text-white">Bob Johnson</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">bob@example.com</div>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 dark:text-gray-300">Oct 23, 2023 <span class="text-xs block text-gray-400">04:30 PM</span></td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$120.00</td>
                                    <td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Paid</span></td>
                                    <td class="px-6 py-4"><span class="bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-300 text-xs font-medium px-2.5 py-1 rounded-full">Shipped</span></td>
                                    <td class="px-6 py-4 text-right">
                                        <button class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-pen-to-square"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="p-4"><input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600"></td>
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">#ORD-5018</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900 dark:text-white">Alice Brown</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">alice@example.com</div>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 dark:text-gray-300">Oct 23, 2023 <span class="text-xs block text-gray-400">01:15 PM</span></td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$85.00</td>
                                    <td class="px-6 py-4"><span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300 text-xs font-medium px-2.5 py-1 rounded-full">Failed</span></td>
                                    <td class="px-6 py-4"><span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300 text-xs font-medium px-2.5 py-1 rounded-full">Cancelled</span></td>
                                    <td class="px-6 py-4 text-right">
                                        <button class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-pen-to-square"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="p-4"><input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600"></td>
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">#ORD-5017</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900 dark:text-white">Charlie Davis</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">charlie@example.com</div>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 dark:text-gray-300">Oct 22, 2023 <span class="text-xs block text-gray-400">11:20 AM</span></td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$320.00</td>
                                    <td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Paid</span></td>
                                    <td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Delivered</span></td>
                                    <td class="px-6 py-4 text-right">
                                        <button class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-pen-to-square"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <!-- Pagination (dummy) -->
                    <div class="flex items-center justify-between pt-4 mt-4 border-t border-gray-100 dark:border-gray-700">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Showing 1 to 5 of 12,450 entries</span>
                        <div class="flex space-x-1">
                            <button class="px-3 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded-md text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-700">Prev</button>
                            <button class="px-3 py-1 text-sm border border-transparent bg-blue-600 text-white rounded-md">1</button>
                            <button class="px-3 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded-md text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-700">2</button>
                            <button class="px-3 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded-md text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-700">3</button>
                            <span class="px-2 py-1 text-gray-500">...</span>
                            <button class="px-3 py-1 text-sm border border-gray-300 dark:border-gray-600 rounded-md text-gray-500 hover:bg-gray-50 dark:hover:bg-gray-700">Next</button>
                        </div>
                    </div>
                </div>

            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
