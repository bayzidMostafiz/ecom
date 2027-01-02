@extends('layouts.admin')

@section('title', 'Banners')
@section('header', 'Banners')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Banners</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage homepage, category, and promotional banners with click tracking.</p>
                    </div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-plus mr-2"></i> Add Banner</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Banners</h3><div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-image"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">14</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Across 4 slots</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Active Live</h3><div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-circle-check"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">9</p><p class="text-sm text-green-500 mt-2">Currently visible</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Scheduled</h3><div class="bg-yellow-100 dark:bg-yellow-900/40 text-yellow-600 dark:text-yellow-400 rounded-lg p-2"><i class="fa-solid fa-calendar-clock"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">3</p><p class="text-sm text-yellow-500 mt-2">Starts next week</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Clicks</h3><div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-arrow-pointer"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">18,420</p><p class="text-sm text-green-500 mt-2">+4.8% avg CTR</p></div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    <div class="xl:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                            <div class="h-32 bg-gradient-to-r from-blue-600 to-indigo-600 p-5 flex flex-col justify-between text-white">
                                <span class="text-xs font-medium bg-white/20 px-2.5 py-0.5 rounded-full self-start">Homepage Top</span>
                                <div><p class="font-heading font-bold text-lg">Winter Mega Sale</p><p class="text-xs text-blue-100">Up to 40% off sitewide</p></div>
                            </div>
                            <div class="p-4 flex items-center justify-between text-sm"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span><span class="text-gray-500 dark:text-gray-400 text-xs">6,420 clicks • 5.4% CTR</span><div class="space-x-2"><button type="button" class="text-gray-500 hover:text-blue-600"><i class="fa-solid fa-pen-to-square"></i></button><button type="button" class="text-gray-500 hover:text-red-500"><i class="fa-solid fa-trash"></i></button></div></div>
                        </div>
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                            <div class="h-32 bg-gradient-to-r from-purple-600 to-pink-600 p-5 flex flex-col justify-between text-white">
                                <span class="text-xs font-medium bg-white/20 px-2.5 py-0.5 rounded-full self-start">Category Header</span>
                                <div><p class="font-heading font-bold text-lg">Flash Audio Deals</p><p class="text-xs text-purple-100">Wireless earbuds & headsets</p></div>
                            </div>
                            <div class="p-4 flex items-center justify-between text-sm"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span><span class="text-gray-500 dark:text-gray-400 text-xs">4,180 clicks • 4.2% CTR</span><div class="space-x-2"><button type="button" class="text-gray-500 hover:text-blue-600"><i class="fa-solid fa-pen-to-square"></i></button><button type="button" class="text-gray-500 hover:text-red-500"><i class="fa-solid fa-trash"></i></button></div></div>
                        </div>
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                            <div class="h-32 bg-gradient-to-r from-emerald-600 to-teal-600 p-5 flex flex-col justify-between text-white">
                                <span class="text-xs font-medium bg-white/20 px-2.5 py-0.5 rounded-full self-start">Sidebar Promo</span>
                                <div><p class="font-heading font-bold text-lg">Free Delivery Dhaka</p><p class="text-xs text-emerald-100">Orders above $50</p></div>
                            </div>
                            <div class="p-4 flex items-center justify-between text-sm"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Scheduled</span><span class="text-gray-500 dark:text-gray-400 text-xs">Starts Jan 5</span><div class="space-x-2"><button type="button" class="text-gray-500 hover:text-blue-600"><i class="fa-solid fa-pen-to-square"></i></button><button type="button" class="text-gray-500 hover:text-red-500"><i class="fa-solid fa-trash"></i></button></div></div>
                        </div>
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                            <div class="h-32 bg-gradient-to-r from-orange-500 to-amber-500 p-5 flex flex-col justify-between text-white">
                                <span class="text-xs font-medium bg-white/20 px-2.5 py-0.5 rounded-full self-start">Homepage Mid</span>
                                <div><p class="font-heading font-bold text-lg">New Fashion Drop</p><p class="text-xs text-orange-100">Curated seasonal picks</p></div>
                            </div>
                            <div class="p-4 flex items-center justify-between text-sm"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span><span class="text-gray-500 dark:text-gray-400 text-xs">2,940 clicks • 3.9% CTR</span><div class="space-x-2"><button type="button" class="text-gray-500 hover:text-blue-600"><i class="fa-solid fa-pen-to-square"></i></button><button type="button" class="text-gray-500 hover:text-red-500"><i class="fa-solid fa-trash"></i></button></div></div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Add New Banner</h3>
                        <div class="space-y-4">
                            <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Banner Title</label><input type="text" placeholder="e.g. Eid Special Offer" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"></div>
                            <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Placement</label><select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"><option selected>Homepage Top</option><option>Homepage Mid</option><option>Category Header</option><option>Sidebar Promo</option></select></div>
                            <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Target URL</label><input type="text" placeholder="/collections/winter-sale" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"></div>
                            <div class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-5 text-center cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700/40"><i class="fa-solid fa-cloud-arrow-up text-2xl text-blue-500 mb-1"></i><p class="text-xs text-gray-500 dark:text-gray-400">Upload 1200×400 JPG / PNG / WebP</p></div>
                            <div class="flex items-center justify-between"><span class="text-sm font-medium text-gray-700 dark:text-gray-200">Publish immediately</span><label class="relative inline-flex items-center cursor-pointer"><input type="checkbox" class="sr-only peer" checked><div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div></label></div>
                            <button type="button" class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">Save Banner</button>
                        </div>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
