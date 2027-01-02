@extends('layouts.admin')

@section('title', 'Menus')
@section('header', 'Menus')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div><h2 class="text-2xl font-bold text-gray-800 dark:text-white">Navigation Menus</h2><p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage top navbar, mega-menu links, and footer navigation trees.</p></div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-plus mr-2"></i> Add Menu Item</button>
                </div>
                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 space-y-3">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-3">Main Header Menu</h3>
                        <div class="p-3.5 rounded-lg border border-gray-200 dark:border-gray-700 flex items-center justify-between"><span class="font-medium text-gray-800 dark:text-white">Home</span><span class="text-xs text-gray-400">/</span></div>
                        <div class="p-3.5 rounded-lg border border-gray-200 dark:border-gray-700 flex items-center justify-between"><span class="font-medium text-gray-800 dark:text-white">Shop All</span><span class="text-xs text-gray-400">/products</span></div>
                        <div class="p-3.5 rounded-lg border border-gray-200 dark:border-gray-700 flex items-center justify-between"><span class="font-medium text-gray-800 dark:text-white">Flash Deals</span><span class="text-xs text-gray-400">/flash-sales</span></div>
                        <div class="p-3.5 rounded-lg border border-gray-200 dark:border-gray-700 flex items-center justify-between"><span class="font-medium text-gray-800 dark:text-white">Blog</span><span class="text-xs text-gray-400">/blogs</span></div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Add Link</h3>
                        <div class="space-y-4">
                            <input type="text" placeholder="Label (e.g. Contact)" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-sm">
                            <input type="text" placeholder="URL (e.g. /contact)" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-sm">
                            <button type="button" class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium">Add to Menu</button>
                        </div>
                    </div>
                </div>
            </div>
@endsection
