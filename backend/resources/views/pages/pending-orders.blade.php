@extends('layouts.admin')

@section('title', 'Pending Orders')
@section('header', 'Pending Orders')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                
                <!-- Header & Actions -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Pending Orders</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Review and process orders that require your immediate attention.</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="relative">
                            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                            <input type="text" placeholder="Search pending orders" class="w-full sm:w-64 pl-9 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                        </div>
                        <select class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm font-medium">
                            <option selected>All Pending</option>
                            <option>Unpaid</option>
                            <option>Awaiting Stock</option>
                            <option>Needs Verification</option>
                        </select>
                    </div>
                </div>

                <!-- Order Stat Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Pending</h3>
                            <div class="bg-yellow-100 dark:bg-yellow-900/40 text-yellow-600 dark:text-yellow-400 rounded-lg p-2"><i class="fa-solid fa-clock"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">45</p>
                        <p class="text-sm text-red-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +5 <span class="text-gray-400 ml-1">since yesterday</span></p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Unpaid Orders</h3>
                            <div class="bg-red-100 dark:bg-red-900/40 text-red-600 dark:text-red-400 rounded-lg p-2"><i class="fa-solid fa-credit-card"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">12</p>
                        <p class="text-sm text-gray-500 mt-2 flex items-center"><i class="fa-solid fa-hourglass-half mr-1"></i> Waiting for payment</p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Awaiting Fulfillment</h3>
                            <div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-box"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">33</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-circle-check mr-1"></i> Ready to pack</p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Oldest Pending</h3>
                            <div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-calendar-days"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">3 Days</p>
                        <p class="text-sm text-red-500 mt-2 flex items-center"><i class="fa-solid fa-triangle-exclamation mr-1"></i> Needs immediate action</p>
                    </div>
                </div>

                <!-- Orders Table -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-4">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">Action Required</h3>
                        <div class="flex space-x-2">
                            <button class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-blue-600 border border-gray-300 dark:border-gray-600 rounded-md px-3 py-1 transition-colors">Bulk Process</button>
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
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">#ORD-5026</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900 dark:text-white">Farhan Ahmed</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">farhan@example.com</div>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 dark:text-gray-300">Today <span class="text-xs block text-gray-400">10:45 AM</span></td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$150.00</td>
                                    <td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Paid</span></td>
                                    <td class="px-6 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-1 rounded-full">Pending</span></td>
                                    <td class="px-6 py-4 text-right">
                                        <button class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-pen-to-square"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="p-4"><input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600"></td>
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">#ORD-5022</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900 dark:text-white">Jane Smith</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">jane@example.com</div>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 dark:text-gray-300">Today <span class="text-xs block text-gray-400">09:12 AM</span></td>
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
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">#ORD-5015</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900 dark:text-white">Rahim Islam</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">rahim@example.com</div>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 dark:text-gray-300">Yesterday <span class="text-xs block text-gray-400">02:30 PM</span></td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$110.00</td>
                                    <td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Paid</span></td>
                                    <td class="px-6 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-1 rounded-full">Pending</span></td>
                                    <td class="px-6 py-4 text-right">
                                        <button class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-pen-to-square"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="p-4"><input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600"></td>
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">#ORD-5009</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900 dark:text-white">Sara Rahman</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">sara@example.com</div>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 dark:text-gray-300">2 Days Ago <span class="text-xs block text-gray-400">11:20 AM</span></td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$320.00</td>
                                    <td class="px-6 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-1 rounded-full">Pending</span></td>
                                    <td class="px-6 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-1 rounded-full">Pending</span></td>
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
                        <span class="text-sm text-gray-500 dark:text-gray-400">Showing 1 to 4 of 45 entries</span>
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
