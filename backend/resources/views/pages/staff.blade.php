@extends('layouts.admin')

@section('title', 'Staff')
@section('header', 'Staff')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div><h2 class="text-2xl font-bold text-gray-800 dark:text-white">Staff Members</h2><p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage support agents, warehouse staff, and content editors.</p></div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-plus mr-2"></i> Add Staff</button>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <div class="overflow-x-auto"><table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600"><tr><th class="px-6 py-3">Staff</th><th class="px-6 py-3">Department</th><th class="px-6 py-3">Assigned Role</th><th class="px-6 py-3">Status</th><th class="px-6 py-3 text-right">Action</th></tr></thead>
                        <tbody>
                            <tr class="border-b dark:border-gray-700"><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Mehedi Hasan<div class="text-xs text-gray-400">mehedi@ebazaar.com</div></td><td class="px-6 py-4">Fulfillment</td><td class="px-6 py-4">Order Manager</td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Active</span></td><td class="px-6 py-4 text-right"><button type="button" class="text-gray-500 hover:text-blue-600 mr-3"><i class="fa-solid fa-pen-to-square"></i></button><button type="button" class="text-gray-500 hover:text-red-500"><i class="fa-solid fa-trash"></i></button></td></tr>
                            <tr class="border-b dark:border-gray-700"><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Tania Akter<div class="text-xs text-gray-400">tania@ebazaar.com</div></td><td class="px-6 py-4">Customer Care</td><td class="px-6 py-4">Support Agent</td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Active</span></td><td class="px-6 py-4 text-right"><button type="button" class="text-gray-500 hover:text-blue-600 mr-3"><i class="fa-solid fa-pen-to-square"></i></button><button type="button" class="text-gray-500 hover:text-red-500"><i class="fa-solid fa-trash"></i></button></td></tr>
                            <tr><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Imran Khan<div class="text-xs text-gray-400">imran@ebazaar.com</div></td><td class="px-6 py-4">Catalog</td><td class="px-6 py-4">Content Editor</td><td class="px-6 py-4"><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-1 rounded-full">On Leave</span></td><td class="px-6 py-4 text-right"><button type="button" class="text-gray-500 hover:text-blue-600 mr-3"><i class="fa-solid fa-pen-to-square"></i></button><button type="button" class="text-gray-500 hover:text-red-500"><i class="fa-solid fa-trash"></i></button></td></tr>
                        </tbody>
                    </table></div>
                </div>
            </div>
@endsection
