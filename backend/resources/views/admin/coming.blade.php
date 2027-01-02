@extends('layouts.admin')

@section('title', $title)
@section('header', $title)

@section('content')
    <div class="max-w-xl mx-auto mt-12 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-8 text-center">
        <div class="w-14 h-14 mx-auto rounded-full bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 flex items-center justify-center text-2xl mb-4">
            <i class="fa-solid fa-layer-group"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">{{ $title }}</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
            This module's backend tables &amp; dynamic Blade view are scheduled for <strong>Phase 2 / Phase 3</strong>.
            Phase 1 live modules are already working below:
        </p>
        <div class="flex flex-wrap justify-center gap-2 mt-6">
            <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">Dashboard</a>
            <a href="{{ route('admin.products') }}" class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 text-sm font-medium hover:bg-gray-100 dark:hover:bg-gray-700">Products</a>
            <a href="{{ route('admin.vendors') }}" class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 text-sm font-medium hover:bg-gray-100 dark:hover:bg-gray-700">Vendors</a>
            <a href="{{ route('admin.customers') }}" class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 text-sm font-medium hover:bg-gray-100 dark:hover:bg-gray-700">Customers</a>
            <a href="{{ route('admin.categories') }}" class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 text-sm font-medium hover:bg-gray-100 dark:hover:bg-gray-700">Categories</a>
        </div>
    </div>
@endsection
