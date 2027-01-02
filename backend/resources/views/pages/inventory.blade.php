@extends('layouts.admin')

@section('title', 'Product Inventory')
@section('header', 'Product Inventory')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                
                <!-- Header & Actions -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Product Inventory</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Track product stock, reorder risks, adjustments, and availability.</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="relative">
                            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                            <input type="text" placeholder="Search inventory" class="w-full sm:w-56 pl-9 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                        </div>
                        <select class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm font-medium">
                            <option selected>All Stock</option>
                            <option>In Stock</option>
                            <option>Low Stock</option>
                            <option>Out of Stock</option>
                            <option>Reorder Needed</option>
                        </select>
                        <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center text-sm font-medium">
                            <i class="fa-solid fa-boxes-stacked mr-2"></i> Stock Update
                        </button>
                    </div>
                </div>

                <!-- Inventory Stat Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Stock Units</h3>
                            <div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-boxes-stacked"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">24,680</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +8.7% <span class="text-gray-400 ml-1">from last month</span></p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Inventory Value</h3>
                            <div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-sack-dollar"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$186,420</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-circle-check mr-1"></i> 92.4% <span class="text-gray-400 ml-1">sellable stock</span></p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Low Stock Items</h3>
                            <div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-triangle-exclamation"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">34</p>
                        <p class="text-sm text-orange-500 mt-2 flex items-center"><i class="fa-solid fa-clock mr-1"></i> 12 items <span class="text-gray-400 ml-1">need reorder</span></p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Out of Stock</h3>
                            <div class="bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 rounded-lg p-2"><i class="fa-solid fa-box-open"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">9</p>
                        <p class="text-sm text-red-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +3 <span class="text-gray-400 ml-1">since yesterday</span></p>
                    </div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
                    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-6">
                            <h3 class="text-lg font-bold text-gray-800 dark:text-white">Stock Attention Board</h3>
                            <div class="flex flex-wrap gap-2 text-xs font-medium">
                                <button class="px-3 py-1.5 rounded-md bg-gray-900 text-white dark:bg-blue-600">All</button>
                                <button class="px-3 py-1.5 rounded-md bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200">Low Stock</button>
                                <button class="px-3 py-1.5 rounded-md bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200">Out</button>
                                <button class="px-3 py-1.5 rounded-md bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200">Fast Moving</button>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="border border-red-100 dark:border-red-900/40 bg-red-50 dark:bg-red-900/20 rounded-lg p-4">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-sm font-semibold text-red-700 dark:text-red-300">Critical</span>
                                    <i class="fa-solid fa-circle-exclamation text-red-500"></i>
                                </div>
                                <p class="text-2xl font-bold text-gray-900 dark:text-white">9</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Items with zero or near-zero stock</p>
                            </div>
                            <div class="border border-yellow-100 dark:border-yellow-900/40 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg p-4">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-sm font-semibold text-yellow-700 dark:text-yellow-300">Reorder</span>
                                    <i class="fa-solid fa-cart-plus text-yellow-500"></i>
                                </div>
                                <p class="text-2xl font-bold text-gray-900 dark:text-white">12</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Below reorder level</p>
                            </div>
                            <div class="border border-green-100 dark:border-green-900/40 bg-green-50 dark:bg-green-900/20 rounded-lg p-4">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-sm font-semibold text-green-700 dark:text-green-300">Healthy</span>
                                    <i class="fa-solid fa-circle-check text-green-500"></i>
                                </div>
                                <p class="text-2xl font-bold text-gray-900 dark:text-white">286</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Items ready to sell</p>
                            </div>
                        </div>
                        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="flex items-center justify-between p-4 rounded-lg bg-gray-50 dark:bg-gray-700/50">
                                <div>
                                    <p class="text-sm font-semibold text-gray-800 dark:text-white">Fastest moving item</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Cotton Oversized Tee</p>
                                </div>
                                <span class="text-sm font-bold text-blue-600 dark:text-blue-400">986 sold</span>
                            </div>
                            <div class="flex items-center justify-between p-4 rounded-lg bg-gray-50 dark:bg-gray-700/50">
                                <div>
                                    <p class="text-sm font-semibold text-gray-800 dark:text-white">Next purchase priority</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Smart Fitness Watch</p>
                                </div>
                                <span class="text-sm font-bold text-red-600 dark:text-red-400">9 left</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Quick Stock Update</h3>
                        <div class="space-y-4">
                            <input type="text" placeholder="Product SKU" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                            <div class="grid grid-cols-2 gap-3">
                                <input type="number" placeholder="Qty change" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                                <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                                    <option>Add</option>
                                    <option>Remove</option>
                                    <option>Set</option>
                                </select>
                            </div>
                            <textarea rows="3" placeholder="Adjustment note" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm"></textarea>
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-200">Notify purchasing</span>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" class="sr-only peer" checked>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                            <button class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm text-sm font-medium">
                                Apply Stock Update
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Inventory Table -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-4">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">Inventory Watchlist</h3>
                        <button class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline text-left md:text-right">Export Inventory</button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Product</th>
                                    <th scope="col" class="px-6 py-3">SKU</th>
                                    <th scope="col" class="px-6 py-3">Available</th>
                                    <th scope="col" class="px-6 py-3">Reorder Level</th>
                                    <th scope="col" class="px-6 py-3">Last Updated</th>
                                    <th scope="col" class="px-6 py-3">Status</th>
                                    <th scope="col" class="px-6 py-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Wireless Headphones Pro</td>
                                    <td class="px-6 py-4">WHP-BLK-128</td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">42</td>
                                    <td class="px-6 py-4">30</td>
                                    <td class="px-6 py-4">Today</td>
                                    <td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Active</span></td>
                                    <td class="px-6 py-4 text-right">
                                        <button class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-pen-to-square"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Cotton Oversized Tee</td>
                                    <td class="px-6 py-4">COT-WHT-L</td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">146</td>
                                    <td class="px-6 py-4">60</td>
                                    <td class="px-6 py-4">Today</td>
                                    <td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Active</span></td>
                                    <td class="px-6 py-4 text-right">
                                        <button class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-pen-to-square"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Ceramic Coffee Set</td>
                                    <td class="px-6 py-4">CCS-BLU-6PC</td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">18</td>
                                    <td class="px-6 py-4">25</td>
                                    <td class="px-6 py-4">Yesterday</td>
                                    <td class="px-6 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-1 rounded-full">Low Stock</span></td>
                                    <td class="px-6 py-4 text-right">
                                        <button class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-pen-to-square"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Smart Fitness Watch</td>
                                    <td class="px-6 py-4">SFW-GRN-42</td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">9</td>
                                    <td class="px-6 py-4">20</td>
                                    <td class="px-6 py-4">2 days ago</td>
                                    <td class="px-6 py-4"><span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300 text-xs font-medium px-2.5 py-1 rounded-full">Critical</span></td>
                                    <td class="px-6 py-4 text-right">
                                        <button class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-pen-to-square"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Hydrating Face Serum</td>
                                    <td class="px-6 py-4">HFS-30ML</td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">0</td>
                                    <td class="px-6 py-4">15</td>
                                    <td class="px-6 py-4">3 days ago</td>
                                    <td class="px-6 py-4"><span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300 text-xs font-medium px-2.5 py-1 rounded-full">Out of Stock</span></td>
                                    <td class="px-6 py-4 text-right">
                                        <button class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-pen-to-square"></i></button>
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
