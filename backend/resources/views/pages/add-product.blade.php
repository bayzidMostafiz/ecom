@extends('layouts.admin')

@section('title', 'Add New Product')
@section('header', 'Add New Product')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <form onsubmit="event.preventDefault(); if(window.showToast) showToast('Product published successfully!');">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        
                        <!-- Main Content (Left Column) -->
                        <div class="lg:col-span-2 space-y-6">
                            
                            <!-- Product Information -->
                            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                                <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Product Information</h3>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Product Name</label>
                                        <input type="text" placeholder="e.g. Premium Wireless Headphones" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description</label>
                                        <!-- Placeholder for a rich text editor -->
                                        <textarea rows="8" placeholder="Write a detailed description..." class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm"></textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- Product Images -->
                            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                                <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Product Images</h3>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Main Image</label>
                                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 dark:border-gray-600 border-dashed rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors cursor-pointer">
                                            <div class="space-y-1 text-center">
                                                <i class="fa-solid fa-cloud-arrow-up text-3xl text-gray-400 dark:text-gray-500 mb-2"></i>
                                                <div class="flex text-sm text-gray-600 dark:text-gray-400 justify-center">
                                                    <span class="relative rounded-md font-medium text-blue-600 hover:text-blue-500"><span>Upload a file</span><input type="file" class="sr-only"></span>
                                                    <p class="pl-1">or drag and drop</p>
                                                </div>
                                                <p class="text-xs text-gray-500 dark:text-gray-400">PNG, JPG, GIF up to 5MB</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Image Gallery</label>
                                        <div class="mt-1 grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-4">
                                            <!-- Placeholder for uploaded images -->
                                            <div class="relative group"><div class="rounded-lg w-full h-24 bg-gradient-to-br from-blue-500/20 to-indigo-500/20 dark:from-blue-900/40 dark:to-indigo-900/40 border border-blue-200/50 dark:border-blue-800/50 flex items-center justify-center text-blue-600 dark:text-blue-400"><i class="fa-solid fa-image text-2xl"></i></div><div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity"><button type="button" onclick="this.closest('.group').remove(); if(window.showToast) showToast('Image removed.');" class="text-white"><i class="fa-solid fa-trash"></i></button></div></div>
                                            <div class="relative group"><div class="rounded-lg w-full h-24 bg-gradient-to-br from-blue-500/20 to-indigo-500/20 dark:from-blue-900/40 dark:to-indigo-900/40 border border-blue-200/50 dark:border-blue-800/50 flex items-center justify-center text-blue-600 dark:text-blue-400"><i class="fa-solid fa-image text-2xl"></i></div><div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 flex items-center justify-center transition-opacity"><button type="button" onclick="this.closest('.group').remove(); if(window.showToast) showToast('Image removed.');" class="text-white"><i class="fa-solid fa-trash"></i></button></div></div>
                                            <div class="flex justify-center items-center w-full h-24 border-2 border-gray-300 dark:border-gray-600 border-dashed rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/50"><i class="fa-solid fa-plus text-gray-400"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Pricing -->
                            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                                <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Pricing</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Regular Price</label>
                                        <div class="relative">
                                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500 dark:text-gray-400 text-sm">$</span>
                                            <input type="text" placeholder="0.00" class="w-full pl-8 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Sale Price</label>
                                        <div class="relative">
                                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500 dark:text-gray-400 text-sm">$</span>
                                            <input type="text" placeholder="0.00" class="w-full pl-8 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Inventory -->
                            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                                <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Inventory</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">SKU</label>
                                        <input type="text" placeholder="e.g. WHP-001" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Stock Quantity</label>
                                        <input type="number" placeholder="0" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <label class="inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer" checked>
                                        <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                        <span class="ms-3 text-sm font-medium text-gray-700 dark:text-gray-300">Track stock quantity</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Attributes & Variations -->
                            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                                <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Attributes & Variations</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Add options like color or size. Create variations for each combination to manage stock and price individually.</p>
                                <div class="space-y-4">
                                    <div class="p-4 border border-gray-200 dark:border-gray-700 rounded-lg">
                                        <div class="flex justify-between items-center">
                                            <p class="font-medium text-gray-800 dark:text-gray-200">Color</p>
                                            <button type="button" onclick="if(window.showToast) showToast('Attribute row removed.');" class="text-gray-500 hover:text-red-600"><i class="fa-solid fa-trash"></i></button>
                                        </div>
                                        <input type="text" placeholder="Add values: Red, Green, Blue" class="mt-2 w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                                    </div>
                                    <div class="p-4 border border-gray-200 dark:border-gray-700 rounded-lg">
                                        <div class="flex justify-between items-center">
                                            <p class="font-medium text-gray-800 dark:text-gray-200">Size</p>
                                            <button type="button" onclick="if(window.showToast) showToast('Attribute row removed.');" class="text-gray-500 hover:text-red-600"><i class="fa-solid fa-trash"></i></button>
                                        </div>
                                        <input type="text" placeholder="Add values: S, M, L, XL" class="mt-2 w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                                    </div>
                                </div>
                                <button type="button" onclick="if(window.showToast) showToast('New attribute row added.');" class="mt-4 text-sm font-medium text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-500"><i class="fa-solid fa-plus mr-1"></i> Add another attribute</button>
                                <div class="mt-6 border-t border-gray-200 dark:border-gray-700 pt-4">
                                    <button type="button" onclick="if(window.showToast) showToast('Variations generated.');" class="w-full sm:w-auto px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm text-sm font-medium">
                                        <i class="fa-solid fa-wand-magic-sparkles mr-2"></i> Generate Variations
                                    </button>
                                </div>
                            </div>

                        </div>

                        <!-- Sidebar (Right Column) -->
                        <div class="lg:col-span-1 space-y-6">
                            
                            <!-- Publish -->
                            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                                <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Publish</h3>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                                        <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                                            <option value="published">Published</option>
                                            <option value="draft" selected>Draft</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Visibility</label>
                                        <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                                            <option value="public">Public</option>
                                            <option value="hidden">Hidden</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mt-6 border-t border-gray-100 dark:border-gray-700 pt-4 flex justify-between">
                                    <button type="button" onclick="if(window.showToast) showToast('Saved as draft.');" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-blue-600">Save Draft</button>
                                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm text-sm font-medium">Publish</button>
                                </div>
                            </div>

                            <!-- Organization -->
                            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                                <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Organization</h3>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Categories</label>
                                        <div class="max-h-40 overflow-y-auto border border-gray-200 dark:border-gray-600 rounded-lg p-2 space-y-1">
                                            <label class="flex items-center text-sm"><input type="checkbox" class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500 mr-2"> Electronics</label>
                                            <label class="flex items-center text-sm ml-4"><input type="checkbox" class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500 mr-2"> Headphones</label>
                                            <label class="flex items-center text-sm"><input type="checkbox" class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500 mr-2"> Fashion</label>
                                        </div>
                                        <a href="/categories" class="text-xs text-blue-600 hover:underline mt-2 inline-block">+ Add new category</a>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Brand</label>
                                        <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                                            <option value="">Select Brand</option>
                                            <option value="apple">Apple</option>
                                            <option value="samsung">Samsung</option>
                                            <option value="sony">Sony</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tags</label>
                                        <input type="text" placeholder="Add tags separated by comma" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </form>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
