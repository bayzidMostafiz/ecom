@extends('layouts.admin')

@section('title', 'Vendors')
@section('header', 'All Vendors')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Vendors</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage marketplace sellers directly from MySQL 8.4.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.vendors') }}" class="px-3 py-1.5 rounded-lg text-sm font-medium {{ !$statusFilter ? 'bg-blue-600 text-white' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-700' }}">All</a>
            <a href="{{ route('admin.vendors', ['status' => 'active']) }}" class="px-3 py-1.5 rounded-lg text-sm font-medium {{ $statusFilter === 'active' ? 'bg-blue-600 text-white' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-700' }}">Active</a>
            <a href="{{ route('admin.vendors', ['status' => 'pending']) }}" class="px-3 py-1.5 rounded-lg text-sm font-medium {{ $statusFilter === 'pending' ? 'bg-blue-600 text-white' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-700' }}">Pending</a>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                    <tr>
                        <th class="px-5 py-3">Store</th>
                        <th class="px-5 py-3">Owner</th>
                        <th class="px-5 py-3">Products</th>
                        <th class="px-5 py-3">Commission</th>
                        <th class="px-5 py-3">Rating</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($vendors as $vendor)
                        <tr class="border-b dark:border-gray-700 last:border-b-0">
                            <td class="px-5 py-4 font-medium text-gray-900 dark:text-white">{{ $vendor->store_name }}</td>
                            <td class="px-5 py-4">{{ $vendor->user?->name }} <span class="block text-xs text-gray-400">{{ $vendor->user?->email }}</span></td>
                            <td class="px-5 py-4">{{ $vendor->products_count }}</td>
                            <td class="px-5 py-4">{{ $vendor->commission_rate }}%</td>
                            <td class="px-5 py-4"><i class="fa-solid fa-star text-yellow-400 mr-1"></i>{{ $vendor->rating_avg }}</td>
                            <td class="px-5 py-4">
                                @if ($vendor->status === 'active')
                                    <span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span>
                                @elseif ($vendor->status === 'pending')
                                    <span class="bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Pending</span>
                                @else
                                    <span class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300 text-xs font-medium px-2.5 py-0.5 rounded-full">{{ ucfirst($vendor->status) }}</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap space-x-1">
                                @if ($vendor->status !== 'active')
                                    <form method="POST" action="{{ route('admin.vendors.status', $vendor) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="active">
                                        <button type="submit" class="px-2.5 py-1 rounded bg-green-600 text-white text-xs hover:bg-green-700">Activate</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.vendors.status', $vendor) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="suspended">
                                        <button type="submit" class="px-2.5 py-1 rounded bg-red-600 text-white text-xs hover:bg-red-700">Suspend</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $vendors->withQueryString()->links() }}</div>
    </div>
</div>
@endsection
