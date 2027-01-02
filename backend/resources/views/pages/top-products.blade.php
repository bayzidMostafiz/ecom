@extends('layouts.admin')

@section('title', 'Top Products')
@section('header', 'Top Products')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                
                <!-- Header & Filters -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Top Products</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Monitor best sellers, profit contribution, and inventory pressure.</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="relative">
                            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                            <input type="text" placeholder="Search products" class="w-full sm:w-56 pl-9 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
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

                <!-- Product Stat Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Units Sold</h3>
                            <div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-box"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">8,942</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +18.2% <span class="text-gray-400 ml-1">from last month</span></p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Product Revenue</h3>
                            <div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-sack-dollar"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$62,810</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +11.6% <span class="text-gray-400 ml-1">from last month</span></p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Conversion Rate</h3>
                            <div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-bullseye"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">7.8%</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +1.4% <span class="text-gray-400 ml-1">from traffic</span></p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Low Stock Winners</h3>
                            <div class="bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 rounded-lg p-2"><i class="fa-solid fa-triangle-exclamation"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">12</p>
                        <p class="text-sm text-orange-500 mt-2 flex items-center"><i class="fa-solid fa-clock mr-1"></i> Restock <span class="text-gray-400 ml-1">within 5 days</span></p>
                    </div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
                    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-bold text-gray-800 dark:text-white">Category Performance</h3>
                            <span class="text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300 px-2 py-1 rounded">Revenue Share</span>
                        </div>
                        <div class="space-y-5">
                            <div>
                                <div class="flex items-center justify-between text-sm mb-2">
                                    <span class="font-medium text-gray-700 dark:text-gray-200">Electronics</span>
                                    <span class="text-gray-500 dark:text-gray-400">$24,800</span>
                                </div>
                                <div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                                    <div class="h-full bg-blue-500 rounded-full" style="width: 78%;"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center justify-between text-sm mb-2">
                                    <span class="font-medium text-gray-700 dark:text-gray-200">Fashion</span>
                                    <span class="text-gray-500 dark:text-gray-400">$17,420</span>
                                </div>
                                <div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                                    <div class="h-full bg-purple-500 rounded-full" style="width: 55%;"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center justify-between text-sm mb-2">
                                    <span class="font-medium text-gray-700 dark:text-gray-200">Home & Living</span>
                                    <span class="text-gray-500 dark:text-gray-400">$11,260</span>
                                </div>
                                <div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                                    <div class="h-full bg-green-500 rounded-full" style="width: 36%;"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center justify-between text-sm mb-2">
                                    <span class="font-medium text-gray-700 dark:text-gray-200">Beauty</span>
                                    <span class="text-gray-500 dark:text-gray-400">$9,330</span>
                                </div>
                                <div class="h-2 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                                    <div class="h-full bg-orange-500 rounded-full" style="width: 29%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Best Seller Snapshot</h3>
                        <div class="space-y-5">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 flex items-center justify-center mr-3"><i class="fa-solid fa-headphones"></i></div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-800 dark:text-white">Wireless Headphones</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">1,248 sold · $18,720 revenue</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-lg bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 flex items-center justify-center mr-3"><i class="fa-solid fa-shirt"></i></div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-800 dark:text-white">Cotton Oversized Tee</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">986 sold · 8.4% conversion</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-lg bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 flex items-center justify-center mr-3"><i class="fa-solid fa-mug-hot"></i></div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-800 dark:text-white">Ceramic Coffee Set</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">721 sold · 34 units left</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Top Products Table -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-4">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">Ranked Product Performance</h3>
                        <button class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline text-left md:text-right">Export Products</button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Rank</th>
                                    <th scope="col" class="px-6 py-3">Product</th>
                                    <th scope="col" class="px-6 py-3">Category</th>
                                    <th scope="col" class="px-6 py-3">Sold</th>
                                    <th scope="col" class="px-6 py-3">Revenue</th>
                                    <th scope="col" class="px-6 py-3">Stock</th>
                                    <th scope="col" class="px-6 py-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-bold text-gray-900 dark:text-white">#1</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-800 dark:text-gray-200">Wireless Headphones Pro</div>
                                        <div class="text-xs text-gray-400">SKU: ELC-2048</div>
                                    </td>
                                    <td class="px-6 py-4">Electronics</td>
                                    <td class="px-6 py-4">1,248</td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$18,720</td>
                                    <td class="px-6 py-4"><span class="bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-300 text-xs font-medium px-2.5 py-1 rounded-full">22 left</span></td>
                                    <td class="px-6 py-4 text-right">
                                        <button class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-pen-to-square"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-bold text-gray-900 dark:text-white">#2</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-800 dark:text-gray-200">Cotton Oversized Tee</div>
                                        <div class="text-xs text-gray-400">SKU: FSH-1182</div>
                                    </td>
                                    <td class="px-6 py-4">Fashion</td>
                                    <td class="px-6 py-4">986</td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$12,818</td>
                                    <td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">146 left</span></td>
                                    <td class="px-6 py-4 text-right">
                                        <button class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-pen-to-square"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-bold text-gray-900 dark:text-white">#3</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-800 dark:text-gray-200">Ceramic Coffee Set</div>
                                        <div class="text-xs text-gray-400">SKU: HOM-7730</div>
                                    </td>
                                    <td class="px-6 py-4">Home & Living</td>
                                    <td class="px-6 py-4">721</td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$9,373</td>
                                    <td class="px-6 py-4"><span class="bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-300 text-xs font-medium px-2.5 py-1 rounded-full">34 left</span></td>
                                    <td class="px-6 py-4 text-right">
                                        <button class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-pen-to-square"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-bold text-gray-900 dark:text-white">#4</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-800 dark:text-gray-200">Hydrating Face Serum</div>
                                        <div class="text-xs text-gray-400">SKU: BTY-9031</div>
                                    </td>
                                    <td class="px-6 py-4">Beauty</td>
                                    <td class="px-6 py-4">642</td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$8,988</td>
                                    <td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">88 left</span></td>
                                    <td class="px-6 py-4 text-right">
                                        <button class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-pen-to-square"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-bold text-gray-900 dark:text-white">#5</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-800 dark:text-gray-200">Smart Fitness Watch</div>
                                        <div class="text-xs text-gray-400">SKU: ELC-6120</div>
                                    </td>
                                    <td class="px-6 py-4">Electronics</td>
                                    <td class="px-6 py-4">518</td>
                                    <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$15,022</td>
                                    <td class="px-6 py-4"><span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300 text-xs font-medium px-2.5 py-1 rounded-full">9 left</span></td>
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
