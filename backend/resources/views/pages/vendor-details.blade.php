@extends('layouts.admin')

@section('title', 'Vendor Details')
@section('header', 'Vendor Details')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">

                <!-- Header & Actions -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <a href="/vendors" class="inline-flex items-center text-xs font-medium text-blue-600 dark:text-blue-400 hover:underline mb-1"><i class="fa-solid fa-arrow-left mr-1.5"></i> Back to All Vendors</a>
                        <h2 id="vnd-heading-name" class="text-2xl font-bold text-gray-800 dark:text-white">TechZone BD</h2>
                        <p id="vnd-meta" class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Vendor ID #VND-2001 • Electronics • Joined Jan 12, 2025</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <button type="button" class="px-4 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors shadow-sm text-sm font-medium"><i class="fa-solid fa-envelope mr-2"></i> Message Vendor</button>
                        <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm text-sm font-medium"><i class="fa-solid fa-pen-to-square mr-2"></i> Edit Store</button>
                    </div>
                </div>

                <!-- Vendor Details Grid -->
                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
                    <!-- Left Profile Card -->
                    <div class="space-y-6">
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 text-center transition-colors duration-300">
                            <div id="vnd-avatar" class="w-20 h-20 rounded-full bg-blue-600 text-white text-2xl font-bold flex items-center justify-center mx-auto">TZ</div>
                            <h3 id="vnd-store-name" class="text-lg font-bold text-gray-800 dark:text-white mt-4">TechZone BD</h3>
                            <p id="vnd-owner-email" class="text-sm text-gray-500 dark:text-gray-400">Rafiq Islam • techzone@ebazaar.com</p>
                            <div class="flex justify-center gap-2 mt-3">
                                <span id="vnd-category-badge" class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Electronics</span>
                                <span id="vnd-status" class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span>
                            </div>
                            <div class="mt-3 text-yellow-400 text-sm font-semibold">
                                <i class="fa-solid fa-star"></i> <span id="vnd-rating">4.9</span> <span class="text-gray-400 font-normal">store rating</span>
                            </div>
                            <div class="grid grid-cols-3 gap-3 mt-6 pt-5 border-t border-gray-100 dark:border-gray-700">
                                <div><p id="vnd-products-count" class="text-lg font-bold text-gray-800 dark:text-white">128</p><p class="text-xs text-gray-500 dark:text-gray-400">Products</p></div>
                                <div><p id="vnd-total-sales" class="text-lg font-bold text-gray-800 dark:text-white">.5k</p><p class="text-xs text-gray-500 dark:text-gray-400">Sales</p></div>
                                <div><p id="vnd-commission" class="text-lg font-bold text-gray-800 dark:text-white">8%</p><p class="text-xs text-gray-500 dark:text-gray-400">Fee</p></div>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                            <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Contact & Store Info</h3>
                            <div class="space-y-3 text-sm">
                                <div class="flex items-start gap-3"><i class="fa-solid fa-phone w-5 text-gray-400 mt-0.5"></i><span id="vnd-phone" class="text-gray-700 dark:text-gray-300">+880 1712-345678</span></div>
                                <div class="flex items-start gap-3"><i class="fa-solid fa-envelope w-5 text-gray-400 mt-0.5"></i><span id="vnd-email" class="text-gray-700 dark:text-gray-300">techzone@ebazaar.com</span></div>
                                <div class="flex items-start gap-3"><i class="fa-solid fa-location-dot w-5 text-gray-400 mt-0.5"></i><span id="vnd-address" class="text-gray-700 dark:text-gray-300">Level 4, Multiplan Center, New Elephant Road, Dhaka</span></div>
                            </div>
                            <div class="mt-5 pt-4 border-t border-gray-100 dark:border-gray-700 flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-200">Store Active</span>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input id="vnd-active-toggle" type="checkbox" class="sr-only peer" checked>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Right Financials & Verification -->
                    <div class="xl:col-span-2 space-y-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                            <div class="bg-white dark:bg-gray-800 p-5 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Gross Revenue</p>
                                <p id="vnd-kpi-revenue" class="text-xl font-bold text-gray-800 dark:text-white mt-2">,500</p>
                            </div>
                            <div class="bg-white dark:bg-gray-800 p-5 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Commission Earned</p>
                                <p id="vnd-kpi-fee" class="text-xl font-bold text-green-600 dark:text-green-400 mt-2">,880</p>
                            </div>
                            <div class="bg-white dark:bg-gray-800 p-5 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Net Paid Out</p>
                                <p id="vnd-kpi-paid" class="text-xl font-bold text-gray-800 dark:text-white mt-2">,420</p>
                            </div>
                            <div class="bg-white dark:bg-gray-800 p-5 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Pending Balance</p>
                                <p id="vnd-kpi-pending" class="text-xl font-bold text-orange-500 mt-2">,200</p>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                                <h3 class="text-lg font-bold text-gray-800 dark:text-white">Store Verification & Overview</h3>
                                <div class="flex flex-wrap gap-2 text-xs font-medium">
                                    <span class="bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-300 px-2.5 py-1 rounded"><i class="fa-solid fa-check mr-1"></i>NID Verified</span>
                                    <span class="bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-300 px-2.5 py-1 rounded"><i class="fa-solid fa-check mr-1"></i>Trade License</span>
                                    <span class="bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 px-2.5 py-1 rounded"><i class="fa-solid fa-building-columns mr-1"></i>Bank Linked</span>
                                </div>
                            </div>
                            <p id="vnd-bio" class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">Authorized electronics reseller specializing in gaming peripherals, audio gear, smart accessories, and fast warranty support across Bangladesh.</p>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-5 pt-4 border-t border-gray-100 dark:border-gray-700 text-sm">
                                <div><p class="text-xs text-gray-500 dark:text-gray-400">Joined</p><p id="vnd-joined" class="font-semibold text-gray-800 dark:text-white mt-0.5">Jan 12, 2025</p></div>
                                <div><p class="text-xs text-gray-500 dark:text-gray-400">Fulfillment</p><p id="vnd-fulfill" class="font-semibold text-green-600 dark:text-green-400 mt-0.5">97.8%</p></div>
                                <div><p class="text-xs text-gray-500 dark:text-gray-400">Response Time</p><p id="vnd-response" class="font-semibold text-gray-800 dark:text-white mt-0.5">14 mins</p></div>
                                <div><p class="text-xs text-gray-500 dark:text-gray-400">Payout Method</p><p id="vnd-payout" class="font-semibold text-gray-800 dark:text-white mt-0.5">Bank Transfer</p></div>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                            <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-3">Admin Notes</h3>
                            <textarea rows="3" placeholder="Add internal note about this vendor..." class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm">Top-performing seller with consistent stock updates and low return rate.</textarea>
                            <button type="button" class="mt-3 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">Save Note</button>
                        </div>
                    </div>
                </div>

                <!-- Vendor Product List -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 mb-5">
                        <div>
                            <h3 id="vnd-product-heading" class="text-lg font-bold text-gray-800 dark:text-white">Product List — TechZone BD</h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">All catalog items submitted by this vendor store.</p>
                        </div>
                        <div class="flex flex-col sm:flex-row gap-3">
                            <div class="relative">
                                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                <input id="vnd-prod-search" type="text" placeholder="Search vendor products" class="w-full sm:w-56 pl-9 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                            </div>
                            <a href="/vendor-products" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 text-sm font-medium text-center">All Vendor Products</a>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                <tr>
                                    <th class="px-6 py-3">Product</th>
                                    <th class="px-6 py-3">SKU</th>
                                    <th class="px-6 py-3">Category</th>
                                    <th class="px-6 py-3">Price</th>
                                    <th class="px-6 py-3">Stock</th>
                                    <th class="px-6 py-3">Sales</th>
                                    <th class="px-6 py-3">Status</th>
                                    <th class="px-6 py-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody id="vnd-product-rows"></tbody>
                        </table>
                    </div>
                </div>

            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection

@push('scripts')
<script>
        const vendorsData = {
            'VND-2001': {
                name: 'TechZone BD', owner: 'Rafiq Islam', email: 'techzone@ebazaar.com', phone: '+880 1712-345678',
                address: 'Level 4, Multiplan Center, New Elephant Road, Dhaka', initials: 'TZ', color: 'bg-blue-600',
                category: 'Electronics', catCls: 'bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300',
                status: 'Active', statusCls: 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300', active: true,
                rating: '4.9', productsCount: '128', salesShort: '$48.5k', commission: '8%', joined: 'Jan 12, 2025',
                revenue: '$48,500', fee: '$3,880', paid: '$40,420', pending: '$4,200', fulfill: '97.8%', response: '14 mins', payout: 'Bank Transfer',
                bio: 'Authorized electronics reseller specializing in gaming peripherals, audio gear, smart accessories, and fast warranty support across Bangladesh.',
                products: [
                    { name: 'Mechanical Keyboard RGB', sku: 'TZ-MK-104', category: 'Electronics', price: '$68.00', stock: 45, sales: 214, status: 'Approved' },
                    { name: 'Wireless Headphones Pro', sku: 'TZ-WH-208', category: 'Electronics', price: '$129.00', stock: 32, sales: 186, status: 'Approved' },
                    { name: 'USB-C Fast Charger 65W', sku: 'TZ-CH-065', category: 'Accessories', price: '$24.00', stock: 112, sales: 342, status: 'Approved' },
                    { name: 'Gaming Mouse Wireless', sku: 'TZ-GM-301', category: 'Electronics', price: '$49.00', stock: 9, sales: 98, status: 'Pending' }
                ]
            },
            'VND-2002': {
                name: 'Fashion Hub', owner: 'Nadia Sultana', email: 'fhub@ebazaar.com', phone: '+880 1814-223344',
                address: 'House 22, Road 7, Dhanmondi, Dhaka', initials: 'FH', color: 'bg-purple-600',
                category: 'Fashion', catCls: 'bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-300',
                status: 'Active', statusCls: 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300', active: true,
                rating: '4.7', productsCount: '214', salesShort: '$36.2k', commission: '10%', joined: 'Mar 04, 2025',
                revenue: '$36,240', fee: '$3,624', paid: '$30,766', pending: '$1,850', fulfill: '95.4%', response: '22 mins', payout: 'bKash Merchant',
                bio: 'Trend-forward apparel store delivering breathable cotton essentials, seasonal collections, and everyday fashion for men and women.',
                products: [
                    { name: 'Linen Summer Shirt', sku: 'FH-LS-112', category: 'Fashion', price: '$29.00', stock: 120, sales: 410, status: 'Approved' },
                    { name: 'Cotton Oversized Tee', sku: 'FH-OT-045', category: 'Fashion', price: '$19.00', stock: 84, sales: 520, status: 'Approved' },
                    { name: 'Slim Fit Chino Pants', sku: 'FH-CP-088', category: 'Fashion', price: '$34.00', stock: 15, sales: 164, status: 'Pending' }
                ]
            },
            'VND-2003': {
                name: 'HomeCraft Studio', owner: 'Tanvir Hossain', email: 'hc@ebazaar.com', phone: '+880 1916-554433',
                address: 'Block C, Banani DOHS, Dhaka', initials: 'HC', color: 'bg-emerald-600',
                category: 'Home & Living', catCls: 'bg-emerald-100 dark:bg-emerald-900 text-emerald-800 dark:text-emerald-300',
                status: 'Active', statusCls: 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300', active: true,
                rating: '4.6', productsCount: '76', salesShort: '$21.8k', commission: '12%', joined: 'Jun 21, 2025',
                revenue: '$21,800', fee: '$2,616', paid: '$18,264', pending: '$920', fulfill: '93.1%', response: '30 mins', payout: 'Bank Transfer',
                bio: 'Handcrafted home decor, sustainable bamboo lighting, and minimalist ceramic tableware crafted by local artisans.',
                products: [
                    { name: 'Handmade Bamboo Lamp', sku: 'HC-BL-019', category: 'Home & Living', price: '$42.00', stock: 34, sales: 145, status: 'Approved' },
                    { name: 'Ceramic Coffee Set (6 pcs)', sku: 'HC-CC-060', category: 'Kitchenware', price: '$38.00', stock: 18, sales: 112, status: 'Approved' },
                    { name: 'Woven Jute Table Runner', sku: 'HC-JT-014', category: 'Home Decor', price: '$16.00', stock: 62, sales: 94, status: 'Approved' }
                ]
            },
            'VND-2004': {
                name: 'Beauty Glow', owner: 'Sadia Rahman', email: 'glow@ebazaar.com', phone: '+880 1618-776655',
                address: 'GEC Circle, Chattogram', initials: 'BG', color: 'bg-orange-500',
                category: 'Skincare', catCls: 'bg-orange-100 dark:bg-orange-900 text-orange-800 dark:text-orange-300',
                status: 'Suspended', statusCls: 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300', active: false,
                rating: '3.9', productsCount: '42', salesShort: '$6.9k', commission: '10%', joined: 'Sep 11, 2025',
                revenue: '$6,920', fee: '$692', paid: '$5,800', pending: '$428', fulfill: '82.5%', response: '1h 15m', payout: 'Nagad Merchant',
                bio: 'Skincare and beauty essentials store currently under compliance review for product documentation updates.',
                products: [
                    { name: 'Unbranded Glow Cream', sku: 'BG-GC-007', category: 'Skincare', price: '$15.00', stock: 88, sales: 73, status: 'Flagged' },
                    { name: 'Hydrating Face Serum 30ml', sku: 'BG-FS-030', category: 'Skincare', price: '$24.00', stock: 0, sales: 129, status: 'Pending' }
                ]
            }
        };

        const statusClasses = {
            Approved: 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300',
            Pending: 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300',
            Flagged: 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300'
        };

        const params = new URLSearchParams(window.location.search);
        const vId = vendorsData[params.get('id')] ? params.get('id') : 'VND-2001';
        const v = vendorsData[vId];

        document.title = `${v.name} - Vendor Details`;
        document.getElementById('vnd-heading-name').textContent = v.name;
        document.getElementById('vnd-meta').textContent = `Vendor ID #${vId} • ${v.category} • Joined ${v.joined}`;
        const av = document.getElementById('vnd-avatar');
        av.textContent = v.initials;
        av.className = `w-20 h-20 rounded-full ${v.color} text-white text-2xl font-bold flex items-center justify-center mx-auto`;
        document.getElementById('vnd-store-name').textContent = v.name;
        document.getElementById('vnd-owner-email').textContent = `${v.owner} • ${v.email}`;
        const cb = document.getElementById('vnd-category-badge');
        cb.textContent = v.category;
        cb.className = `${v.catCls} text-xs font-medium px-2.5 py-0.5 rounded-full`;
        const st = document.getElementById('vnd-status');
        st.textContent = v.status;
        st.className = `${v.statusCls} text-xs font-medium px-2.5 py-0.5 rounded-full`;
        document.getElementById('vnd-rating').textContent = v.rating;
        document.getElementById('vnd-products-count').textContent = v.productsCount;
        document.getElementById('vnd-total-sales').textContent = v.salesShort;
        document.getElementById('vnd-commission').textContent = v.commission;
        document.getElementById('vnd-phone').textContent = v.phone;
        document.getElementById('vnd-email').textContent = v.email;
        document.getElementById('vnd-address').textContent = v.address;
        document.getElementById('vnd-active-toggle').checked = v.active;
        document.getElementById('vnd-kpi-revenue').textContent = v.revenue;
        document.getElementById('vnd-kpi-fee').textContent = v.fee;
        document.getElementById('vnd-kpi-paid').textContent = v.paid;
        document.getElementById('vnd-kpi-pending').textContent = v.pending;
        document.getElementById('vnd-bio').textContent = v.bio;
        document.getElementById('vnd-joined').textContent = v.joined;
        document.getElementById('vnd-fulfill').textContent = v.fulfill;
        document.getElementById('vnd-response').textContent = v.response;
        document.getElementById('vnd-payout').textContent = v.payout;
        document.getElementById('vnd-product-heading').textContent = `Product List — ${v.name}`;

        const tbody = document.getElementById('vnd-product-rows');
        function renderProducts(filterText = '') {
            const q = filterText.trim().toLowerCase();
            const list = v.products.filter(p => !q || p.name.toLowerCase().includes(q) || p.sku.toLowerCase().includes(q));
            tbody.innerHTML = list.length ? list.map((p, i) => `
                <tr class="${i < list.length - 1 ? 'border-b dark:border-gray-700' : ''} hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">${p.name}</td>
                    <td class="px-6 py-4">${p.sku}</td>
                    <td class="px-6 py-4">${p.category}</td>
                    <td class="px-6 py-4 font-semibold text-gray-800 dark:text-gray-200">${p.price}</td>
                    <td class="px-6 py-4 ${p.stock === 0 ? 'text-red-500 font-semibold' : ''}">${p.stock}</td>
                    <td class="px-6 py-4">${p.sales}</td>
                    <td class="px-6 py-4"><span class="${statusClasses[p.status] || statusClasses.Approved} text-xs font-medium px-2.5 py-1 rounded-full">${p.status}</span></td>
                    <td class="px-6 py-4 text-right whitespace-nowrap">
                        <a href="/products" title="View in Catalog" class="inline-block text-gray-500 hover:text-blue-600 dark:hover:text-blue-400 mr-3"><i class="fa-solid fa-eye"></i></a>
                        <button type="button" title="Edit" class="text-gray-500 hover:text-green-600 dark:hover:text-green-400"><i class="fa-solid fa-pen-to-square"></i></button>
                    </td>
                </tr>
            `).join('') : `<tr><td colspan="8" class="px-6 py-6 text-center text-gray-500 dark:text-gray-400">No products match your search.</td></tr>`;
        }
        renderProducts();
        document.getElementById('vnd-prod-search').addEventListener('input', (e) => renderProducts(e.target.value));
    </script>
@endpush
