@extends('layouts.admin')

@section('title', 'Shipping Charges')
@section('header', 'Shipping Charges')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Shipping Charges</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage flat rates, weight-based slabs, and COD handling surcharges.</p>
                    </div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-plus mr-2"></i> Add Rate Slab</button>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Weight & Zone Rate Matrix</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600"><tr><th class="px-4 py-3">Weight Slab</th><th class="px-4 py-3">Inside Dhaka</th><th class="px-4 py-3">Suburbs</th><th class="px-4 py-3">Outside Dhaka</th><th class="px-4 py-3">COD Fee</th></tr></thead>
                                <tbody>
                                    <tr class="border-b dark:border-gray-700"><td class="px-4 py-4 font-medium text-gray-900 dark:text-white">0 – 1 kg</td><td class="px-4 py-4 font-semibold">$3.50</td><td class="px-4 py-4 font-semibold">$4.50</td><td class="px-4 py-4 font-semibold">$5.50</td><td class="px-4 py-4">1%</td></tr>
                                    <tr class="border-b dark:border-gray-700"><td class="px-4 py-4 font-medium text-gray-900 dark:text-white">1 – 2 kg</td><td class="px-4 py-4 font-semibold">$4.50</td><td class="px-4 py-4 font-semibold">$5.50</td><td class="px-4 py-4 font-semibold">$6.50</td><td class="px-4 py-4">1%</td></tr>
                                    <tr class="border-b dark:border-gray-700"><td class="px-4 py-4 font-medium text-gray-900 dark:text-white">2 – 5 kg</td><td class="px-4 py-4 font-semibold">$6.00</td><td class="px-4 py-4 font-semibold">$7.50</td><td class="px-4 py-4 font-semibold">$9.00</td><td class="px-4 py-4">1.5%</td></tr>
                                    <tr><td class="px-4 py-4 font-medium text-gray-900 dark:text-white">5+ kg (Heavy)</td><td class="px-4 py-4 font-semibold">$8.50</td><td class="px-4 py-4 font-semibold">$10.50</td><td class="px-4 py-4 font-semibold">$13.00</td><td class="px-4 py-4">2%</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Quick Rate Settings</h3>
                        <div class="space-y-4">
                            <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Extra Fee per Additional kg ($)</label><input type="number" value="1.5" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-sm"></div>
                            <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Free Shipping Threshold ($)</label><input type="number" value="50" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-sm"></div>
                            <div class="flex items-center justify-between pt-1"><span class="text-sm font-medium text-gray-700 dark:text-gray-200">Charge COD fee</span><label class="relative inline-flex items-center cursor-pointer"><input type="checkbox" class="sr-only peer" checked><div class="w-11 h-6 bg-gray-200 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div></label></div>
                            <button type="button" class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">Update Charges</button>
                        </div>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
