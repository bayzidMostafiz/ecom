@extends('layouts.admin')

@section('title', 'Header')
@section('header', 'Header')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
                <div class="mb-6"><h2 class="text-2xl font-bold text-gray-800 dark:text-white">Header Customization</h2><p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Configure announcement bar, sticky header, search bar, and logo layout.</p></div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 max-w-3xl space-y-4">
                    <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Announcement Bar Text</label><input type="text" value="Free Delivery Inside Dhaka on Orders Over $50! Use Code: FREESHIP" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-sm"></div>
                    <div class="flex items-center justify-between"><span class="text-sm font-medium text-gray-700 dark:text-gray-200">Enable sticky navbar</span><label class="relative inline-flex items-center cursor-pointer"><input type="checkbox" class="sr-only peer" checked><div class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div></label></div>
                    <div class="flex items-center justify-between"><span class="text-sm font-medium text-gray-700 dark:text-gray-200">Show top announcement bar</span><label class="relative inline-flex items-center cursor-pointer"><input type="checkbox" class="sr-only peer" checked><div class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div></label></div>
                    <button type="button" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium">Save Header</button>
                </div>
            </div>
@endsection
