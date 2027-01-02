@extends('layouts.admin')

@section('title', 'All Customers')
@section('header', 'All Customers')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <!-- Header & Actions -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">All Customers</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage buyer profiles, lifetime value, segments, and account status.</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="relative">
                            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                            <input type="text" placeholder="Search name or email" class="w-full sm:w-56 pl-9 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                        </div>
                        <select class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm font-medium">
                            <option selected>All Groups</option>
                            <option>VIP</option>
                            <option>Wholesale</option>
                            <option>Regular</option>
                            <option>New</option>
                        </select>
                        <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium">
                            <i class="fa-solid fa-user-plus mr-2"></i> Add Customer
                        </button>
                    </div>
                </div>

                <!-- Customer Stat Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Customers</h3>
                            <div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-users"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">4,210</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +11.2% <span class="text-gray-400 ml-1">this month</span></p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Active Buyers</h3>
                            <div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-user-check"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">3,184</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-circle-check mr-1"></i> 75.6% <span class="text-gray-400 ml-1">repeat rate</span></p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">New Signups</h3>
                            <div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-user-plus"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">248</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +18 <span class="text-gray-400 ml-1">since yesterday</span></p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Avg. Lifetime Value</h3>
                            <div class="bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 rounded-lg p-2"><i class="fa-solid fa-wallet"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$342.50</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +6.4% <span class="text-gray-400 ml-1">vs last quarter</span></p>
                    </div>
                </div>

                <!-- Customers Table -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-4">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">Customer Directory</h3>
                        <a href="/import-export" class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline"><i class="fa-solid fa-download mr-1"></i> Export CSV</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                <tr>
                                    <th scope="col" class="p-4 w-4"><input id="checkbox-all" type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600"></th>
                                    <th scope="col" class="px-6 py-3">Customer</th>
                                    <th scope="col" class="px-6 py-3">Location</th>
                                    <th scope="col" class="px-6 py-3">Group</th>
                                    <th scope="col" class="px-6 py-3">Orders</th>
                                    <th scope="col" class="px-6 py-3">Total Spent</th>
                                    <th scope="col" class="px-6 py-3">Status</th>
                                    <th scope="col" class="px-6 py-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="p-4"><input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600"></td>
                                    <td class="px-6 py-4"><a href="/customer-details?id=CUST-1042" class="flex items-center gap-3 group"><span class="w-9 h-9 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center shrink-0">KA</span><div><div class="font-medium text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400">Karim Ahmed</div><div class="text-xs text-gray-500 dark:text-gray-400">karim@example.com</div></div></a></td>
                                    <td class="px-6 py-4">Dhaka, BD</td>
                                    <td class="px-6 py-4"><span class="bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-300 text-xs font-medium px-2.5 py-1 rounded">VIP</span></td>
                                    <td class="px-6 py-4 font-semibold text-gray-800 dark:text-gray-200">24</td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$2,500.00</td>
                                    <td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Active</span></td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <a href="/customer-details?id=CUST-1042" title="View Details" class="inline-block text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></a>
                                        <button type="button" title="Edit" class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-pen-to-square"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="p-4"><input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600"></td>
                                    <td class="px-6 py-4"><a href="/customer-details?id=CUST-1043" class="flex items-center gap-3 group"><span class="w-9 h-9 rounded-full bg-emerald-600 text-white text-xs font-bold flex items-center justify-center shrink-0">FK</span><div><div class="font-medium text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400">Farah Khan</div><div class="text-xs text-gray-500 dark:text-gray-400">farah@example.com</div></div></a></td>
                                    <td class="px-6 py-4">Chattogram, BD</td>
                                    <td class="px-6 py-4"><span class="bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-300 text-xs font-medium px-2.5 py-1 rounded">VIP</span></td>
                                    <td class="px-6 py-4 font-semibold text-gray-800 dark:text-gray-200">18</td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$1,850.00</td>
                                    <td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Active</span></td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <a href="/customer-details?id=CUST-1043" title="View Details" class="inline-block text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></a>
                                        <button type="button" title="Edit" class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-pen-to-square"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="p-4"><input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600"></td>
                                    <td class="px-6 py-4"><a href="/customer-details?id=CUST-1044" class="flex items-center gap-3 group"><span class="w-9 h-9 rounded-full bg-orange-500 text-white text-xs font-bold flex items-center justify-center shrink-0">NR</span><div><div class="font-medium text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400">Nabil Rahman</div><div class="text-xs text-gray-500 dark:text-gray-400">nabil@example.com</div></div></a></td>
                                    <td class="px-6 py-4">Sylhet, BD</td>
                                    <td class="px-6 py-4"><span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 text-xs font-medium px-2.5 py-1 rounded">Wholesale</span></td>
                                    <td class="px-6 py-4 font-semibold text-gray-800 dark:text-gray-200">15</td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$1,520.00</td>
                                    <td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Active</span></td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <a href="/customer-details?id=CUST-1044" title="View Details" class="inline-block text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></a>
                                        <button type="button" title="Edit" class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-pen-to-square"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="p-4"><input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600"></td>
                                    <td class="px-6 py-4"><a href="/customer-details?id=CUST-1045" class="flex items-center gap-3 group"><span class="w-9 h-9 rounded-full bg-purple-600 text-white text-xs font-bold flex items-center justify-center shrink-0">SC</span><div><div class="font-medium text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400">Sumaiya Chowdhury</div><div class="text-xs text-gray-500 dark:text-gray-400">sumaiya@example.com</div></div></a></td>
                                    <td class="px-6 py-4">Rajshahi, BD</td>
                                    <td class="px-6 py-4"><span class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-medium px-2.5 py-1 rounded">Regular</span></td>
                                    <td class="px-6 py-4 font-semibold text-gray-800 dark:text-gray-200">6</td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$385.00</td>
                                    <td class="px-6 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-1 rounded-full">Inactive</span></td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <a href="/customer-details?id=CUST-1045" title="View Details" class="inline-block text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></a>
                                        <button type="button" title="Edit" class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-pen-to-square"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="p-4"><input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600"></td>
                                    <td class="px-6 py-4"><a href="/customer-details?id=CUST-1046" class="flex items-center gap-3 group"><span class="w-9 h-9 rounded-full bg-red-500 text-white text-xs font-bold flex items-center justify-center shrink-0">AI</span><div><div class="font-medium text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400">Asif Iqbal</div><div class="text-xs text-gray-500 dark:text-gray-400">asif@example.com</div></div></a></td>
                                    <td class="px-6 py-4">Khulna, BD</td>
                                    <td class="px-6 py-4"><span class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-medium px-2.5 py-1 rounded">Regular</span></td>
                                    <td class="px-6 py-4 font-semibold text-gray-800 dark:text-gray-200">2</td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$110.00</td>
                                    <td class="px-6 py-4"><span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300 text-xs font-medium px-2.5 py-1 rounded-full">Blocked</span></td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <a href="/customer-details?id=CUST-1046" title="View Details" class="inline-block text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></a>
                                        <button type="button" title="Edit" class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-pen-to-square"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="flex items-center justify-between pt-4 mt-4 border-t border-gray-100 dark:border-gray-700">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Showing 1 to 5 of 4,210 customers</span>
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
