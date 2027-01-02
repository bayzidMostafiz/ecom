@extends('layouts.admin')

@section('title', 'Product Subcategories')
@section('header', 'Product Subcategories')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                
                <!-- Header & Actions -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Subcategories</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage sub-level categories for detailed product organization.</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="relative">
                            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                            <input type="text" placeholder="Search subcategories" class="w-full sm:w-56 pl-9 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
                    <!-- Add Subcategory Form -->
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Add New Subcategory</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Subcategory Name</label>
                                <input type="text" placeholder="e.g. Smartphones" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Slug</label>
                                <input type="text" placeholder="e.g. smartphones" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Parent Category</label>
                                <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                                    <option value="">Select Parent</option>
                                    <option value="electronics">Electronics</option>
                                    <option value="fashion">Fashion</option>
                                    <option value="home">Home & Living</option>
                                    <option value="beauty">Beauty</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description (Optional)</label>
                                <textarea rows="4" placeholder="Brief description..." class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm"></textarea>
                            </div>
                            <button class="w-full px-4 py-2 mt-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm text-sm font-medium">
                                Save Subcategory
                            </button>
                        </div>
                    </div>

                    <!-- Subcategories Table -->
                    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-4">
                            <h3 class="text-lg font-bold text-gray-800 dark:text-white">Subcategory List</h3>
                            <div class="flex space-x-2">
                                <button class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-blue-600 border border-gray-300 dark:border-gray-600 rounded-md px-3 py-1 transition-colors">Bulk Actions</button>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                    <tr>
                                        <th scope="col" class="p-4 w-4">
                                            <input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600">
                                        </th>
                                        <th scope="col" class="px-6 py-3">Subcategory</th>
                                        <th scope="col" class="px-6 py-3">Parent</th>
                                        <th scope="col" class="px-6 py-3">Slug</th>
                                        <th scope="col" class="px-6 py-3">Products</th>
                                        <th scope="col" class="px-6 py-3 text-right">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                        <td class="p-4"><input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600"></td>
                                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Smartphones</td>
                                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">Electronics</td>
                                        <td class="px-6 py-4">smartphones</td>
                                        <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">340</td>
                                        <td class="px-6 py-4 text-right">
                                            <button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400 mr-3"><i class="fa-solid fa-pen-to-square"></i></button>
                                            <button class="text-gray-500 hover:text-red-600 dark:hover:text-red-400"><i class="fa-solid fa-trash"></i></button>
                                        </td>
                                    </tr>
                                    <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                        <td class="p-4"><input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600"></td>
                                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Laptops</td>
                                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">Electronics</td>
                                        <td class="px-6 py-4">laptops</td>
                                        <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">210</td>
                                        <td class="px-6 py-4 text-right">
                                            <button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400 mr-3"><i class="fa-solid fa-pen-to-square"></i></button>
                                            <button class="text-gray-500 hover:text-red-600 dark:hover:text-red-400"><i class="fa-solid fa-trash"></i></button>
                                        </td>
                                    </tr>
                                    <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                        <td class="p-4"><input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600"></td>
                                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Men's T-Shirts</td>
                                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">Fashion</td>
                                        <td class="px-6 py-4">mens-tshirts</td>
                                        <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">480</td>
                                        <td class="px-6 py-4 text-right">
                                            <button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400 mr-3"><i class="fa-solid fa-pen-to-square"></i></button>
                                            <button class="text-gray-500 hover:text-red-600 dark:hover:text-red-400"><i class="fa-solid fa-trash"></i></button>
                                        </td>
                                    </tr>
                                    <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                        <td class="p-4"><input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600"></td>
                                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Women's Dresses</td>
                                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">Fashion</td>
                                        <td class="px-6 py-4">womens-dresses</td>
                                        <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">320</td>
                                        <td class="px-6 py-4 text-right">
                                            <button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400 mr-3"><i class="fa-solid fa-pen-to-square"></i></button>
                                            <button class="text-gray-500 hover:text-red-600 dark:hover:text-red-400"><i class="fa-solid fa-trash"></i></button>
                                        </td>
                                    </tr>
                                    <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                        <td class="p-4"><input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600"></td>
                                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Kitchen Appliances</td>
                                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">Home & Living</td>
                                        <td class="px-6 py-4">kitchen-appliances</td>
                                        <td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">150</td>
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
