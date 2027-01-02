@extends('layouts.admin')

@section('title', 'Shipping Zones')
@section('header', 'Shipping Zones')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Shipping Zones</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Group delivery regions and assign ETA targets and courier coverage.</p>
                    </div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-plus mr-2"></i> Add Zone</button>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Delivery Zones</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600"><tr><th class="px-4 py-3">Zone Name</th><th class="px-4 py-3">Coverage</th><th class="px-4 py-3">Est. Time</th><th class="px-4 py-3">Base Rate</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Action</th></tr></thead>
                                <tbody>
                                    <tr class="border-b dark:border-gray-700"><td class="px-4 py-4 font-medium text-gray-900 dark:text-white">Inside Dhaka</td><td class="px-4 py-4">Dhaka Metro Areas</td><td class="px-4 py-4">24–48 hrs</td><td class="px-4 py-4 font-semibold">$3.50</td><td class="px-4 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span></td><td class="px-4 py-4 text-right"><button type="button" class="text-gray-500 hover:text-blue-600 mr-2"><i class="fa-solid fa-pen-to-square"></i></button><button type="button" class="text-gray-500 hover:text-red-500"><i class="fa-solid fa-trash"></i></button></td></tr>
                                    <tr class="border-b dark:border-gray-700"><td class="px-4 py-4 font-medium text-gray-900 dark:text-white">Dhaka Suburbs</td><td class="px-4 py-4">Savar, Gazipur, Keraniganj</td><td class="px-4 py-4">1–2 days</td><td class="px-4 py-4 font-semibold">$4.50</td><td class="px-4 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span></td><td class="px-4 py-4 text-right"><button type="button" class="text-gray-500 hover:text-blue-600 mr-2"><i class="fa-solid fa-pen-to-square"></i></button><button type="button" class="text-gray-500 hover:text-red-500"><i class="fa-solid fa-trash"></i></button></td></tr>
                                    <tr class="border-b dark:border-gray-700"><td class="px-4 py-4 font-medium text-gray-900 dark:text-white">Major Divisions</td><td class="px-4 py-4">Chattogram, Sylhet, Rajshahi</td><td class="px-4 py-4">2–3 days</td><td class="px-4 py-4 font-semibold">$5.50</td><td class="px-4 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span></td><td class="px-4 py-4 text-right"><button type="button" class="text-gray-500 hover:text-blue-600 mr-2"><i class="fa-solid fa-pen-to-square"></i></button><button type="button" class="text-gray-500 hover:text-red-500"><i class="fa-solid fa-trash"></i></button></td></tr>
                                    <tr><td class="px-4 py-4 font-medium text-gray-900 dark:text-white">Nationwide Remote</td><td class="px-4 py-4">All 64 Districts</td><td class="px-4 py-4">3–5 days</td><td class="px-4 py-4 font-semibold">$6.50</td><td class="px-4 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span></td><td class="px-4 py-4 text-right"><button type="button" class="text-gray-500 hover:text-blue-600 mr-2"><i class="fa-solid fa-pen-to-square"></i></button><button type="button" class="text-gray-500 hover:text-red-500"><i class="fa-solid fa-trash"></i></button></td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Create Zone</h3>
                        <div class="space-y-4">
                            <input type="text" placeholder="Zone name (e.g. Narayanganj)" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-sm">
                            <textarea rows="3" placeholder="Districts or postcodes covered..." class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-sm"></textarea>
                            <div class="grid grid-cols-2 gap-3"><input type="text" placeholder="ETA (e.g. 2 days)" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-sm"><input type="number" placeholder="Base $" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-sm"></div>
                            <button type="button" class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">Save Zone</button>
                        </div>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
