@extends('layouts.admin')

@section('title', 'FAQs')
@section('header', 'FAQs')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">FAQs</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage frequently asked questions to reduce repetitive support tickets.</p>
                    </div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-plus mr-2"></i> Add FAQ</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total FAQs</h3><div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-circle-question"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">32</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">4 categories</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Published</h3><div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-check"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">28</p><p class="text-sm text-green-500 mt-2">Visible on site</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Helpful Votes</h3><div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-thumbs-up"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">94.2%</p><p class="text-sm text-green-500 mt-2">1,420 positive</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Top Category</h3><div class="bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 rounded-lg p-2"><i class="fa-solid fa-truck-fast"></i></div></div><p class="text-xl font-bold text-gray-800 dark:text-white mt-4">Shipping</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">12 questions</p></div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 space-y-3">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-3">Published Questions</h3>
                        <details open class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                            <summary class="font-semibold text-gray-800 dark:text-white cursor-pointer flex items-center justify-between text-sm"><span>How long does delivery take inside Dhaka?</span><span class="bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 text-xs font-medium px-2 py-0.5 rounded ml-2">Shipping</span></summary>
                            <p class="text-sm text-gray-600 dark:text-gray-300 mt-3 leading-relaxed">Standard delivery inside Dhaka takes 24 to 48 hours. Express same-day delivery is available for orders placed before 12:00 PM.</p>
                        </details>
                        <details class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                            <summary class="font-semibold text-gray-800 dark:text-white cursor-pointer flex items-center justify-between text-sm"><span>What is the return & refund policy?</span><span class="bg-purple-100 dark:bg-purple-900/50 text-purple-700 dark:text-purple-300 text-xs font-medium px-2 py-0.5 rounded ml-2">Returns</span></summary>
                            <p class="text-sm text-gray-600 dark:text-gray-300 mt-3 leading-relaxed">Unused items in original packaging can be returned within 7 days of delivery. Refunds process within 3–5 business days after inspection.</p>
                        </details>
                        <details class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                            <summary class="font-semibold text-gray-800 dark:text-white cursor-pointer flex items-center justify-between text-sm"><span>Which payment methods are supported?</span><span class="bg-green-100 dark:bg-green-900/50 text-green-700 dark:text-green-300 text-xs font-medium px-2 py-0.5 rounded ml-2">Payments</span></summary>
                            <p class="text-sm text-gray-600 dark:text-gray-300 mt-3 leading-relaxed">We accept Cash on Delivery, bKash, Nagad, Visa, Mastercard, and local bank transfers through our secure checkout.</p>
                        </details>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Add New FAQ</h3>
                        <div class="space-y-4">
                            <input type="text" placeholder="Enter question" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                            <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"><option selected>Shipping</option><option>Returns</option><option>Payments</option><option>Account</option></select>
                            <textarea rows="4" placeholder="Write a clear answer..." class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"></textarea>
                            <button type="button" class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">Publish FAQ</button>
                        </div>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
