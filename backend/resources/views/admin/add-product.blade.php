@extends('layouts.admin')

@section('title', 'Add New Product')
@section('header', 'Add New Product')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
    <div class="max-w-4xl mx-auto">
        <div class="mb-6"><h2 class="text-2xl font-bold text-gray-800 dark:text-white">Add New Product</h2><p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Saves directly to MySQL 8.4 and immediately appears in `/api/v1/store/products`.</p></div>
        @if ($errors->any())
            <div class="mb-4 p-4 rounded-lg bg-red-100 dark:bg-red-900/40 text-red-700 dark:text-red-300 text-sm">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('admin.products.store') }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 space-y-5">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Product Name</label><input name="name" required value="{{ old('name') }}" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none"></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">SKU</label><input name="sku" required value="{{ old('sku') }}" placeholder="EBZ-1001" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none"></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Category</label><select name="category_id" required class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none">@foreach ($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Brand</label><select name="brand_id" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none"><option value="">— None —</option>@foreach ($brands as $b)<option value="{{ $b->id }}">{{ $b->name }}</option>@endforeach</select></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Vendor</label><select name="vendor_id" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none"><option value="">In-House</option>@foreach ($vendors as $v)<option value="{{ $v->id }}">{{ $v->store_name }}</option>@endforeach</select></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label><select name="status" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none"><option value="published">Published</option><option value="draft">Draft</option></select></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Price ($)</label><input name="price" type="number" step="0.01" required value="{{ old('price') }}" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none"></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Stock Quantity</label><input name="stock_qty" type="number" required value="{{ old('stock_qty', 10) }}" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none"></div>
            </div>
            <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Short Description</label><textarea name="short_description" rows="2" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none"></textarea></div>
            <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Full Description</label><textarea name="description" rows="4" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none"></textarea></div>
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-700">
                <a href="{{ route('admin.products') }}" class="px-5 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm text-gray-700 dark:text-gray-300">Cancel</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Publish Product</button>
            </div>
        </form>
    </div>
</div>
@endsection
