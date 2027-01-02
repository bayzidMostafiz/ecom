@extends('layouts.admin')

@section('title', 'Vendor Requests')
@section('header', 'Vendor Requests')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <!-- Header & Actions -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Vendor Requests</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Verify new seller applications, trade documents, and store profiles.</p>
                    </div>
                    <select class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm font-medium self-start lg:self-auto"><option selected>Pending Only</option><option>Under Review</option><option>Approved</option><option>Rejected</option></select>
                </div>

                <!-- Stat Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Pending Requests</h3><div class="bg-yellow-100 dark:bg-yellow-900/40 text-yellow-600 dark:text-yellow-400 rounded-lg p-2"><i class="fa-solid fa-hourglass-half"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">12</p><p class="text-sm text-yellow-500 mt-2">4 submitted today</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Under Review</h3><div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-file-shield"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">5</p><p class="text-sm text-blue-500 mt-2">Docs verifying</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Approved This Month</h3><div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-circle-check"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">18</p><p class="text-sm text-green-500 mt-2">+28% vs last month</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Rejected</h3><div class="bg-red-100 dark:bg-red-900/40 text-red-600 dark:text-red-400 rounded-lg p-2"><i class="fa-solid fa-ban"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">3</p><p class="text-sm text-red-500 mt-2">Incomplete documents</p></div>
                </div>

                <!-- Application Cards -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3"><span class="w-11 h-11 rounded-lg bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 font-bold flex items-center justify-center">GP</span><div><h3 class="font-bold text-gray-800 dark:text-white">Gadget Planet</h3><p class="text-xs text-gray-500 dark:text-gray-400">Owner: Mehedi Hasan • Electronics</p></div></div>
                            <span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Pending</span>
                        </div>
                        <div class="flex flex-wrap gap-2 mt-4 text-xs"><span class="bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-300 px-2.5 py-1 rounded"><i class="fa-solid fa-check mr-1"></i>NID Verified</span><span class="bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-300 px-2.5 py-1 rounded"><i class="fa-solid fa-check mr-1"></i>Trade License</span><span class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 px-2.5 py-1 rounded">Dhaka, BD</span></div>
                        <div class="flex flex-wrap gap-2 mt-5 pt-4 border-t border-gray-100 dark:border-gray-700"><button type="button" class="px-4 py-1.5 bg-green-600 text-white rounded-lg hover:bg-green-700 text-xs font-medium">Approve Store</button><button type="button" class="px-4 py-1.5 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 text-xs font-medium">View Docs</button><button type="button" class="px-4 py-1.5 bg-red-600 text-white rounded-lg hover:bg-red-700 text-xs font-medium ml-auto">Reject</button></div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3"><span class="w-11 h-11 rounded-lg bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 font-bold flex items-center justify-center">US</span><div><h3 class="font-bold text-gray-800 dark:text-white">Urban Style Wear</h3><p class="text-xs text-gray-500 dark:text-gray-400">Owner: Lamia Akter • Fashion</p></div></div>
                            <span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Under Review</span>
                        </div>
                        <div class="flex flex-wrap gap-2 mt-4 text-xs"><span class="bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-300 px-2.5 py-1 rounded"><i class="fa-solid fa-check mr-1"></i>NID Verified</span><span class="bg-yellow-100 dark:bg-yellow-900/40 text-yellow-700 dark:text-yellow-300 px-2.5 py-1 rounded"><i class="fa-solid fa-clock mr-1"></i>Bank Pending</span><span class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 px-2.5 py-1 rounded">Chattogram, BD</span></div>
                        <div class="flex flex-wrap gap-2 mt-5 pt-4 border-t border-gray-100 dark:border-gray-700"><button type="button" class="px-4 py-1.5 bg-green-600 text-white rounded-lg hover:bg-green-700 text-xs font-medium">Approve Store</button><button type="button" class="px-4 py-1.5 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 text-xs font-medium">View Docs</button><button type="button" class="px-4 py-1.5 bg-red-600 text-white rounded-lg hover:bg-red-700 text-xs font-medium ml-auto">Reject</button></div>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
