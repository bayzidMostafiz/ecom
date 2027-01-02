@extends('layouts.admin')

@section('title', 'Live Chat')
@section('header', 'Live Chat')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
                <div class="mb-6"><h2 class="text-2xl font-bold text-gray-800 dark:text-white">Live Chat</h2><p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Respond to shoppers in real time across web and mobile chat widgets.</p></div>
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-4 space-y-2">
                        <div class="p-3 rounded-lg bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 cursor-pointer"><div class="flex justify-between"><span class="font-semibold text-sm text-gray-900 dark:text-white">Karim Ahmed</span><span class="text-xs text-blue-600">Now</span></div><p class="text-xs text-gray-500 truncate mt-0.5">Is the black headphone in stock?</p></div>
                        <div class="p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50 cursor-pointer"><div class="flex justify-between"><span class="font-semibold text-sm text-gray-900 dark:text-white">Farah Khan</span><span class="text-xs text-gray-400">5m</span></div><p class="text-xs text-gray-500 truncate mt-0.5">Thanks for the quick update!</p></div>
                        <div class="p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50 cursor-pointer"><div class="flex justify-between"><span class="font-semibold text-sm text-gray-900 dark:text-white">Nabil Rahman</span><span class="text-xs text-gray-400">18m</span></div><p class="text-xs text-gray-500 truncate mt-0.5">Can I get wholesale rates?</p></div>
                    </div>
                    <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 flex flex-col justify-between min-h-[380px]">
                        <div class="space-y-4">
                            <div class="border-b border-gray-100 dark:border-gray-700 pb-3 flex justify-between items-center"><div><p class="font-bold text-gray-800 dark:text-white">Karim Ahmed</p><p class="text-xs text-green-500">Online</p></div></div>
                            <div class="bg-gray-100 dark:bg-gray-700 p-3 rounded-lg max-w-sm text-sm text-gray-800 dark:text-gray-200">Hi! Is the Wireless Headphones Pro (Black) currently in stock?</div>
                            <div class="bg-blue-600 text-white p-3 rounded-lg max-w-sm text-sm ml-auto">Yes Karim! We have 32 units ready for same-day dispatch inside Dhaka.</div>
                        </div>
                        <div class="flex gap-2 mt-6 pt-4 border-t border-gray-100 dark:border-gray-700"><input type="text" placeholder="Type a message..." class="flex-1 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-sm"><button type="button" class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium">Send</button></div>
                    </div>
                </div>
            </div>
@endsection
