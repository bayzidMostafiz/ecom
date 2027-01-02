@extends('layouts.admin')

@section('title', 'Roles & Permissions')
@section('header', 'Roles & Permissions')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div><h2 class="text-2xl font-bold text-gray-800 dark:text-white">Roles & Permissions</h2><p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Control module-level access for admins, managers, and staff.</p></div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-plus mr-2"></i> Create Role</button>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6"><div class="flex justify-between items-center mb-3"><h3 class="font-bold text-gray-800 dark:text-white">Super Admin</h3><span class="bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-300 text-xs font-medium px-2.5 py-0.5 rounded-full">4 users</span></div><p class="text-xs text-gray-500 dark:text-gray-400 mb-4">Full unrestricted access to billing, security, users, and settings.</p><span class="text-xs text-green-600 dark:text-green-400 font-semibold">All 15 modules enabled</span></div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6"><div class="flex justify-between items-center mb-3"><h3 class="font-bold text-gray-800 dark:text-white">Order Manager</h3><span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 text-xs font-medium px-2.5 py-0.5 rounded-full">6 users</span></div><p class="text-xs text-gray-500 dark:text-gray-400 mb-4">Manage orders, shipments, invoices, tracking, and stock updates.</p><span class="text-xs text-blue-600 dark:text-blue-400 font-semibold">Orders, Shipping, Inventory</span></div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6"><div class="flex justify-between items-center mb-3"><h3 class="font-bold text-gray-800 dark:text-white">Support Agent</h3><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">8 users</span></div><p class="text-xs text-gray-500 dark:text-gray-400 mb-4">Reply to tickets, live chat, customer inquiries, and view orders.</p><span class="text-xs text-green-600 dark:text-green-400 font-semibold">Support, Chat, Read Orders</span></div>
                </div>
            </div>
@endsection
