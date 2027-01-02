@extends('layouts.admin')

@section('title', 'Coupons')
@section('header', 'Coupons')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
    <div class="mb-6"><h2 class="text-2xl font-bold text-gray-800 dark:text-white">Coupons</h2><p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Create and delete live discount coupons in MySQL 8.4.</p></div>
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 mb-6">
        <form method="POST" action="{{ route('admin.coupons.store') }}" class="grid grid-cols-1 md:grid-cols-5 gap-3 items-end">
            @csrf
            <div><label class="block text-xs font-medium text-gray-500 mb-1">Code</label><input name="code" required placeholder="SAVE15" class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white"></div>
            <div><label class="block text-xs font-medium text-gray-500 mb-1">Type</label><select name="type" class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white"><option value="percent">Percent (%)</option><option value="fixed">Fixed ($)</option></select></div>
            <div><label class="block text-xs font-medium text-gray-500 mb-1">Value</label><input name="value" type="number" step="0.01" required placeholder="15" class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white"></div>
            <div><label class="block text-xs font-medium text-gray-500 mb-1">Min Spend ($)</label><input name="min_spend" type="number" step="0.01" value="0" class="w-full px-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white"></div>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Add Coupon</button>
        </form>
    </div>
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                    <tr><th class="px-5 py-3">Code</th><th class="px-5 py-3">Discount</th><th class="px-5 py-3">Min Spend</th><th class="px-5 py-3">Used</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Action</th></tr>
                </thead>
                <tbody>
                    @foreach ($coupons as $cp)
                        <tr class="border-b dark:border-gray-700 last:border-b-0">
                            <td class="px-5 py-4 font-mono font-semibold text-gray-900 dark:text-white">{{ $cp->code }}</td>
                            <td class="px-5 py-4">{{ $cp->type === 'percent' ? $cp->value . '%' : '$' . number_format($cp->value, 2) }}</td>
                            <td class="px-5 py-4">${{ number_format($cp->min_spend, 2) }}</td>
                            <td class="px-5 py-4">{{ $cp->used_count }}</td>
                            <td class="px-5 py-4"><span class="text-xs font-medium px-2.5 py-0.5 rounded-full {{ $cp->status === 'active' ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300' }}">{{ ucfirst($cp->status) }}</span></td>
                            <td class="px-5 py-4 text-right">
                                <form method="POST" action="{{ route('admin.coupons.destroy', $cp) }}" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-medium">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
