@extends('layouts.admin')

@section('title', 'Push Notifications')
@section('header', 'Push Notifications')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Push Notifications</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Deliver instant web and mobile app alerts for orders, deals, and restocks.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Opted-In Devices</h3><div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-bell"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">9,640</p><p class="text-sm text-green-500 mt-2">+210 this week</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Sent Today</h3><div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-paper-plane"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">12,400</p><p class="text-sm text-green-500 mt-2">99.1% delivered</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Tap Rate</h3><div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-hand-pointer"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">11.8%</p><p class="text-sm text-green-500 mt-2">+2.4% vs last month</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Scheduled</h3><div class="bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 rounded-lg p-2"><i class="fa-solid fa-clock"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">3</p><p class="text-sm text-orange-500 mt-2">Next at 8:00 PM</p></div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    <div class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 space-y-4">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-2">Recent Notifications</h3>
                        <div class="p-4 rounded-lg border border-gray-100 dark:border-gray-700 flex flex-col sm:flex-row sm:items-center justify-between gap-2"><div><p class="font-semibold text-gray-800 dark:text-white">Flash Sale Live — 45% Off Audio</p><p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">All Devices • 1,142 taps • Sent Today, 10:00 AM</p></div><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full self-start">Delivered</span></div>
                        <div class="p-4 rounded-lg border border-gray-100 dark:border-gray-700 flex flex-col sm:flex-row sm:items-center justify-between gap-2"><div><p class="font-semibold text-gray-800 dark:text-white">Free Shipping Weekend Ends Soon</p><p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Web Push • 684 taps • Yesterday</p></div><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full self-start">Delivered</span></div>
                        <div class="p-4 rounded-lg border border-gray-100 dark:border-gray-700 flex flex-col sm:flex-row sm:items-center justify-between gap-2"><div><p class="font-semibold text-gray-800 dark:text-white">Evening Deal Reminder</p><p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Mobile App • Scheduled 8:00 PM</p></div><span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-0.5 rounded-full self-start">Scheduled</span></div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-5">Send Push Alert</h3>
                        <div class="space-y-4">
                            <input type="text" placeholder="Notification title" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                            <textarea rows="3" placeholder="Short alert message..." class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm"></textarea>
                            <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-sm"><option>All Devices</option><option>Web Only</option><option>Mobile App Only</option></select>
                            <button type="button" class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium"><i class="fa-solid fa-bell mr-2"></i> Send Notification</button>
                        </div>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
