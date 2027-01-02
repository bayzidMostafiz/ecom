@extends('layouts.admin')

@section('title', 'Import / Export')
@section('header', 'Import / Export')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <!-- Header & Actions -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Import / Export</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Transfer products, categories, inventory, and orders across CSV, Excel, and JSON formats.</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="/bulk-upload" class="px-4 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium">
                            <i class="fa-solid fa-cloud-arrow-up mr-2"></i> Bulk Upload
                        </a>
                        <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium">
                            <i class="fa-solid fa-file-export mr-2"></i> Quick Export
                        </button>
                    </div>
                </div>

                <!-- Import/Export Stat Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Jobs</h3>
                            <div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-right-left"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">184</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +22 <span class="text-gray-400 ml-1">this week</span></p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Records Imported</h3>
                            <div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-file-import"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">18,920</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-circle-check mr-1"></i> 98.1% <span class="text-gray-400 ml-1">matched cleanly</span></p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Records Exported</h3>
                            <div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-file-export"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">42,650</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2 flex items-center"><i class="fa-solid fa-file-code mr-1 text-purple-500"></i> CSV, XLSX & JSON</p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Scheduled Exports</h3>
                            <div class="bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 rounded-lg p-2"><i class="fa-solid fa-calendar-check"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">6</p>
                        <p class="text-sm text-orange-500 mt-2 flex items-center"><i class="fa-solid fa-clock mr-1"></i> Next run <span class="text-gray-400 ml-1">in 4 hours</span></p>
                    </div>
                </div>

                <!-- Side-by-Side Import & Export Panels -->
                <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-6">
                    <!-- Import Panel -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                        <div class="flex items-center justify-between mb-5">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                                    <i class="fa-solid fa-file-import text-lg"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-gray-800 dark:text-white">Import Data</h3>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Upload a structured file to add or sync records.</p>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Dataset Type</label>
                                    <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                                        <option selected>Products</option>
                                        <option>Categories & Subcategories</option>
                                        <option>Brands & Tags</option>
                                        <option>Inventory & Stock</option>
                                        <option>Variations & SKUs</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Conflict Rule</label>
                                    <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                                        <option selected>Update matching ID / SKU</option>
                                        <option>Skip existing records</option>
                                        <option>Overwrite existing data</option>
                                    </select>
                                </div>
                            </div>

                            <label for="ie-import-input" class="flex flex-col items-center justify-center px-6 py-8 border-2 border-gray-300 dark:border-gray-600 border-dashed rounded-xl bg-gray-50/70 dark:bg-gray-700/30 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors cursor-pointer text-center">
                                <i class="fa-solid fa-cloud-arrow-up text-2xl text-blue-500 mb-2"></i>
                                <p class="text-sm font-medium text-gray-700 dark:text-gray-200">Select CSV, XLSX, or JSON file</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">UTF-8 encoding recommended • Max 25 MB</p>
                                <p id="ie-import-name" class="hidden mt-3 text-xs font-semibold text-green-700 dark:text-green-300 bg-green-100 dark:bg-green-900/40 px-3 py-1 rounded-full"></p>
                                <input id="ie-import-input" type="file" accept=".csv,.xlsx,.xls,.json" class="sr-only">
                            </label>

                            <div class="space-y-3 pt-1">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-200">Validate schema before importing</span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer" checked>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-200">Send summary email when complete</span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>
                                </div>
                            </div>

                            <button type="button" class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm text-sm font-medium">
                                <i class="fa-solid fa-upload mr-2"></i> Start Import Job
                            </button>
                        </div>
                    </div>

                    <!-- Export Panel -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                        <div class="flex items-center justify-between mb-5">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 flex items-center justify-center">
                                    <i class="fa-solid fa-file-export text-lg"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-gray-800 dark:text-white">Export Data</h3>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Generate downloadable reports or backup snapshots.</p>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Dataset to Export</label>
                                <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                                    <option selected>All Products</option>
                                    <option>Inventory Watchlist</option>
                                    <option>Categories & Subcategories</option>
                                    <option>Brands & Tags</option>
                                    <option>Recent Orders</option>
                                    <option>Customers List</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">File Format</label>
                                <div class="grid grid-cols-3 gap-3">
                                    <label class="cursor-pointer">
                                        <input type="radio" name="export-format" value="csv" class="peer sr-only" checked>
                                        <div class="px-3 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 text-center text-sm font-medium text-gray-700 dark:text-gray-200 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-700 dark:peer-checked:bg-blue-900/30 dark:peer-checked:text-blue-300 transition-colors">
                                            <i class="fa-solid fa-file-csv mr-1"></i> CSV
                                        </div>
                                    </label>
                                    <label class="cursor-pointer">
                                        <input type="radio" name="export-format" value="xlsx" class="peer sr-only">
                                        <div class="px-3 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 text-center text-sm font-medium text-gray-700 dark:text-gray-200 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-700 dark:peer-checked:bg-blue-900/30 dark:peer-checked:text-blue-300 transition-colors">
                                            <i class="fa-solid fa-file-excel mr-1"></i> XLSX
                                        </div>
                                    </label>
                                    <label class="cursor-pointer">
                                        <input type="radio" name="export-format" value="json" class="peer sr-only">
                                        <div class="px-3 py-2.5 rounded-lg border border-gray-300 dark:border-gray-600 text-center text-sm font-medium text-gray-700 dark:text-gray-200 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-700 dark:peer-checked:bg-blue-900/30 dark:peer-checked:text-blue-300 transition-colors">
                                            <i class="fa-solid fa-file-code mr-1"></i> JSON
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date Range</label>
                                    <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                                        <option selected>All Time</option>
                                        <option>Last 7 Days</option>
                                        <option>Last 30 Days</option>
                                        <option>This Year</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Record Filter</label>
                                    <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                                        <option selected>All Records</option>
                                        <option>Active / Published</option>
                                        <option>Drafts Only</option>
                                        <option>Out of Stock</option>
                                    </select>
                                </div>
                            </div>

                            <div class="space-y-3 pt-1">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-200">Include variations & attributes</span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer" checked>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-200">Include product image URLs</span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer" checked>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>
                                </div>
                            </div>

                            <button type="button" class="w-full px-4 py-2.5 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors shadow-sm text-sm font-medium">
                                <i class="fa-solid fa-download mr-2"></i> Generate & Download Export
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Sample Templates -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 mb-6 transition-colors duration-300">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">Ready-to-Use Templates</h3>
                        <span class="text-xs text-gray-500 dark:text-gray-400">Updated schema for eBazaar catalog v2</span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="flex items-center justify-between p-4 rounded-lg bg-gray-50 dark:bg-gray-700/50 border border-gray-100 dark:border-gray-700">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 flex items-center justify-center"><i class="fa-solid fa-file-csv text-lg"></i></div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-800 dark:text-white">Product Catalog</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">CSV • 14 columns</p>
                                </div>
                            </div>
                            <button type="button" class="text-xs font-medium text-blue-600 dark:text-blue-400 hover:underline whitespace-nowrap"><i class="fa-solid fa-download mr-1"></i> Get</button>
                        </div>
                        <div class="flex items-center justify-between p-4 rounded-lg bg-gray-50 dark:bg-gray-700/50 border border-gray-100 dark:border-gray-700">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center"><i class="fa-solid fa-file-excel text-lg"></i></div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-800 dark:text-white">Inventory & Stock</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">XLSX • 8 columns</p>
                                </div>
                            </div>
                            <button type="button" class="text-xs font-medium text-blue-600 dark:text-blue-400 hover:underline whitespace-nowrap"><i class="fa-solid fa-download mr-1"></i> Get</button>
                        </div>
                        <div class="flex items-center justify-between p-4 rounded-lg bg-gray-50 dark:bg-gray-700/50 border border-gray-100 dark:border-gray-700">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 flex items-center justify-center"><i class="fa-solid fa-file-code text-lg"></i></div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-800 dark:text-white">Categories & Brands</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">JSON • Nested tree</p>
                                </div>
                            </div>
                            <button type="button" class="text-xs font-medium text-blue-600 dark:text-blue-400 hover:underline whitespace-nowrap"><i class="fa-solid fa-download mr-1"></i> Get</button>
                        </div>
                    </div>
                </div>

                <!-- Import/Export History Table -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-5">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">Recent Transfer History</h3>
                        <div class="flex flex-wrap gap-2 text-xs font-medium">
                            <button type="button" class="px-3 py-1.5 rounded-md bg-gray-900 text-white dark:bg-blue-600">All</button>
                            <button type="button" class="px-3 py-1.5 rounded-md bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600">Imports</button>
                            <button type="button" class="px-3 py-1.5 rounded-md bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600">Exports</button>
                            <button type="button" class="px-3 py-1.5 rounded-md bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600">Scheduled</button>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Job ID</th>
                                    <th scope="col" class="px-6 py-3">Type</th>
                                    <th scope="col" class="px-6 py-3">Dataset</th>
                                    <th scope="col" class="px-6 py-3">Format</th>
                                    <th scope="col" class="px-6 py-3">Records</th>
                                    <th scope="col" class="px-6 py-3">Date</th>
                                    <th scope="col" class="px-6 py-3">Status</th>
                                    <th scope="col" class="px-6 py-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">#IE-5092</td>
                                    <td class="px-6 py-4"><span class="bg-purple-100 dark:bg-purple-900/50 text-purple-800 dark:text-purple-300 text-xs font-medium px-2.5 py-1 rounded">Export</span></td>
                                    <td class="px-6 py-4 font-medium text-gray-800 dark:text-gray-200">All Products</td>
                                    <td class="px-6 py-4">CSV</td>
                                    <td class="px-6 py-4 font-semibold text-gray-800 dark:text-gray-200">845</td>
                                    <td class="px-6 py-4">Today, 11:45 AM</td>
                                    <td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Completed</span></td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <button type="button" title="Download File" class="text-gray-500 hover:text-green-600 dark:hover:text-green-400 mr-3"><i class="fa-solid fa-download"></i></button>
                                        <button type="button" title="Delete" class="text-gray-500 hover:text-red-600 dark:hover:text-red-400"><i class="fa-solid fa-trash"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">#IE-5091</td>
                                    <td class="px-6 py-4"><span class="bg-blue-100 dark:bg-blue-900/50 text-blue-800 dark:text-blue-300 text-xs font-medium px-2.5 py-1 rounded">Import</span></td>
                                    <td class="px-6 py-4 font-medium text-gray-800 dark:text-gray-200">Inventory & Stock</td>
                                    <td class="px-6 py-4">XLSX</td>
                                    <td class="px-6 py-4 font-semibold text-gray-800 dark:text-gray-200">320</td>
                                    <td class="px-6 py-4">Today, 09:30 AM</td>
                                    <td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Completed</span></td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <button type="button" title="View Report" class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button type="button" title="Delete" class="text-gray-500 hover:text-red-600 dark:hover:text-red-400"><i class="fa-solid fa-trash"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">#IE-5090</td>
                                    <td class="px-6 py-4"><span class="bg-purple-100 dark:bg-purple-900/50 text-purple-800 dark:text-purple-300 text-xs font-medium px-2.5 py-1 rounded">Export</span></td>
                                    <td class="px-6 py-4 font-medium text-gray-800 dark:text-gray-200">Recent Orders</td>
                                    <td class="px-6 py-4">XLSX</td>
                                    <td class="px-6 py-4 font-semibold text-gray-800 dark:text-gray-200">1,240</td>
                                    <td class="px-6 py-4">Yesterday</td>
                                    <td class="px-6 py-4"><span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 text-xs font-medium px-2.5 py-1 rounded-full">Scheduled</span></td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <button type="button" title="Run Now" class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-play"></i></button>
                                        <button type="button" title="Delete" class="text-gray-500 hover:text-red-600 dark:hover:text-red-400"><i class="fa-solid fa-trash"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">#IE-5089</td>
                                    <td class="px-6 py-4"><span class="bg-blue-100 dark:bg-blue-900/50 text-blue-800 dark:text-blue-300 text-xs font-medium px-2.5 py-1 rounded">Import</span></td>
                                    <td class="px-6 py-4 font-medium text-gray-800 dark:text-gray-200">Categories & Brands</td>
                                    <td class="px-6 py-4">JSON</td>
                                    <td class="px-6 py-4 font-semibold text-gray-800 dark:text-gray-200">74</td>
                                    <td class="px-6 py-4">Dec 28, 2026</td>
                                    <td class="px-6 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-1 rounded-full">Partial</span></td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <button type="button" title="View Warnings" class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button>
                                        <button type="button" title="Download Log" class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-download"></i></button>
                                    </td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">#IE-5088</td>
                                    <td class="px-6 py-4"><span class="bg-blue-100 dark:bg-blue-900/50 text-blue-800 dark:text-blue-300 text-xs font-medium px-2.5 py-1 rounded">Import</span></td>
                                    <td class="px-6 py-4 font-medium text-gray-800 dark:text-gray-200">Variations & SKUs</td>
                                    <td class="px-6 py-4">CSV</td>
                                    <td class="px-6 py-4 font-semibold text-gray-800 dark:text-gray-200">210</td>
                                    <td class="px-6 py-4">Dec 26, 2026</td>
                                    <td class="px-6 py-4"><span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300 text-xs font-medium px-2.5 py-1 rounded-full">Failed</span></td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <button type="button" title="Retry" class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-rotate-right"></i></button>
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
        const ieImportInput = document.getElementById('ie-import-input');
        const ieImportName = document.getElementById('ie-import-name');
        if (ieImportInput && ieImportName) {
            ieImportInput.addEventListener('change', (e) => {
                const file = e.target.files[0];
                if (!file) return;
                ieImportName.textContent = `Selected: ${file.name} (${(file.size / 1024).toFixed(1)} KB)`;
                ieImportName.classList.remove('hidden');
            });
        }
    </script>
@endpush
