@extends('layouts.admin')

@section('title', 'Couriers')
@section('header', 'Couriers')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Couriers</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Connect third-party logistics partners and monitor delivery SLA performance.</p>
                    </div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-plus mr-2"></i> Connect Courier</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <div class="flex items-start justify-between"><div class="flex items-center gap-3"><span class="w-12 h-12 rounded-xl bg-red-100 dark:bg-red-900/40 text-red-600 dark:text-red-400 font-bold flex items-center justify-center">PE</span><div><h3 class="font-bold text-gray-800 dark:text-white">Pathao Express</h3><p class="text-xs text-gray-500 dark:text-gray-400">API Connected • 84 active parcels</p></div></div><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span></div>
                        <div class="grid grid-cols-3 gap-3 mt-5 pt-4 border-t border-gray-100 dark:border-gray-700 text-center"><div><p class="font-bold text-gray-800 dark:text-white">97.4%</p><p class="text-xs text-gray-500">On-Time</p></div><div><p class="font-bold text-gray-800 dark:text-white">1.2d</p><p class="text-xs text-gray-500">Avg ETA</p></div><div><p class="font-bold text-gray-800 dark:text-white">1.1%</p><p class="text-xs text-gray-500">Return</p></div></div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <div class="flex items-start justify-between"><div class="flex items-center gap-3"><span class="w-12 h-12 rounded-xl bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400 font-bold flex items-center justify-center">SF</span><div><h3 class="font-bold text-gray-800 dark:text-white">Steadfast Courier</h3><p class="text-xs text-gray-500 dark:text-gray-400">API Connected • 62 active parcels</p></div></div><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span></div>
                        <div class="grid grid-cols-3 gap-3 mt-5 pt-4 border-t border-gray-100 dark:border-gray-700 text-center"><div><p class="font-bold text-gray-800 dark:text-white">96.1%</p><p class="text-xs text-gray-500">On-Time</p></div><div><p class="font-bold text-gray-800 dark:text-white">1.6d</p><p class="text-xs text-gray-500">Avg ETA</p></div><div><p class="font-bold text-gray-800 dark:text-white">1.8%</p><p class="text-xs text-gray-500">Return</p></div></div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <div class="flex items-start justify-between"><div class="flex items-center gap-3"><span class="w-12 h-12 rounded-xl bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 font-bold flex items-center justify-center">RX</span><div><h3 class="font-bold text-gray-800 dark:text-white">RedX</h3><p class="text-xs text-gray-500 dark:text-gray-400">API Connected • 28 active parcels</p></div></div><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span></div>
                        <div class="grid grid-cols-3 gap-3 mt-5 pt-4 border-t border-gray-100 dark:border-gray-700 text-center"><div><p class="font-bold text-gray-800 dark:text-white">94.8%</p><p class="text-xs text-gray-500">On-Time</p></div><div><p class="font-bold text-gray-800 dark:text-white">2.1d</p><p class="text-xs text-gray-500">Avg ETA</p></div><div><p class="font-bold text-gray-800 dark:text-white">2.4%</p><p class="text-xs text-gray-500">Return</p></div></div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <div class="flex items-start justify-between"><div class="flex items-center gap-3"><span class="w-12 h-12 rounded-xl bg-yellow-100 dark:bg-yellow-900/40 text-yellow-700 dark:text-yellow-300 font-bold flex items-center justify-center">DHL</span><div><h3 class="font-bold text-gray-800 dark:text-white">DHL Express</h3><p class="text-xs text-gray-500 dark:text-gray-400">International • 12 active parcels</p></div></div><span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Global</span></div>
                        <div class="grid grid-cols-3 gap-3 mt-5 pt-4 border-t border-gray-100 dark:border-gray-700 text-center"><div><p class="font-bold text-gray-800 dark:text-white">98.9%</p><p class="text-xs text-gray-500">On-Time</p></div><div><p class="font-bold text-gray-800 dark:text-white">3.4d</p><p class="text-xs text-gray-500">Avg ETA</p></div><div><p class="font-bold text-gray-800 dark:text-white">0.4%</p><p class="text-xs text-gray-500">Return</p></div></div>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
