@extends('layouts.admin')

@section('title', 'Testimonials')
@section('header', 'Testimonials')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Testimonials</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Curate verified customer quotes to feature on the homepage and landing pages.</p>
                    </div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-plus mr-2"></i> Add Testimonial</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Quotes</h3><div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-quote-left"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">28</p><p class="text-sm text-green-500 mt-2">+4 this month</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Featured Live</h3><div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-star"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">12</p><p class="text-sm text-green-500 mt-2">Shown on homepage</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Pending Review</h3><div class="bg-yellow-100 dark:bg-yellow-900/40 text-yellow-600 dark:text-yellow-400 rounded-lg p-2"><i class="fa-solid fa-clock"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">5</p><p class="text-sm text-yellow-500 mt-2">Awaiting approval</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Avg. Rating</h3><div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-heart"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">4.9</p><p class="text-sm text-yellow-400 mt-2"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></p></div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    <div class="xl:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                            <div class="flex items-center justify-between mb-3"><div class="text-yellow-400 text-sm"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2 py-0.5 rounded-full">Featured</span></div>
                            <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">"Fastest delivery I have experienced in Dhaka. Product packaging was spotless and exactly as described!"</p>
                            <div class="flex items-center gap-3 mt-5 pt-4 border-t border-gray-100 dark:border-gray-700"><span class="w-9 h-9 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center">KA</span><div><p class="text-sm font-semibold text-gray-800 dark:text-white">Karim Ahmed</p><p class="text-xs text-gray-500 dark:text-gray-400">Dhaka, BD</p></div></div>
                        </div>
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                            <div class="flex items-center justify-between mb-3"><div class="text-yellow-400 text-sm"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2 py-0.5 rounded-full">Featured</span></div>
                            <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">"Genuine products and super helpful customer support. My go-to online store for electronics and gifts."</p>
                            <div class="flex items-center gap-3 mt-5 pt-4 border-t border-gray-100 dark:border-gray-700"><span class="w-9 h-9 rounded-full bg-emerald-600 text-white text-xs font-bold flex items-center justify-center">FK</span><div><p class="text-sm font-semibold text-gray-800 dark:text-white">Farah Khan</p><p class="text-xs text-gray-500 dark:text-gray-400">Chattogram, BD</p></div></div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Add Testimonial</h3>
                        <div class="space-y-4">
                            <input type="text" placeholder="Customer name" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                            <div class="grid grid-cols-2 gap-3">
                                <input type="text" placeholder="City / Role" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"><option selected>5 Stars</option><option>4 Stars</option><option>3 Stars</option></select>
                            </div>
                            <textarea rows="3" placeholder="Customer quote..." class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"></textarea>
                            <div class="flex items-center justify-between"><span class="text-sm font-medium text-gray-700 dark:text-gray-200">Feature on homepage</span><label class="relative inline-flex items-center cursor-pointer"><input type="checkbox" class="sr-only peer" checked><div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div></label></div>
                            <button type="button" class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">Save Testimonial</button>
                        </div>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
