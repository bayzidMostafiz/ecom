@extends('layouts.admin')

@section('title', 'Products')
@section('header', 'All Products')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Products</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Live catalog from MySQL 8.4 — approve or reject vendor submissions.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.products') }}" class="px-3 py-1.5 rounded-lg text-sm font-medium {{ !$approvalFilter ? 'bg-blue-600 text-white' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-700' }}">All</a>
            <a href="{{ route('admin.products', ['approval' => 'approved']) }}" class="px-3 py-1.5 rounded-lg text-sm font-medium {{ $approvalFilter === 'approved' ? 'bg-blue-600 text-white' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-700' }}">Approved</a>
            <a href="{{ route('admin.products', ['approval' => 'pending']) }}" class="px-3 py-1.5 rounded-lg text-sm font-medium {{ $approvalFilter === 'pending' ? 'bg-blue-600 text-white' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-700' }}">Pending</a>
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                <input type="text" placeholder="Search products..." class="pl-9 pr-4 py-1.5 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white outline-none">
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                    <tr>
                        <th class="px-5 py-3">Product</th>
                        <th class="px-5 py-3">SKU</th>
                        <th class="px-5 py-3">Vendor</th>
                        <th class="px-5 py-3">Category</th>
                        <th class="px-5 py-3">Price</th>
                        <th class="px-5 py-3">Stock</th>
                        <th class="px-5 py-3">Approval</th>
                        <th class="px-5 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr class="border-b dark:border-gray-700 last:border-b-0">
                            <td class="px-5 py-4 font-medium text-gray-900 dark:text-white">{{ $product->name }}</td>
                            <td class="px-5 py-4 font-mono text-xs">{{ $product->sku }}</td>
                            <td class="px-5 py-4">{{ $product->vendor?->store_name ?? 'In-House' }}</td>
                            <td class="px-5 py-4">{{ $product->category?->name ?? '—' }}</td>
                            <td class="px-5 py-4 font-semibold">{{ $formatMoney($product->price) }}</td>
                            <td class="px-5 py-4">{{ $product->stock_qty }}</td>
                            <td class="px-5 py-4">
                                @if ($product->approval_status === 'approved')
                                    <span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Approved</span>
                                @elseif ($product->approval_status === 'pending')
                                    <span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Pending</span>
                                @else
                                    <span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Rejected</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap space-x-1">
                                @if ($product->approval_status !== 'approved')
                                    <form method="POST" action="{{ route('admin.products.approval', $product) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="approval_status" value="approved">
                                        <button type="submit" class="px-2.5 py-1 rounded bg-green-600 text-white text-xs hover:bg-green-700">Approve</button>
                                    </form>
                                @endif
                                @if ($product->approval_status !== 'rejected')
                                    <form method="POST" action="{{ route('admin.products.approval', $product) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="approval_status" value="rejected">
                                        <button type="submit" class="px-2.5 py-1 rounded bg-red-600 text-white text-xs hover:bg-red-700">Reject</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $products->withQueryString()->links() }}</div>
    </div>
</div>
@endsection
