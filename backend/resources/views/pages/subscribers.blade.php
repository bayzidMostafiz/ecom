@extends('layouts.admin')

@section('title', 'Subscribers')
@section('header', 'Subscribers')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div><h2 class="text-2xl font-bold text-gray-800 dark:text-white">Subscribers</h2><p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage newsletter opt-ins and export mailing lists.</p></div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-download mr-2"></i> Export List</button>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Subscribers</h3><p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">14,820</p><p class="text-sm text-green-500 mt-2">+412 this month</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Active Opt-ins</h3><p class="text-2xl font-bold text-green-600 dark:text-green-400 mt-3">14,290</p><p class="text-sm text-gray-500 mt-2">96.4% deliverable</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Unsubscribed</h3><p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">530</p><p class="text-sm text-gray-500 mt-2">3.6% churn</p></div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <div class="overflow-x-auto"><table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600"><tr><th class="px-6 py-3">Email</th><th class="px-6 py-3">Source</th><th class="px-6 py-3">Joined</th><th class="px-6 py-3">Status</th></tr></thead>
                        <tbody>
                            <tr class="border-b dark:border-gray-700"><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">karim@example.com</td><td class="px-6 py-4">Footer Form</td><td class="px-6 py-4">Dec 30, 2026</td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Subscribed</span></td></tr>
                            <tr class="border-b dark:border-gray-700"><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">farah@example.com</td><td class="px-6 py-4">Checkout Opt-in</td><td class="px-6 py-4">Dec 27, 2026</td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Subscribed</span></td></tr>
                            <tr><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">olduser@example.com</td><td class="px-6 py-4">Popup Offer</td><td class="px-6 py-4">Nov 11, 2026</td><td class="px-6 py-4"><span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Unsubscribed</span></td></tr>
                        </tbody>
                    </table></div>
                </div>
            </div>
@endsection
