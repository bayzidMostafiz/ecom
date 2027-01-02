@extends('layouts.admin')

@section('title', $pageTitle)
@section('header', $pageTitle)

@section('content')
<div class="flex-1 overflow-y-auto p-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">{{ $pageTitle }}</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage orders and update fulfillment status live in MySQL 8.4.</p>
        </div>
        <div class="relative">
            <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-gray-400 text-sm"></i>
            <input type="text" placeholder="Search orders..." class="pl-9 pr-4 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white outline-none">
        </div>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                    <tr><th class="px-5 py-3">Order ID</th><th class="px-5 py-3">Customer</th><th class="px-5 py-3">Total</th><th class="px-5 py-3">Payment</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Update</th></tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr class="border-b dark:border-gray-700 last:border-b-0">
                            <td class="px-5 py-4 font-medium text-gray-900 dark:text-white">{{ $order->order_number }}</td>
                            <td class="px-5 py-4">{{ $order->customer_name }}<span class="block text-xs text-gray-400">{{ $order->customer_email }}</span></td>
                            <td class="px-5 py-4 font-semibold">{{ $formatMoney($order->grand_total) }}</td>
                            <td class="px-5 py-4"><span class="text-xs font-medium px-2.5 py-0.5 rounded-full {{ $order->payment_status === 'paid' ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300' : 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300' }}">{{ ucfirst($order->payment_status) }}</span></td>
                            <td class="px-5 py-4">{{ ucfirst($order->status) }}</td>
                            <td class="px-5 py-4 text-right">
                                <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="inline-flex items-center gap-2">
                                    @csrf @method('PATCH')
                                    <select name="status" class="px-2.5 py-1 text-xs border border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                                        @foreach (['pending','processing','shipped','completed','cancelled','returned'] as $st)
                                            <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="px-2.5 py-1 text-xs rounded bg-blue-600 text-white hover:bg-blue-700">Save</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-gray-500">No orders in this status.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $orders->links() }}</div>
    </div>
</div>
@endsection
