@extends('layouts.admin')

@section('title', 'Product Brands')
@section('header', 'Product Brands')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                
                <!-- Header & Actions -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Product Brands</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage the brands associated with your store's products.</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="relative">
                            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                            <input type="text" placeholder="Search brands" class="w-full sm:w-56 pl-9 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                        </div>
                    </div>
                </div>

                <!-- Brand Stat Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Brands</h3>
                            <div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-copyright"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">84</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +5 <span class="text-gray-400 ml-1">this month</span></p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Active Brands</h3>
                            <div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-circle-check"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">76</p>
                        <p class="text-sm text-green-500 mt-2 flex items-center"><i class="fa-solid fa-check mr-1"></i> 90.4% <span class="text-gray-400 ml-1">in use</span></p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Top Brand</h3>
                            <div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-crown"></i></div>
                        </div>
                        <p class="text-xl font-bold text-gray-800 dark:text-white mt-4 truncate">Samsung</p>
                        <p class="text-sm text-purple-500 mt-2 flex items-center"><i class="fa-solid fa-box mr-1"></i> 142 <span class="text-gray-400 ml-1">products</span></p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors duration-300">
                        <div class="flex items-center justify-between">
                            <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Unused Brands</h3>
                            <div class="bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 rounded-lg p-2"><i class="fa-solid fa-ghost"></i></div>
                        </div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">8</p>
                        <p class="text-sm text-orange-500 mt-2 flex items-center"><i class="fa-solid fa-broom mr-1"></i> Requires <span class="text-gray-400 ml-1">cleanup</span></p>
                    </div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
                    <!-- Add Brand Form -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Add New Brand</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Brand Name</label>
                                <input type="text" placeholder="e.g. Apple" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Slug</label>
                                <input type="text" placeholder="e.g. apple" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Brand Logo</label>
                                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 dark:border-gray-600 border-dashed rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors cursor-pointer">
                                    <div class="space-y-1 text-center">
                                        <i class="fa-solid fa-cloud-arrow-up text-3xl text-gray-400 dark:text-gray-500 mb-2"></i>
                                        <div class="flex text-sm text-gray-600 dark:text-gray-400 justify-center">
                                            <span class="relative rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                                <span>Upload a file</span>
                                                <input id="file-upload" name="file-upload" type="file" class="sr-only">
                                            </span>
                                            <p class="pl-1">or drag and drop</p>
                                        </div>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">PNG, JPG, GIF up to 2MB</p>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description (Optional)</label>
                                <textarea rows="3" placeholder="Brief description about the brand..." class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm"></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                                <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                                    <option value="active">Active</option>
                                    <option value="draft">Draft</option>
                                </select>
                            </div>
                            <button class="w-full px-4 py-2 mt-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm text-sm font-medium">
                                Save Brand
                            </button>
                        </div>
                    </div>

                    <!-- Brands Table -->
                    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-4">
                            <h3 class="text-lg font-bold text-gray-800 dark:text-white">Brand Library</h3>
                            <div class="flex space-x-2">
                                <button class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-blue-600 border border-gray-300 dark:border-gray-600 rounded-md px-3 py-1 transition-colors">Bulk Actions</button>
                                <button class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-blue-600 border border-gray-300 dark:border-gray-600 rounded-md px-3 py-1 transition-colors">Export</button>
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
                                        <th scope="col" class="px-6 py-3">Brand</th>
                                        <th scope="col" class="px-6 py-3">Slug</th>
                                        <th scope="col" class="px-6 py-3">Products</th>
                                        <th scope="col" class="px-6 py-3">Status</th>
                                        <th scope="col" class="px-6 py-3 text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                        <td class="p-4"><input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600"></td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-8 h-8 rounded bg-gray-100 dark:bg-gray-700 flex items-center justify-center text-gray-500 dark:text-gray-400 font-bold border border-gray-200 dark:border-gray-600">
                                                    <i class="fa-brands fa-apple text-lg"></i>
                                                </div>
                                                <span class="font-medium text-gray-900 dark:text-white">Apple</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">apple</td>
                                        <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">112</td>
                                        <td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Active</span></td>
                                        <td class="px-6 py-4 text-right">
                                            <button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400 mr-3"><i class="fa-solid fa-pen-to-square"></i></button>
                                            <button class="text-gray-500 hover:text-red-600 dark:hover:text-red-400"><i class="fa-solid fa-trash"></i></button>
                                        </td>
                                    </tr>
                                    <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                        <td class="p-4"><input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600"></td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-8 h-8 rounded bg-gray-100 dark:bg-gray-700 flex items-center justify-center text-gray-500 dark:text-gray-400 font-bold border border-gray-200 dark:border-gray-600">
                                                    S
                                                </div>
                                                <span class="font-medium text-gray-900 dark:text-white">Samsung</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">samsung</td>
                                        <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">142</td>
                                        <td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Active</span></td>
                                        <td class="px-6 py-4 text-right">
                                            <button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400 mr-3"><i class="fa-solid fa-pen-to-square"></i></button>
                                            <button class="text-gray-500 hover:text-red-600 dark:hover:text-red-400"><i class="fa-solid fa-trash"></i></button>
                                        </td>
                                    </tr>
                                    <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                        <td class="p-4"><input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600"></td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-8 h-8 rounded bg-gray-100 dark:bg-gray-700 flex items-center justify-center text-gray-500 dark:text-gray-400 font-bold border border-gray-200 dark:border-gray-600">
                                                    <i class="fa-solid fa-check text-lg"></i>
                                                </div>
                                                <span class="font-medium text-gray-900 dark:text-white">Nike</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">nike</td>
                                        <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">86</td>
                                        <td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Active</span></td>
                                        <td class="px-6 py-4 text-right">
                                            <button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400 mr-3"><i class="fa-solid fa-pen-to-square"></i></button>
                                            <button class="text-gray-500 hover:text-red-600 dark:hover:text-red-400"><i class="fa-solid fa-trash"></i></button>
                                        </td>
                                    </tr>
                                    <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                        <td class="p-4"><input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600"></td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-8 h-8 rounded bg-gray-100 dark:bg-gray-700 flex items-center justify-center text-gray-500 dark:text-gray-400 font-bold border border-gray-200 dark:border-gray-600">
                                                    S
                                                </div>
                                                <span class="font-medium text-gray-900 dark:text-white">Sony</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">sony</td>
                                        <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">0</td>
                                        <td class="px-6 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-1 rounded-full">Draft</span></td>
                                        <td class="px-6 py-4 text-right">
                                            <button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400 mr-3"><i class="fa-solid fa-pen-to-square"></i></button>
                                            <button class="text-gray-500 hover:text-red-600 dark:hover:text-red-400"><i class="fa-solid fa-trash"></i></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
