@extends('layouts.admin')

@section('title', 'Bulk Upload')
@section('header', 'Bulk Upload')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <!-- Header & Actions -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Bulk Upload</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Upload multiple products at once using CSV, Excel spreadsheets, or ZIP image packages.</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <button type="button" class="px-4 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium">
                            <i class="fa-solid fa-file-arrow-down mr-2"></i> Download Template
                        </button>
                        <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium">
                            <i class="fa-solid fa-cloud-arrow-up mr-2"></i> Start Upload
                        </button>
                    </div>
                </div>

                <!-- Bulk Upload Stat Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Uploaded</h3>
                            <div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">12,480</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +1,240 <span class="text-gray-400 ml-1">this month</span></p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Success Rate</h3>
                            <div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-circle-check"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">97.4%</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-check mr-1"></i> 12,156 <span class="text-gray-400 ml-1">valid rows</span></p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Pending Review</h3>
                            <div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-clock"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">48</p>
                        <p class="text-sm text-orange-500 mt-2 flex items-center"><i class="fa-solid fa-hourglass-half mr-1"></i> 2 batches <span class="text-gray-400 ml-1">awaiting check</span></p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Failed Rows</h3>
                            <div class="bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 rounded-lg p-2"><i class="fa-solid fa-triangle-exclamation"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">24</p>
                        <p class="text-sm text-red-500 mt-2 flex items-center"><i class="fa-solid fa-circle-exclamation mr-1"></i> 3 files <span class="text-gray-400 ml-1">need column fixes</span></p>
                    </div>
                </div>

                <!-- Upload Workspace & Settings -->
                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
                    <!-- Upload Dropzone & Steps -->
                    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
                            <h3 class="text-lg font-bold text-gray-800 dark:text-white">Upload Product File</h3>
                            <span class="text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300 px-2.5 py-1 rounded self-start sm:self-auto">Max 25 MB / 5,000 Rows</span>
                        </div>

                        <!-- Dropzone -->
                        <label id="bulk-dropzone" for="bulk-file-input" class="flex flex-col items-center justify-center px-6 py-12 border-2 border-gray-300 dark:border-gray-600 border-dashed rounded-xl bg-gray-50/70 dark:bg-gray-700/30 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors cursor-pointer text-center">
                            <div class="w-14 h-14 rounded-full bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 flex items-center justify-center mb-4">
                                <i class="fa-solid fa-file-arrow-up text-2xl"></i>
                            </div>
                            <p class="text-sm font-medium text-gray-700 dark:text-gray-200">
                                <span class="text-blue-600 dark:text-blue-400 hover:underline">Click to browse</span> or drag and drop your file here
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1.5">Supports CSV, XLSX, XLS, and ZIP image archives</p>
                            <p id="bulk-file-name" class="hidden mt-3 text-xs font-semibold text-green-700 dark:text-green-300 bg-green-100 dark:bg-green-900/40 px-3 py-1 rounded-full"></p>
                            <input id="bulk-file-input" type="file" accept=".csv,.xlsx,.xls,.zip" class="sr-only">
                        </label>

                        <!-- Quick 3-Step Guide -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
                            <div class="flex items-start gap-3 p-4 rounded-lg bg-gray-50 dark:bg-gray-700/50 border border-gray-100 dark:border-gray-700">
                                <span class="w-7 h-7 shrink-0 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center">1</span>
                                <div>
                                    <p class="text-sm font-semibold text-gray-800 dark:text-white">Prepare Sheet</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Use the sample CSV or XLSX template headers.</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3 p-4 rounded-lg bg-gray-50 dark:bg-gray-700/50 border border-gray-100 dark:border-gray-700">
                                <span class="w-7 h-7 shrink-0 rounded-full bg-purple-600 text-white text-xs font-bold flex items-center justify-center">2</span>
                                <div>
                                    <p class="text-sm font-semibold text-gray-800 dark:text-white">Validate Data</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Check missing SKUs, prices, and category names.</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3 p-4 rounded-lg bg-gray-50 dark:bg-gray-700/50 border border-gray-100 dark:border-gray-700">
                                <span class="w-7 h-7 shrink-0 rounded-full bg-green-600 text-white text-xs font-bold flex items-center justify-center">3</span>
                                <div>
                                    <p class="text-sm font-semibold text-gray-800 dark:text-white">Publish Batch</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Import products as drafts or publish live.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Required Columns -->
                        <div class="mt-6 pt-5 border-t border-gray-100 dark:border-gray-700">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                                <h4 class="text-sm font-bold text-gray-800 dark:text-white">Required & Optional Columns</h4>
                                <a href="/import-export" class="text-xs font-medium text-blue-600 dark:text-blue-400 hover:underline">Need full Import/Export? <i class="fa-solid fa-arrow-right ml-1"></i></a>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <span class="bg-blue-100 dark:bg-blue-900/40 text-blue-800 dark:text-blue-300 text-xs font-medium px-2.5 py-1 rounded">SKU *</span>
                                <span class="bg-blue-100 dark:bg-blue-900/40 text-blue-800 dark:text-blue-300 text-xs font-medium px-2.5 py-1 rounded">Product Name *</span>
                                <span class="bg-blue-100 dark:bg-blue-900/40 text-blue-800 dark:text-blue-300 text-xs font-medium px-2.5 py-1 rounded">Category *</span>
                                <span class="bg-blue-100 dark:bg-blue-900/40 text-blue-800 dark:text-blue-300 text-xs font-medium px-2.5 py-1 rounded">Regular Price *</span>
                                <span class="bg-blue-100 dark:bg-blue-900/40 text-blue-800 dark:text-blue-300 text-xs font-medium px-2.5 py-1 rounded">Stock Qty *</span>
                                <span class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-medium px-2.5 py-1 rounded">Sale Price</span>
                                <span class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-medium px-2.5 py-1 rounded">Brand</span>
                                <span class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-medium px-2.5 py-1 rounded">Tags</span>
                                <span class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-medium px-2.5 py-1 rounded">Image URL</span>
                            </div>
                        </div>
                    </div>

                    <!-- Upload Settings -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Upload Settings</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Upload Mode</label>
                                <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                                    <option selected>Create new & update existing</option>
                                    <option>Create new products only</option>
                                    <option>Update existing SKUs only</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Default Status</label>
                                <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                                    <option selected>Draft (Review first)</option>
                                    <option>Published</option>
                                    <option>Pending Review</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Duplicate SKU Handling</label>
                                <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                                    <option selected>Update matching SKU</option>
                                    <option>Skip duplicate rows</option>
                                    <option>Flag for manual review</option>
                                </select>
                            </div>

                            <div class="pt-2 space-y-3 border-t border-gray-100 dark:border-gray-700">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-200">Auto-generate missing SKUs</span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer" checked>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-200">Skip rows with errors</span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer" checked>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-200">Optimize uploaded images</span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>
                                </div>
                            </div>

                            <button type="button" class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm text-sm font-medium mt-2">
                                <i class="fa-solid fa-shield-halved mr-2"></i> Validate & Upload Batch
                            </button>
                            <p class="text-xs text-gray-500 dark:text-gray-400 text-center">You can review flagged rows before publishing live.</p>
                        </div>
                    </div>
                </div>

                <!-- Recent Upload Batches Table -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-5">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">Recent Upload Batches</h3>
                        <div class="flex flex-wrap gap-2 text-xs font-medium">
                            <button type="button" class="px-3 py-1.5 rounded-md bg-gray-900 text-white dark:bg-blue-600">All</button>
                            <button type="button" class="px-3 py-1.5 rounded-md bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600">Completed</button>
                            <button type="button" class="px-3 py-1.5 rounded-md bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600">Processing</button>
                            <button type="button" class="px-3 py-1.5 rounded-md bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600">Failed</button>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Batch ID</th>
                                    <th scope="col" class="px-6 py-3">File Name</th>
                                    <th scope="col" class="px-6 py-3">Total Rows</th>
                                    <th scope="col" class="px-6 py-3">Success / Failed</th>
                                    <th scope="col" class="px-6 py-3">Uploaded</th>
                                    <th scope="col" class="px-6 py-3">Status</th>
                                    <th scope="col" class="px-6 py-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">#BU-2041</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <i class="fa-solid fa-file-csv text-green-500"></i>
                                            <span class="font-medium text-gray-800 dark:text-gray-200">winter-collection-2026.csv</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-medium text-gray-800 dark:text-gray-200">420</td>
                                    <td class="px-6 py-4"><span class="text-green-600 dark:text-green-400 font-semibold">418</span> / <span class="text-red-500 font-semibold">2</span></td>
                                    <td class="px-6 py-4">Today, 11:20 AM</td>
                                    <td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Completed</span></td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <button type="button" title="View Report" class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button type="button" title="Download Log" class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-download"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">#BU-2040</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <i class="fa-solid fa-file-excel text-emerald-500"></i>
                                            <span class="font-medium text-gray-800 dark:text-gray-200">electronics-restock.xlsx</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-medium text-gray-800 dark:text-gray-200">185</td>
                                    <td class="px-6 py-4"><span class="text-blue-600 dark:text-blue-400 font-semibold">140</span> / <span class="text-gray-400">0</span></td>
                                    <td class="px-6 py-4">Today, 10:05 AM</td>
                                    <td class="px-6 py-4"><span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 text-xs font-medium px-2.5 py-1 rounded-full">Processing</span></td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <button type="button" title="View Progress" class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button type="button" title="Pause" class="text-gray-500 hover:text-orange-500"><i class="fa-solid fa-pause"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">#BU-2039</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <i class="fa-solid fa-file-csv text-green-500"></i>
                                            <span class="font-medium text-gray-800 dark:text-gray-200">vendor-shoes-batch.csv</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-medium text-gray-800 dark:text-gray-200">96</td>
                                    <td class="px-6 py-4"><span class="text-green-600 dark:text-green-400 font-semibold">82</span> / <span class="text-red-500 font-semibold">14</span></td>
                                    <td class="px-6 py-4">Yesterday</td>
                                    <td class="px-6 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-1 rounded-full">Needs Review</span></td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <button type="button" title="Review Errors" class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button type="button" title="Download Error CSV" class="text-gray-500 hover:text-red-500"><i class="fa-solid fa-download"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">#BU-2038</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <i class="fa-solid fa-file-excel text-emerald-500"></i>
                                            <span class="font-medium text-gray-800 dark:text-gray-200">beauty-items-dec.xlsx</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-medium text-gray-800 dark:text-gray-200">310</td>
                                    <td class="px-6 py-4"><span class="text-green-600 dark:text-green-400 font-semibold">310</span> / <span class="text-gray-400">0</span></td>
                                    <td class="px-6 py-4">Dec 28, 2026</td>
                                    <td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Completed</span></td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <button type="button" title="View Report" class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button type="button" title="Download Log" class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-download"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">#BU-2037</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <i class="fa-solid fa-file-zipper text-purple-500"></i>
                                            <span class="font-medium text-gray-800 dark:text-gray-200">gadgets-import-raw.zip</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-medium text-gray-800 dark:text-gray-200">64</td>
                                    <td class="px-6 py-4"><span class="text-gray-400">0</span> / <span class="text-red-500 font-semibold">8</span></td>
                                    <td class="px-6 py-4">Dec 26, 2026</td>
                                    <td class="px-6 py-4"><span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300 text-xs font-medium px-2.5 py-1 rounded-full">Failed</span></td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <button type="button" title="Retry Upload" class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-rotate-right"></i></button>
                                        <button type="button" title="Delete" class="text-gray-500 hover:text-red-600 dark:hover:text-red-400"><i class="fa-solid fa-trash"></i></button>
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

@push('scripts')
<script>
        const bulkInput = document.getElementById('bulk-file-input');
        const bulkFileName = document.getElementById('bulk-file-name');
        const bulkDropzone = document.getElementById('bulk-dropzone');

        function showBulkFile(file) {
            if (!file || !bulkFileName) return;
            bulkFileName.textContent = `Selected: ${file.name} (${(file.size / 1024).toFixed(1)} KB)`;
            bulkFileName.classList.remove('hidden');
        }

        if (bulkInput && bulkDropzone) {
            bulkInput.addEventListener('change', (e) => showBulkFile(e.target.files[0]));
            ['dragenter', 'dragover'].forEach((evt) => {
                bulkDropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    bulkDropzone.classList.add('border-blue-500', 'bg-blue-50/50', 'dark:bg-blue-900/20');
                });
            });
            ['dragleave', 'drop'].forEach((evt) => {
                bulkDropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    bulkDropzone.classList.remove('border-blue-500', 'bg-blue-50/50', 'dark:bg-blue-900/20');
                });
            });
            bulkDropzone.addEventListener('drop', (e) => showBulkFile(e.dataTransfer.files[0]));
        }
    </script>
@endpush
