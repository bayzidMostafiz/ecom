@extends('layouts.admin')

@section('title', 'Messages')
@section('header', 'Messages')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
                <div class="mb-6"><h2 class="text-2xl font-bold text-gray-800 dark:text-white">Messages Inbox</h2><p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Read contact form submissions and direct inquiries.</p></div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 divide-y divide-gray-100 dark:divide-gray-700">
                    <div class="p-5 hover:bg-gray-50 dark:hover:bg-gray-700/40 flex flex-col sm:flex-row sm:items-center justify-between gap-2"><div><p class="font-semibold text-gray-900 dark:text-white">Wholesale Inquiry — Corporate Gifts</p><p class="text-xs text-gray-500 dark:text-gray-400 mt-1">tanvir@corp.bd • Looking to order 150 branded mugs...</p></div><span class="text-xs text-blue-600 font-semibold whitespace-nowrap">Unread • 14m ago</span></div>
                    <div class="p-5 hover:bg-gray-50 dark:hover:bg-gray-700/40 flex flex-col sm:flex-row sm:items-center justify-between gap-2"><div><p class="font-semibold text-gray-900 dark:text-white">Partnership Request</p><p class="text-xs text-gray-500 dark:text-gray-400 mt-1">sadia@influencer.io • Interested in joining affiliate program.</p></div><span class="text-xs text-gray-400 whitespace-nowrap">3h ago</span></div>
                    <div class="p-5 hover:bg-gray-50 dark:hover:bg-gray-700/40 flex flex-col sm:flex-row sm:items-center justify-between gap-2"><div><p class="font-semibold text-gray-900 dark:text-white">Courier Delivery Feedback</p><p class="text-xs text-gray-500 dark:text-gray-400 mt-1">rahim@example.com • Fast rider delivery, thank you!</p></div><span class="text-xs text-gray-400 whitespace-nowrap">Yesterday</span></div>
                </div>
            </div>
@endsection
