@extends('layouts.admin')

@section('title', 'Categories')
@section('header', 'Categories')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Categories &amp; Subcategories</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Self-referencing catalog taxonomy from MySQL 8.4.</p>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                    <tr>
                        <th class="px-5 py-3">Name</th>
                        <th class="px-5 py-3">Slug</th>
                        <th class="px-5 py-3">Parent</th>
                        <th class="px-5 py-3">Products</th>
                        <th class="px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $cat)
                        <tr class="border-b dark:border-gray-700 last:border-b-0">
                            <td class="px-5 py-4 font-medium text-gray-900 dark:text-white">{{ $cat->name }}</td>
                            <td class="px-5 py-4 font-mono text-xs">{{ $cat->slug }}</td>
                            <td class="px-5 py-4">{{ $cat->parent?->name ?? 'Top-level' }}</td>
                            <td class="px-5 py-4">{{ $cat->products_count }}</td>
                            <td class="px-5 py-4">
                                <span class="text-xs font-medium px-2.5 py-0.5 rounded-full {{ $cat->is_active ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300' }}">
                                    {{ $cat->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
