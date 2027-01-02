@extends('layouts.admin')

@section('title', 'CMS Pages')
@section('header', 'CMS Pages')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">CMS Pages</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage static storefront pages like About Us, Policies, and Contact info.</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="relative"><i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i><input type="text" placeholder="Search pages" class="w-full sm:w-56 pl-9 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"></div>
                        <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium"><i class="fa-solid fa-plus mr-2"></i> Create Page</button>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Pages</h3><div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-file-lines"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">12</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Core storefront info</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Published</h3><div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-globe"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">10</p><p class="text-sm text-green-500 mt-2">Live & indexed</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Drafts</h3><div class="bg-yellow-100 dark:bg-yellow-900/40 text-yellow-600 dark:text-yellow-400 rounded-lg p-2"><i class="fa-solid fa-pen-ruler"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">2</p><p class="text-sm text-yellow-500 mt-2">Pending review</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Last Updated</h3><div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-clock-rotate-left"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">2d ago</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Return Policy</p></div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Static Pages Directory</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                <tr><th class="px-6 py-3">Page Title</th><th class="px-6 py-3">URL Slug</th><th class="px-6 py-3">Author</th><th class="px-6 py-3">Last Updated</th><th class="px-6 py-3">Status</th><th class="px-6 py-3 text-right">Action</th></tr>
                            </thead>
                            <tbody>
                                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700"><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">About Us</td><td class="px-6 py-4 text-blue-600 dark:text-blue-400">/about-us</td><td class="px-6 py-4">Admin User</td><td class="px-6 py-4">Dec 22, 2026</td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Published</span></td><td class="px-6 py-4 text-right whitespace-nowrap"><button type="button" class="text-gray-500 hover:text-blue-600 mr-3"><i class="fa-solid fa-eye"></i></button><button type="button" class="text-gray-500 hover:text-green-600 mr-3"><i class="fa-solid fa-pen-to-square"></i></button><button type="button" class="text-gray-500 hover:text-red-500"><i class="fa-solid fa-trash"></i></button></td></tr>
                                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700"><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Privacy Policy</td><td class="px-6 py-4 text-blue-600 dark:text-blue-400">/privacy-policy</td><td class="px-6 py-4">Admin User</td><td class="px-6 py-4">Dec 18, 2026</td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Published</span></td><td class="px-6 py-4 text-right whitespace-nowrap"><button type="button" class="text-gray-500 hover:text-blue-600 mr-3"><i class="fa-solid fa-eye"></i></button><button type="button" class="text-gray-500 hover:text-green-600 mr-3"><i class="fa-solid fa-pen-to-square"></i></button><button type="button" class="text-gray-500 hover:text-red-500"><i class="fa-solid fa-trash"></i></button></td></tr>
                                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700"><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Return & Refund Policy</td><td class="px-6 py-4 text-blue-600 dark:text-blue-400">/return-policy</td><td class="px-6 py-4">Admin User</td><td class="px-6 py-4">Dec 29, 2026</td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Published</span></td><td class="px-6 py-4 text-right whitespace-nowrap"><button type="button" class="text-gray-500 hover:text-blue-600 mr-3"><i class="fa-solid fa-eye"></i></button><button type="button" class="text-gray-500 hover:text-green-600 mr-3"><i class="fa-solid fa-pen-to-square"></i></button><button type="button" class="text-gray-500 hover:text-red-500"><i class="fa-solid fa-trash"></i></button></td></tr>
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700"><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Wholesale Partnership</td><td class="px-6 py-4 text-blue-600 dark:text-blue-400">/wholesale</td><td class="px-6 py-4">Admin User</td><td class="px-6 py-4">Dec 27, 2026</td><td class="px-6 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-1 rounded-full">Draft</span></td><td class="px-6 py-4 text-right whitespace-nowrap"><button type="button" class="text-gray-500 hover:text-blue-600 mr-3"><i class="fa-solid fa-eye"></i></button><button type="button" class="text-gray-500 hover:text-green-600 mr-3"><i class="fa-solid fa-pen-to-square"></i></button><button type="button" class="text-gray-500 hover:text-red-500"><i class="fa-solid fa-trash"></i></button></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
