@extends('layouts.admin')

@section('title', 'Blogs')
@section('header', 'Blogs')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Blogs</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Publish buying guides, product stories, and SEO content to drive organic traffic.</p>
                    </div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-pen-nib mr-2"></i> New Post</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Posts</h3><div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-newspaper"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">48</p><p class="text-sm text-green-500 mt-2">+6 this month</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Published</h3><div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-circle-check"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">41</p><p class="text-sm text-green-500 mt-2">85.4% live</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Views</h3><div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-eye"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">34.2k</p><p class="text-sm text-green-500 mt-2">+22% organic</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Drafts</h3><div class="bg-yellow-100 dark:bg-yellow-900/40 text-yellow-600 dark:text-yellow-400 rounded-lg p-2"><i class="fa-solid fa-file-pen"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">7</p><p class="text-sm text-yellow-500 mt-2">In progress</p></div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 space-y-4">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-2">Recent Articles</h3>
                        <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-4 rounded-xl border border-gray-100 dark:border-gray-700">
                            <div class="w-full sm:w-24 h-16 rounded-lg bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white shrink-0"><i class="fa-solid fa-headphones text-xl"></i></div>
                            <div class="flex-1"><p class="font-bold text-gray-800 dark:text-white">Top 10 Wireless Earbuds of 2026</p><p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Tech Guide • 4,820 views • Dec 28, 2026</p></div>
                            <span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full self-start sm:self-center">Published</span>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-4 rounded-xl border border-gray-100 dark:border-gray-700">
                            <div class="w-full sm:w-24 h-16 rounded-lg bg-gradient-to-br from-purple-500 to-pink-600 flex items-center justify-center text-white shrink-0"><i class="fa-solid fa-shirt text-xl"></i></div>
                            <div class="flex-1"><p class="font-bold text-gray-800 dark:text-white">Winter Layering Style Guide</p><p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Fashion • 3,190 views • Dec 22, 2026</p></div>
                            <span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full self-start sm:self-center">Published</span>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-4 rounded-xl border border-gray-100 dark:border-gray-700">
                            <div class="w-full sm:w-24 h-16 rounded-lg bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white shrink-0"><i class="fa-solid fa-spa text-xl"></i></div>
                            <div class="flex-1"><p class="font-bold text-gray-800 dark:text-white">Skincare Routine for Dry Weather</p><p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Beauty • Draft • Dec 30, 2026</p></div>
                            <span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-0.5 rounded-full self-start sm:self-center">Draft</span>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Quick Draft</h3>
                        <div class="space-y-4">
                            <input type="text" placeholder="Post title" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                            <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"><option selected>Tech Guide</option><option>Fashion</option><option>Beauty</option><option>Announcements</option></select>
                            <textarea rows="4" placeholder="Write a short excerpt or outline..." class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"></textarea>
                            <button type="button" class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">Save Draft</button>
                        </div>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
