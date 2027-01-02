@extends('layouts.admin')

@section('title', 'Payouts')
@section('header', 'Payouts')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Payouts</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage bank transfers, scheduled disbursements, and vendor/affiliate payouts.</p>
                    </div>
                    <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm flex items-center justify-center text-sm font-medium self-start lg:self-auto"><i class="fa-solid fa-money-bill-transfer mr-2"></i> Run Payout Batch</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Scheduled Total</h3><div class="bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-lg p-2"><i class="fa-solid fa-calendar-check"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$17,660</p><p class="text-sm text-blue-500 mt-2">Next Monday run</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Paid This Month</h3><div class="bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 rounded-lg p-2"><i class="fa-solid fa-circle-check"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$65,240</p><p class="text-sm text-green-500 mt-2">42 transfers done</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Vendor Payouts</h3><div class="bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-lg p-2"><i class="fa-solid fa-store"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$14,820</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">8 stores queued</p></div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700"><div class="flex items-center justify-between"><h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Affiliate Payouts</h3><div class="bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 rounded-lg p-2"><i class="fa-solid fa-handshake"></i></div></div><p class="text-2xl font-bold text-gray-800 dark:text-white mt-4">$2,840</p><p class="text-sm text-gray-500 dark:text-gray-400 mt-2">11 partners queued</p></div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Payout History</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600"><tr><th class="px-6 py-3">Batch ID</th><th class="px-6 py-3">Recipient</th><th class="px-6 py-3">Type</th><th class="px-6 py-3">Method</th><th class="px-6 py-3">Amount</th><th class="px-6 py-3">Date</th><th class="px-6 py-3">Status</th></tr></thead>
                            <tbody>
                                <tr class="border-b dark:border-gray-700"><td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-400">#PO-7041</td><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">TechZone BD</td><td class="px-6 py-4">Vendor</td><td class="px-6 py-4">Dutch-Bangla Bank</td><td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$4,200.00</td><td class="px-6 py-4">Jan 02, 2027</td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Completed</span></td></tr>
                                <tr class="border-b dark:border-gray-700"><td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-400">#PO-7040</td><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">TechReview BD</td><td class="px-6 py-4">Affiliate</td><td class="px-6 py-4">bKash Merchant</td><td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$1,280.00</td><td class="px-6 py-4">Jan 01, 2027</td><td class="px-6 py-4"><span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 text-xs font-medium px-2.5 py-1 rounded-full">Processing</span></td></tr>
                                <tr><td class="px-6 py-4 font-semibold text-blue-600 dark:text-blue-400">#PO-7039</td><td class="px-6 py-4 font-medium text-gray-900 dark:text-white">Fashion Hub</td><td class="px-6 py-4">Vendor</td><td class="px-6 py-4">BRAC Bank</td><td class="px-6 py-4 font-bold text-gray-800 dark:text-gray-200">$1,850.00</td><td class="px-6 py-4">Dec 29, 2026</td><td class="px-6 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-1 rounded-full">Completed</span></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection
