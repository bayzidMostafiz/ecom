@extends('layouts.admin')

@section('title', 'Admins')
@section('header', 'Admins')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div><h2 class="text-2xl font-bold text-gray-800 dark:text-white">Admins</h2><p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage super admin accounts, 2FA security, and platform access.</p></div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-user-plus mr-2"></i> Invite Admin</button>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Admins</h3><p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">4</p><p class="text-sm text-green-500 mt-2">All verified</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Active Now</h3><p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">2</p><p class="text-sm text-blue-500 mt-2">Online sessions</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">2FA Enabled</h3><p class="text-2xl font-bold text-green-600 dark:text-green-400 mt-3">100%</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">4 / 4 protected</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Pending Invites</h3><p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">1</p><p class="text-sm text-yellow-500 mt-2">Expires in 48h</p></div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Administrator Accounts</h3>
                    <div class="overflow-x-auto"><table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600"><tr><th class="px-6 py-3">Admin</th><th class="px-6 py-3">Role</th><th class="px-6 py-3">2FA</th><th class="px-6 py-3">Last Login</th><th class="px-6 py-3">Status</th></tr></thead>
                        <tbody>
                            <tr class="border-b dark:border-gray-700"><td class="px-6 py-4"><div class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center">AU</span><div><div class="font-medium text-gray-900 dark:text-white">Admin User</div><div class="text-xs text-gray-400">admin@ebazaar.com</div></div></div></td><td class="px-6 py-4">Super Admin</td><td class="px-6 py-4 text-green-500"><i class="fa-solid fa-shield-check mr-1"></i>Enabled</td><td class="px-6 py-4">Just now</td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Active</span></td></tr>
                            <tr class="border-b dark:border-gray-700"><td class="px-6 py-4"><div class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-purple-600 text-white text-xs font-bold flex items-center justify-center">BH</span><div><div class="font-medium text-gray-900 dark:text-white">Bayzid Hasan</div><div class="text-xs text-gray-400">bayzid@ebazaar.com</div></div></div></td><td class="px-6 py-4">Owner</td><td class="px-6 py-4 text-green-500"><i class="fa-solid fa-shield-check mr-1"></i>Enabled</td><td class="px-6 py-4">10m ago</td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Active</span></td></tr>
                            <tr><td class="px-6 py-4"><div class="flex items-center gap-3"><span class="w-9 h-9 rounded-full bg-emerald-600 text-white text-xs font-bold flex items-center justify-center">SR</span><div><div class="font-medium text-gray-900 dark:text-white">Sadia Rahman</div><div class="text-xs text-gray-400">sadia@ebazaar.com</div></div></div></td><td class="px-6 py-4">Operations Admin</td><td class="px-6 py-4 text-green-500"><i class="fa-solid fa-shield-check mr-1"></i>Enabled</td><td class="px-6 py-4">Yesterday</td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Active</span></td></tr>
                        </tbody>
                    </table></div>
                </div>
            </div>
@endsection
