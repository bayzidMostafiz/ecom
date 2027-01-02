@extends('layouts.admin')

@section('title', 'Invoices')
@section('header', 'Invoices')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
    <div class="mb-6"><h2 class="text-2xl font-bold text-gray-800 dark:text-white">Invoices</h2><p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Generated billing invoices synced with MySQL 8.4.</p></div>
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                    <tr><th class="px-5 py-3">Invoice #</th><th class="px-5 py-3">Order</th><th class="px-5 py-3">Customer</th><th class="px-5 py-3">Amount</th><th class="px-5 py-3">Status</th></tr>
                </thead>
                <tbody>
                    @foreach ($invoices as $inv)
                        <tr class="border-b dark:border-gray-700 last:border-b-0">
                            <td class="px-5 py-4 font-medium text-gray-900 dark:text-white">{{ $inv->invoice_number }}</td>
                            <td class="px-5 py-4">{{ $inv->order?->order_number ?? '—' }}</td>
                            <td class="px-5 py-4">{{ $inv->order?->customer_name ?? '—' }}</td>
                            <td class="px-5 py-4 font-semibold">{{ $formatMoney($inv->amount) }}</td>
                            <td class="px-5 py-4"><span class="text-xs font-medium px-2.5 py-0.5 rounded-full {{ $inv->status === 'paid' ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300' : 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300' }}">{{ ucfirst($inv->status) }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $invoices->links() }}</div>
    </div>
</div>
@endsection
