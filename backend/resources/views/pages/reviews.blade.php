@extends('layouts.admin')

@section('title', 'Product Reviews')
@section('header', 'Product Reviews')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                
                <!-- Header & Actions -->
                <div class="flex flex-col xl:flex-row xl:items-end justify-between gap-5 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Product Reviews</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Moderate customer feedback, spot product issues, and reply faster.</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="relative">
                            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                            <input type="text" placeholder="Search reviews" class="w-full sm:w-60 pl-9 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm">
                        </div>
                        <select class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 transition-colors text-sm font-medium">
                            <option selected>All Ratings</option>
                            <option>5 Stars</option>
                            <option>4 Stars</option>
                            <option>3 Stars</option>
                            <option>1-2 Stars</option>
                        </select>
                        <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center text-sm font-medium">
                            <i class="fa-solid fa-reply mr-2"></i> Reply Queue
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-4 gap-6 mb-6">
                    <div class="xl:col-span-1 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Average Rating</p>
                        <div class="mt-4 flex items-end gap-3">
                            <span class="text-5xl font-bold text-gray-900 dark:text-white">4.6</span>
                            <span class="text-sm text-gray-500 dark:text-gray-400 mb-2">out of 5</span>
                        </div>
                        <div class="mt-4 text-yellow-400 text-lg">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star-half-stroke"></i>
                        </div>
                        <p class="text-sm text-green-500 mt-4"><i class="fa-solid fa-arrow-trend-up mr-1"></i> +0.3 from last month</p>
                    </div>

                    <div class="xl:col-span-3 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <div class="flex items-center justify-between mb-5">
                            <h3 class="text-lg font-bold text-gray-800 dark:text-white">Rating Distribution</h3>
                            <span class="text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300 px-2 py-1 rounded">2,418 reviews</span>
                        </div>
                        <div class="space-y-4">
                            <div class="grid grid-cols-[60px_1fr_64px] items-center gap-3 text-sm">
                                <span class="text-gray-600 dark:text-gray-300">5 star</span>
                                <div class="h-2 rounded-full bg-gray-100 dark:bg-gray-700 overflow-hidden"><div class="h-full bg-green-500 rounded-full" style="width: 68%;"></div></div>
                                <span class="text-right text-gray-500 dark:text-gray-400">1,644</span>
                            </div>
                            <div class="grid grid-cols-[60px_1fr_64px] items-center gap-3 text-sm">
                                <span class="text-gray-600 dark:text-gray-300">4 star</span>
                                <div class="h-2 rounded-full bg-gray-100 dark:bg-gray-700 overflow-hidden"><div class="h-full bg-blue-500 rounded-full" style="width: 19%;"></div></div>
                                <span class="text-right text-gray-500 dark:text-gray-400">459</span>
                            </div>
                            <div class="grid grid-cols-[60px_1fr_64px] items-center gap-3 text-sm">
                                <span class="text-gray-600 dark:text-gray-300">3 star</span>
                                <div class="h-2 rounded-full bg-gray-100 dark:bg-gray-700 overflow-hidden"><div class="h-full bg-yellow-500 rounded-full" style="width: 8%;"></div></div>
                                <span class="text-right text-gray-500 dark:text-gray-400">193</span>
                            </div>
                            <div class="grid grid-cols-[60px_1fr_64px] items-center gap-3 text-sm">
                                <span class="text-gray-600 dark:text-gray-300">1-2</span>
                                <div class="h-2 rounded-full bg-gray-100 dark:bg-gray-700 overflow-hidden"><div class="h-full bg-red-500 rounded-full" style="width: 5%;"></div></div>
                                <span class="text-right text-gray-500 dark:text-gray-400">122</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
                    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-5">
                            <h3 class="text-lg font-bold text-gray-800 dark:text-white">Moderation Queue</h3>
                            <div class="flex flex-wrap gap-2 text-xs font-medium">
                                <button class="px-3 py-1.5 rounded-md bg-gray-900 text-white dark:bg-blue-600">Pending</button>
                                <button class="px-3 py-1.5 rounded-md bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200">Flagged</button>
                                <button class="px-3 py-1.5 rounded-md bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-200">Needs Reply</button>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div class="border border-gray-100 dark:border-gray-700 rounded-lg p-4">
                                <div class="flex flex-col md:flex-row md:items-start justify-between gap-3">
                                    <div>
                                        <p class="font-semibold text-gray-900 dark:text-white">Wireless Headphones Pro</p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">"Sound is great, but delivery packaging was damaged."</p>
                                    </div>
                                    <span class="text-yellow-400 whitespace-nowrap"><i class="fa-solid fa-star"></i> 3.0</span>
                                </div>
                                <div class="flex flex-wrap gap-2 mt-4">
                                    <button class="px-3 py-1.5 rounded-md bg-green-600 text-white text-xs font-medium">Approve</button>
                                    <button class="px-3 py-1.5 rounded-md bg-blue-600 text-white text-xs font-medium">Reply</button>
                                    <button class="px-3 py-1.5 rounded-md bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-xs font-medium">Escalate</button>
                                </div>
                            </div>
                            <div class="border border-gray-100 dark:border-gray-700 rounded-lg p-4">
                                <div class="flex flex-col md:flex-row md:items-start justify-between gap-3">
                                    <div>
                                        <p class="font-semibold text-gray-900 dark:text-white">Smart Fitness Watch</p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">"Battery drops fast after two days of use."</p>
                                    </div>
                                    <span class="text-yellow-400 whitespace-nowrap"><i class="fa-solid fa-star"></i> 2.0</span>
                                </div>
                                <div class="flex flex-wrap gap-2 mt-4">
                                    <button class="px-3 py-1.5 rounded-md bg-green-600 text-white text-xs font-medium">Approve</button>
                                    <button class="px-3 py-1.5 rounded-md bg-blue-600 text-white text-xs font-medium">Reply</button>
                                    <button class="px-3 py-1.5 rounded-md bg-red-100 dark:bg-red-900/40 text-red-700 dark:text-red-300 text-xs font-medium">Issue</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Review Signals</h3>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-3 rounded-lg bg-green-50 dark:bg-green-900/20">
                                <span class="text-sm font-medium text-gray-800 dark:text-white">Positive sentiment</span>
                                <span class="text-sm font-bold text-green-600 dark:text-green-400">82%</span>
                            </div>
                            <div class="flex items-center justify-between p-3 rounded-lg bg-yellow-50 dark:bg-yellow-900/20">
                                <span class="text-sm font-medium text-gray-800 dark:text-white">Delivery complaints</span>
                                <span class="text-sm font-bold text-yellow-600 dark:text-yellow-400">31</span>
                            </div>
                            <div class="flex items-center justify-between p-3 rounded-lg bg-red-50 dark:bg-red-900/20">
                                <span class="text-sm font-medium text-gray-800 dark:text-white">Quality flags</span>
                                <span class="text-sm font-bold text-red-600 dark:text-red-400">12</span>
                            </div>
                            <div class="flex items-center justify-between p-3 rounded-lg bg-blue-50 dark:bg-blue-900/20">
                                <span class="text-sm font-medium text-gray-800 dark:text-white">Awaiting reply</span>
                                <span class="text-sm font-bold text-blue-600 dark:text-blue-400">18</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reviews Table -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-4">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">Recent Product Reviews</h3>
                        <button class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline text-left md:text-right">Export Reviews</button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Customer</th>
                                    <th scope="col" class="px-6 py-3">Product</th>
                                    <th scope="col" class="px-6 py-3">Rating</th>
                                    <th scope="col" class="px-6 py-3">Review</th>
                                    <th scope="col" class="px-6 py-3">Date</th>
                                    <th scope="col" class="px-6 py-3">Status</th>
                                    <th scope="col" class="px-6 py-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Shamim Rahman</td>
                                    <td class="px-6 py-4">Wireless Headphones Pro</td>
                                    <td class="px-6 py-4 text-yellow-400">★★★★★</td>
                                    <td class="px-6 py-4 max-w-xs truncate">Excellent sound and comfortable fit.</td>
                                    <td class="px-6 py-4">Today</td>
                                    <td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Published</span></td>
                                    <td class="px-6 py-4 text-right"><button class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button><button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-reply"></i></button></td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Anika Tabassum</td>
                                    <td class="px-6 py-4">Cotton Oversized Tee</td>
                                    <td class="px-6 py-4 text-yellow-400">★★★★☆</td>
                                    <td class="px-6 py-4 max-w-xs truncate">Soft fabric, size runs a bit large.</td>
                                    <td class="px-6 py-4">Yesterday</td>
                                    <td class="px-6 py-4"><span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 text-xs font-medium px-2.5 py-1 rounded-full">Replied</span></td>
                                    <td class="px-6 py-4 text-right"><button class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button><button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-reply"></i></button></td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Tariqul Islam</td>
                                    <td class="px-6 py-4">Smart Fitness Watch</td>
                                    <td class="px-6 py-4 text-yellow-400">★★☆☆☆</td>
                                    <td class="px-6 py-4 max-w-xs truncate">Battery performance was disappointing.</td>
                                    <td class="px-6 py-4">2 days ago</td>
                                    <td class="px-6 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-1 rounded-full">Pending</span></td>
                                    <td class="px-6 py-4 text-right"><button class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button><button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-reply"></i></button></td>
                                </tr>
                                <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Nusrat Jahan</td>
                                    <td class="px-6 py-4">Ceramic Coffee Set</td>
                                    <td class="px-6 py-4 text-yellow-400">★★★☆☆</td>
                                    <td class="px-6 py-4 max-w-xs truncate">Nice design, but one cup had a small chip.</td>
                                    <td class="px-6 py-4">3 days ago</td>
                                    <td class="px-6 py-4"><span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300 text-xs font-medium px-2.5 py-1 rounded-full">Flagged</span></td>
                                    <td class="px-6 py-4 text-right"><button class="text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></button><button class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-reply"></i></button></td>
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
