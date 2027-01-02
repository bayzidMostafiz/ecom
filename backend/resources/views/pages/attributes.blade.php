@extends('layouts.admin')

@section('title', 'Product Attributes')
@section('header', 'Product Attributes')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Product Attributes</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Define reusable specifications like Color, Size, Material, and Storage for product listings and filters.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <div class="relative">
                            <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                            <input type="text" placeholder="Search attributes..." class="pl-9 pr-4 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 outline-none">
                        </div>
                        <select class="px-3.5 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white outline-none">
                            <option>All Types</option>
                            <option>Color Swatch</option>
                            <option>Dropdown</option>
                            <option>Text</option>
                            <option>Button</option>
                        </select>
                        <button type="button" onclick="document.getElementById('attr-modal').classList.remove('hidden')" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium transition-colors shadow-sm"><i class="fa-solid fa-plus mr-2"></i> Add Attribute</button>
                    </div>
                </div>

                <!-- Summary KPIs -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between"><span class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Attributes</span><span class="w-9 h-9 rounded-lg bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center"><i class="fa-solid fa-sliders"></i></span></div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">14</p>
                        <p class="text-xs text-green-500 mt-1">12 active in filters</p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between"><span class="text-sm font-medium text-gray-500 dark:text-gray-400">Attribute Values</span><span class="w-9 h-9 rounded-lg bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 flex items-center justify-center"><i class="fa-solid fa-tags"></i></span></div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">86</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Across all categories</p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between"><span class="text-sm font-medium text-gray-500 dark:text-gray-400">Variation-Enabled</span><span class="w-9 h-9 rounded-lg bg-green-50 dark:bg-green-900/30 text-green-600 dark:text-green-400 flex items-center justify-center"><i class="fa-solid fa-cubes"></i></span></div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">6</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Used for SKUs</p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between"><span class="text-sm font-medium text-gray-500 dark:text-gray-400">Filterable</span><span class="w-9 h-9 rounded-lg bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 flex items-center justify-center"><i class="fa-solid fa-filter"></i></span></div>
                        <p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">12</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Shown on shop sidebar</p>
                    </div>
                </div>

                <!-- Attributes Table -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">Attribute Directory</h3>
                        <a href="/variations" class="text-sm text-blue-600 dark:text-blue-400 hover:underline font-medium">Manage Variations <i class="fa-solid fa-arrow-right ml-1"></i></a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                <tr>
                                    <th class="px-5 py-3">Attribute</th>
                                    <th class="px-5 py-3">Slug</th>
                                    <th class="px-5 py-3">Type</th>
                                    <th class="px-5 py-3">Values</th>
                                    <th class="px-5 py-3">Products</th>
                                    <th class="px-5 py-3">Status</th>
                                    <th class="px-5 py-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody id="attr-tbody">
                                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/40">
                                    <td class="px-5 py-4 font-medium text-gray-900 dark:text-white">Color</td>
                                    <td class="px-5 py-4 font-mono text-xs">pa_color</td>
                                    <td class="px-5 py-4">Color Swatch</td>
                                    <td class="px-5 py-4"><div class="flex items-center gap-1.5 flex-wrap"><span class="w-4 h-4 rounded-full bg-black border border-gray-400" title="Black"></span><span class="w-4 h-4 rounded-full bg-white border border-gray-400" title="White"></span><span class="w-4 h-4 rounded-full bg-blue-600" title="Blue"></span><span class="w-4 h-4 rounded-full bg-red-500" title="Red"></span><span class="text-xs text-gray-500 ml-1">+8 more</span></div></td>
                                    <td class="px-5 py-4">412</td>
                                    <td class="px-5 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span></td>
                                    <td class="px-5 py-4 text-right space-x-2"><button type="button" onclick="showToast('Editing Color attribute.')" class="text-blue-500 hover:text-blue-700"><i class="fa-regular fa-pen-to-square"></i></button><button type="button" onclick="showToast('Cannot delete attribute in use.')" class="text-red-500 hover:text-red-700"><i class="fa-solid fa-trash-can"></i></button></td>
                                </tr>
                                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/40">
                                    <td class="px-5 py-4 font-medium text-gray-900 dark:text-white">Size</td>
                                    <td class="px-5 py-4 font-mono text-xs">pa_size</td>
                                    <td class="px-5 py-4">Button</td>
                                    <td class="px-5 py-4"><div class="flex gap-1.5 flex-wrap"><span class="px-2 py-0.5 text-xs rounded bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">S</span><span class="px-2 py-0.5 text-xs rounded bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">M</span><span class="px-2 py-0.5 text-xs rounded bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">L</span><span class="px-2 py-0.5 text-xs rounded bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">XL</span><span class="px-2 py-0.5 text-xs rounded bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">XXL</span></div></td>
                                    <td class="px-5 py-4">289</td>
                                    <td class="px-5 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span></td>
                                    <td class="px-5 py-4 text-right space-x-2"><button type="button" onclick="showToast('Editing Size attribute.')" class="text-blue-500 hover:text-blue-700"><i class="fa-regular fa-pen-to-square"></i></button><button type="button" onclick="showToast('Cannot delete attribute in use.')" class="text-red-500 hover:text-red-700"><i class="fa-solid fa-trash-can"></i></button></td>
                                </tr>
                                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/40">
                                    <td class="px-5 py-4 font-medium text-gray-900 dark:text-white">Storage Capacity</td>
                                    <td class="px-5 py-4 font-mono text-xs">pa_storage</td>
                                    <td class="px-5 py-4">Dropdown</td>
                                    <td class="px-5 py-4"><div class="flex gap-1.5 flex-wrap"><span class="px-2 py-0.5 text-xs rounded bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">64GB</span><span class="px-2 py-0.5 text-xs rounded bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">128GB</span><span class="px-2 py-0.5 text-xs rounded bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">256GB</span><span class="px-2 py-0.5 text-xs rounded bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">512GB</span></div></td>
                                    <td class="px-5 py-4">148</td>
                                    <td class="px-5 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span></td>
                                    <td class="px-5 py-4 text-right space-x-2"><button type="button" onclick="showToast('Editing Storage attribute.')" class="text-blue-500 hover:text-blue-700"><i class="fa-regular fa-pen-to-square"></i></button><button type="button" onclick="showToast('Cannot delete attribute in use.')" class="text-red-500 hover:text-red-700"><i class="fa-solid fa-trash-can"></i></button></td>
                                </tr>
                                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/40">
                                    <td class="px-5 py-4 font-medium text-gray-900 dark:text-white">Material</td>
                                    <td class="px-5 py-4 font-mono text-xs">pa_material</td>
                                    <td class="px-5 py-4">Dropdown</td>
                                    <td class="px-5 py-4"><div class="flex gap-1.5 flex-wrap"><span class="px-2 py-0.5 text-xs rounded bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">Cotton</span><span class="px-2 py-0.5 text-xs rounded bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">Leather</span><span class="px-2 py-0.5 text-xs rounded bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">Aluminum</span></div></td>
                                    <td class="px-5 py-4">194</td>
                                    <td class="px-5 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span></td>
                                    <td class="px-5 py-4 text-right space-x-2"><button type="button" onclick="showToast('Editing Material attribute.')" class="text-blue-500 hover:text-blue-700"><i class="fa-regular fa-pen-to-square"></i></button><button type="button" onclick="showToast('Cannot delete attribute in use.')" class="text-red-500 hover:text-red-700"><i class="fa-solid fa-trash-can"></i></button></td>
                                </tr>
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
                                    <td class="px-5 py-4 font-medium text-gray-900 dark:text-white">Warranty</td>
                                    <td class="px-5 py-4 font-mono text-xs">pa_warranty</td>
                                    <td class="px-5 py-4">Text</td>
                                    <td class="px-5 py-4"><div class="flex gap-1.5 flex-wrap"><span class="px-2 py-0.5 text-xs rounded bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">6 Months</span><span class="px-2 py-0.5 text-xs rounded bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">1 Year</span><span class="px-2 py-0.5 text-xs rounded bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">2 Years</span></div></td>
                                    <td class="px-5 py-4">112</td>
                                    <td class="px-5 py-4"><span class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Draft</span></td>
                                    <td class="px-5 py-4 text-right space-x-2"><button type="button" onclick="showToast('Editing Warranty attribute.')" class="text-blue-500 hover:text-blue-700"><i class="fa-regular fa-pen-to-square"></i></button><button type="button" onclick="showToast('Attribute deleted.')" class="text-red-500 hover:text-red-700"><i class="fa-solid fa-trash-can"></i></button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- Add Attribute Modal -->
    <div id="attr-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 w-full max-w-md p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Add New Attribute</h3>
                <button type="button" onclick="document.getElementById('attr-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 dark:hover:text-white"><i class="fa-solid fa-xmark text-lg"></i></button>
            </div>
            <form onsubmit="addAttributeRow(event)" class="space-y-4">
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Attribute Name</label><input id="new-attr-name" required type="text" placeholder="e.g. RAM" class="w-full px-3.5 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none"></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Display Type</label><select id="new-attr-type" class="w-full px-3.5 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none"><option>Dropdown</option><option>Color Swatch</option><option>Button</option><option>Text</option></select></div>
                <div><label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Values (comma-separated)</label><input id="new-attr-vals" required type="text" placeholder="8GB, 16GB, 32GB" class="w-full px-3.5 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none"></div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('attr-modal').classList.add('hidden')" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">Save Attribute</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
        function addAttributeRow(e) {
            e.preventDefault();
            var name = document.getElementById('new-attr-name').value.trim();
            var type = document.getElementById('new-attr-type').value;
            var vals = document.getElementById('new-attr-vals').value.split(',').map(function(v){ return v.trim(); }).filter(Boolean);
            if (!name) return;
            var slug = 'pa_' + name.toLowerCase().replace(/[^a-z0-9]+/g, '_');
            var pills = vals.map(function(v){
                return '<span class="px-2 py-0.5 text-xs rounded bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">' + v.replace(/</g, '&lt;') + '</span>';
            }).join('');
            var tr = document.createElement('tr');
            tr.className = 'border-t dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/40';
            tr.innerHTML = '<td class="px-5 py-4 font-medium text-gray-900 dark:text-white">' + name.replace(/</g, '&lt;') + '</td>' +
                '<td class="px-5 py-4 font-mono text-xs">' + slug + '</td>' +
                '<td class="px-5 py-4">' + type + '</td>' +
                '<td class="px-5 py-4"><div class="flex gap-1.5 flex-wrap">' + pills + '</div></td>' +
                '<td class="px-5 py-4">0</td>' +
                '<td class="px-5 py-4"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span></td>' +
                '<td class="px-5 py-4 text-right space-x-2"><button type="button" onclick="showToast(\'Editing attribute.\')" class="text-blue-500 hover:text-blue-700"><i class="fa-regular fa-pen-to-square"></i></button><button type="button" onclick="this.closest(\'tr\').remove(); showToast(\'Attribute removed.\');" class="text-red-500 hover:text-red-700"><i class="fa-solid fa-trash-can"></i></button></td>';
            document.getElementById('attr-tbody').appendChild(tr);
            document.getElementById('attr-modal').classList.add('hidden');
            e.target.reset();
            if (window.showToast) window.showToast('Attribute "' + name + '" added.');
        }
    </script>
@endpush
