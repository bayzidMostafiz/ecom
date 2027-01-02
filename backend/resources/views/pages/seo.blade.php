@extends('layouts.admin')

@section('title', 'SEO Settings')
@section('header', 'SEO Settings')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
                <div class="mb-6"><h2 class="text-2xl font-bold text-gray-800 dark:text-white">SEO Settings</h2><p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Optimize meta titles, descriptions, sitemaps, and social sharing tags.</p></div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 max-w-3xl space-y-4">
                    <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Global Meta Title</label><input type="text" value="eBazaar — Online Shopping for Electronics, Fashion & More" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-sm"></div>
                    <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Meta Description</label><textarea rows="3" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-sm">Shop authentic gadgets, apparel, skincare, and home essentials with fast delivery across Bangladesh.</textarea></div>
                    <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Google Analytics ID</label><input type="text" placeholder="G-XXXXXXXXXX" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-sm"></div>
                    <div class="flex items-center justify-between"><span class="text-sm font-medium text-gray-700 dark:text-gray-200">Auto-generate sitemap.xml</span><label class="relative inline-flex items-center cursor-pointer"><input type="checkbox" class="sr-only peer" checked><div class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div></label></div>
                    <button type="button" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium">Save SEO Config</button>
                </div>
            </div>
@endsection
