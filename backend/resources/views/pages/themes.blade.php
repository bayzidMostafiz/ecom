@extends('layouts.admin')

@section('title', 'Themes')
@section('header', 'Themes')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div><h2 class="text-2xl font-bold text-gray-800 dark:text-white">Themes</h2><p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Switch storefront appearance, brand colors, and typography presets.</p></div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-upload mr-2"></i> Upload Theme</button>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border-2 border-blue-500 overflow-hidden"><div class="h-32 bg-gradient-to-br from-blue-600 to-indigo-700 flex items-center justify-center text-white font-heading font-bold text-xl">eBazaar Modern</div><div class="p-5 flex items-center justify-between"><div><p class="font-bold text-gray-800 dark:text-white">Default Store</p><p class="text-xs text-green-500">Active Theme</p></div><button type="button" class="px-3 py-1.5 bg-blue-600 text-white rounded-lg text-xs font-medium">Customize</button></div></div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden"><div class="h-32 bg-gradient-to-br from-gray-800 to-gray-950 flex items-center justify-center text-white font-heading font-bold text-xl">Minimal Dark</div><div class="p-5 flex items-center justify-between"><div><p class="font-bold text-gray-800 dark:text-white">Sleek Tech</p><p class="text-xs text-gray-400">Installed</p></div><button type="button" class="px-3 py-1.5 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 rounded-lg text-xs font-medium">Activate</button></div></div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden"><div class="h-32 bg-gradient-to-br from-emerald-500 to-teal-700 flex items-center justify-center text-white font-heading font-bold text-xl">Fresh Market</div><div class="p-5 flex items-center justify-between"><div><p class="font-bold text-gray-800 dark:text-white">Organic Clean</p><p class="text-xs text-gray-400">Installed</p></div><button type="button" class="px-3 py-1.5 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 rounded-lg text-xs font-medium">Activate</button></div></div>
                </div>
            </div>
@endsection
