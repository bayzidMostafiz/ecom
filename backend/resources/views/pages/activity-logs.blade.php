@extends('layouts.admin')

@section('title', 'Activity Logs')
@section('header', 'Activity Logs')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div><h2 class="text-2xl font-bold text-gray-800 dark:text-white">Activity Logs</h2><p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Audit trail of admin logins, setting changes, and data updates.</p></div>
                    <button type="button" class="px-4 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 rounded-lg text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-download mr-2"></i> Export Logs</button>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <div class="overflow-x-auto"><table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600"><tr><th class="px-6 py-3">User</th><th class="px-6 py-3">Action</th><th class="px-6 py-3">Module</th><th class="px-6 py-3">IP Address</th><th class="px-6 py-3">Time</th></tr></thead>
                        <tbody>
                            <tr class="border-b dark:border-gray-700"><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Admin User</td><td class="px-6 py-4">Approved vendor #VND-2005</td><td class="px-6 py-4">Vendors</td><td class="px-6 py-4">103.145.12.4</td><td class="px-6 py-4">5 mins ago</td></tr>
                            <tr class="border-b dark:border-gray-700"><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Sadia Rahman</td><td class="px-6 py-4">Updated coupon WINTER25</td><td class="px-6 py-4">Marketing</td><td class="px-6 py-4">103.145.18.2</td><td class="px-6 py-4">42 mins ago</td></tr>
                            <tr><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Mehedi Hasan</td><td class="px-6 py-4">Dispatched shipment #SHP-3091</td><td class="px-6 py-4">Shipping</td><td class="px-6 py-4">103.145.14.9</td><td class="px-6 py-4">2 hours ago</td></tr>
                        </tbody>
                    </table></div>
                </div>
            </div>
@endsection
