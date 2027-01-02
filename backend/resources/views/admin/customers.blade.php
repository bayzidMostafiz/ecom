@extends('layouts.admin')

@section('title', 'Customers')
@section('header', 'All Customers')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Customers</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Registered customer accounts synced with MySQL 8.4.</p>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                    <tr>
                        <th class="px-5 py-3">Name</th>
                        <th class="px-5 py-3">Email</th>
                        <th class="px-5 py-3">Phone</th>
                        <th class="px-5 py-3">Group</th>
                        <th class="px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($customers as $c)
                        <tr class="border-b dark:border-gray-700 last:border-b-0">
                            <td class="px-5 py-4 font-medium text-gray-900 dark:text-white">{{ $c->name }}</td>
                            <td class="px-5 py-4">{{ $c->email }}</td>
                            <td class="px-5 py-4">{{ $c->phone ?? '—' }}</td>
                            <td class="px-5 py-4"><span class="bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 text-xs font-medium px-2.5 py-0.5 rounded-full">{{ $c->customerGroup?->name ?? 'Regular' }}</span></td>
                            <td class="px-5 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">{{ ucfirst($c->status) }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $customers->links() }}</div>
    </div>
</div>
@endsection
