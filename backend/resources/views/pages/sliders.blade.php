@extends('layouts.admin')

@section('title', 'Sliders')
@section('header', 'Sliders')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Sliders</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Configure homepage hero slides, captions, CTA buttons, and display order.</p>
                    </div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-plus mr-2"></i> Add Slide</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Slides</h3><div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-images"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">5</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Homepage hero</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Active Slides</h3><div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-play"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">4</p><p class="text-sm text-green-500 mt-2">1 draft hidden</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Avg. CTR</h3><div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-chart-line"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">6.2%</p><p class="text-sm text-green-500 mt-2">+1.1% this month</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Autoplay Delay</h3><div class="bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 rounded-lg p-2"><i class="fa-solid fa-clock"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">5.0s</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Smooth fade</p></div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 space-y-4">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-2">Hero Slider Sequence</h3>
                        <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-4 rounded-xl border border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-700/30">
                            <div class="w-full sm:w-32 h-20 rounded-lg bg-gradient-to-br from-blue-600 to-cyan-500 flex items-center justify-center text-white font-bold text-lg shrink-0">01</div>
                            <div class="flex-1"><div class="flex flex-wrap items-center gap-2"><p class="font-bold text-gray-800 dark:text-white">Next-Gen Smart Gadgets</p><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2 py-0.5 rounded-full">Active</span></div><p class="text-xs text-gray-500 dark:text-gray-400 mt-1">CTA: "Shop Electronics" → /electronics</p></div>
                            <div class="flex items-center gap-2 text-gray-500"><button type="button" class="hover:text-blue-600 p-1.5"><i class="fa-solid fa-arrow-up"></i></button><button type="button" class="hover:text-blue-600 p-1.5"><i class="fa-solid fa-arrow-down"></i></button><button type="button" class="hover:text-green-600 p-1.5"><i class="fa-solid fa-pen-to-square"></i></button></div>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-4 rounded-xl border border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-700/30">
                            <div class="w-full sm:w-32 h-20 rounded-lg bg-gradient-to-br from-purple-600 to-fuchsia-500 flex items-center justify-center text-white font-bold text-lg shrink-0">02</div>
                            <div class="flex-1"><div class="flex flex-wrap items-center gap-2"><p class="font-bold text-gray-800 dark:text-white">Winter Style Essentials</p><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2 py-0.5 rounded-full">Active</span></div><p class="text-xs text-gray-500 dark:text-gray-400 mt-1">CTA: "Explore Fashion" → /fashion</p></div>
                            <div class="flex items-center gap-2 text-gray-500"><button type="button" class="hover:text-blue-600 p-1.5"><i class="fa-solid fa-arrow-up"></i></button><button type="button" class="hover:text-blue-600 p-1.5"><i class="fa-solid fa-arrow-down"></i></button><button type="button" class="hover:text-green-600 p-1.5"><i class="fa-solid fa-pen-to-square"></i></button></div>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-4 rounded-xl border border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-700/30">
                            <div class="w-full sm:w-32 h-20 rounded-lg bg-gradient-to-br from-emerald-600 to-teal-500 flex items-center justify-center text-white font-bold text-lg shrink-0">03</div>
                            <div class="flex-1"><div class="flex flex-wrap items-center gap-2"><p class="font-bold text-gray-800 dark:text-white">Home Makeover Picks</p><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2 py-0.5 rounded-full">Draft</span></div><p class="text-xs text-gray-500 dark:text-gray-400 mt-1">CTA: "View Collection" → /home-living</p></div>
                            <div class="flex items-center gap-2 text-gray-500"><button type="button" class="hover:text-blue-600 p-1.5"><i class="fa-solid fa-arrow-up"></i></button><button type="button" class="hover:text-blue-600 p-1.5"><i class="fa-solid fa-arrow-down"></i></button><button type="button" class="hover:text-green-600 p-1.5"><i class="fa-solid fa-pen-to-square"></i></button></div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Slider Settings</h3>
                        <div class="space-y-4">
                            <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Slide Heading</label><input type="text" placeholder="Enter headline..." class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"></div>
                            <div class="grid grid-cols-2 gap-3">
                                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Button Label</label><input type="text" placeholder="Shop Now" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"></div>
                                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Speed (sec)</label><input type="number" value="5" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"></div>
                            </div>
                            <div class="flex items-center justify-between pt-1"><span class="text-sm font-medium text-gray-700 dark:text-gray-200">Autoplay carousel</span><label class="relative inline-flex items-center cursor-pointer"><input type="checkbox" class="sr-only peer" checked><div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div></label></div>
                            <button type="button" class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">Save Slider Changes</button>
                        </div>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
