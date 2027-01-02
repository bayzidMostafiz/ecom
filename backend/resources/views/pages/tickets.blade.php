@extends('layouts.admin')

@section('title', 'Tickets')
@section('header', 'Tickets')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div><h2 class="text-2xl font-bold text-gray-800 dark:text-white">Support Tickets</h2><p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Track customer and vendor support tickets from open to resolved.</p></div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-plus mr-2"></i> New Ticket</button>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <div class="overflow-x-auto"><table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600"><tr><th class="px-6 py-3">Ticket ID</th><th class="px-6 py-3">Subject</th><th class="px-6 py-3">From</th><th class="px-6 py-3">Priority</th><th class="px-6 py-3">Status</th></tr></thead>
                        <tbody>
                            <tr class="border-b dark:border-gray-700"><td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-400">#TKT-4091</td><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Missing item in #ORD-5020</td><td class="px-6 py-4">Rina Akter</td><td class="px-6 py-4"><span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300 text-xs font-medium px-2 py-0.5 rounded-full">Urgent</span></td><td class="px-6 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Open</span></td></tr>
                            <tr class="border-b dark:border-gray-700"><td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-400">#TKT-4088</td><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Refund timeline inquiry</td><td class="px-6 py-4">Sumaiya Chowdhury</td><td class="px-6 py-4"><span class="bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-300 text-xs font-medium px-2 py-0.5 rounded-full">High</span></td><td class="px-6 py-4"><span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 text-xs font-medium px-2.5 py-0.5 rounded-full">In Progress</span></td></tr>
                            <tr><td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-400">#TKT-4082</td><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Vendor payout bank update</td><td class="px-6 py-4">TechZone BD</td><td class="px-6 py-4"><span class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-medium px-2 py-0.5 rounded-full">Normal</span></td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Resolved</span></td></tr>
                        </tbody>
                    </table></div>
                </div>
            </div>
@endsection
