@extends('layouts.admin')

@section('title', 'Customer Details')
@section('header', 'Customer Details')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <!-- Header & Actions -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
                    <div>
                        <a href="/customers" class="inline-flex items-center text-xs font-medium text-blue-600 dark:text-blue-400 hover:underline mb-1"><i class="fa-solid fa-arrow-left mr-1.5"></i> Back to All Customers</a>
                        <h2 id="cust-heading-name" class="text-2xl font-bold text-gray-800 dark:text-white">Karim Ahmed</h2>
                        <p id="cust-meta" class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Customer ID #CUST-1042 • Joined March 14, 2025</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <button type="button" class="px-4 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors shadow-sm text-sm font-medium"><i class="fa-solid fa-envelope mr-2"></i> Send Email</button>
                        <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm text-sm font-medium"><i class="fa-solid fa-pen-to-square mr-2"></i> Edit Profile</button>
                    </div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    <!-- Left Profile Summary -->
                    <div class="space-y-6">
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 text-center transition-colors duration-300">
                            <div id="cust-avatar" class="w-20 h-20 rounded-full bg-blue-600 text-white text-2xl font-bold flex items-center justify-center mx-auto">KA</div>
                            <h3 id="cust-card-name" class="text-lg font-bold text-gray-800 dark:text-white mt-4">Karim Ahmed</h3>
                            <p id="cust-email" class="text-sm text-gray-500 dark:text-gray-400">karim@example.com</p>
                            <div class="flex justify-center gap-2 mt-3">
                                <span id="cust-group" class="bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-300 text-xs font-medium px-2.5 py-0.5 rounded-full">VIP Member</span>
                                <span id="cust-status" class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span>
                            </div>
                            <div class="grid grid-cols-3 gap-3 mt-6 pt-5 border-t border-gray-100 dark:border-gray-700">
                                <div><p id="cust-orders" class="text-lg font-bold text-gray-800 dark:text-white">24</p><p class="text-xs text-gray-500 dark:text-gray-400">Orders</p></div>
                                <div><p id="cust-spent" class="text-lg font-bold text-gray-800 dark:text-white">$2.5k</p><p class="text-xs text-gray-500 dark:text-gray-400">Spent</p></div>
                                <div><p id="cust-avg" class="text-lg font-bold text-gray-800 dark:text-white">$104</p><p class="text-xs text-gray-500 dark:text-gray-400">Avg Order</p></div>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                            <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Contact & Address</h3>
                            <div class="space-y-3 text-sm">
                                <div class="flex items-start gap-3"><i class="fa-solid fa-phone w-5 text-gray-400 mt-0.5"></i><span id="cust-phone" class="text-gray-700 dark:text-gray-300">+880 1711-000000</span></div>
                                <div class="flex items-start gap-3"><i class="fa-solid fa-envelope w-5 text-gray-400 mt-0.5"></i><span id="cust-contact-email" class="text-gray-700 dark:text-gray-300">karim@example.com</span></div>
                                <div class="flex items-start gap-3"><i class="fa-solid fa-location-dot w-5 text-gray-400 mt-0.5"></i><span id="cust-address" class="text-gray-700 dark:text-gray-300">House 18, Road 11, Banani, Dhaka 1213, Bangladesh</span></div>
                            </div>
                            <div class="mt-5 pt-4 border-t border-gray-100 dark:border-gray-700 flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-200">Account Active</span>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input id="cust-active-toggle" type="checkbox" class="sr-only peer" checked>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Right Details Area -->
                    <div class="xl:col-span-2 space-y-6">
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-bold text-gray-800 dark:text-white">Recent Orders</h3>
                                <a href="/orders" class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline">View All Orders</a>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                    <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                        <tr>
                                            <th class="px-4 py-3">Order ID</th>
                                            <th class="px-4 py-3">Date</th>
                                            <th class="px-4 py-3">Items</th>
                                            <th class="px-4 py-3">Amount</th>
                                            <th class="px-4 py-3">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="border-b dark:border-gray-700"><td class="px-4 py-3 font-medium text-blue-600 dark:text-blue-400">#ORD-5021</td><td class="px-4 py-3">Dec 30, 2026</td><td class="px-4 py-3">3 items</td><td class="px-4 py-3 font-semibold text-gray-800 dark:text-gray-200">$150.00</td><td class="px-4 py-3"><span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Processing</span></td></tr>
                                        <tr class="border-b dark:border-gray-700"><td class="px-4 py-3 font-medium text-blue-600 dark:text-blue-400">#ORD-4984</td><td class="px-4 py-3">Dec 18, 2026</td><td class="px-4 py-3">2 items</td><td class="px-4 py-3 font-semibold text-gray-800 dark:text-gray-200">$240.00</td><td class="px-4 py-3"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Completed</span></td></tr>
                                        <tr><td class="px-4 py-3 font-medium text-blue-600 dark:text-blue-400">#ORD-4920</td><td class="px-4 py-3">Dec 02, 2026</td><td class="px-4 py-3">1 item</td><td class="px-4 py-3 font-semibold text-gray-800 dark:text-gray-200">$89.00</td><td class="px-4 py-3"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Completed</span></td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                                <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Recent Activity</h3>
                                <ul class="space-y-4 text-sm">
                                    <li class="flex items-start gap-3"><span class="w-2.5 h-2.5 rounded-full bg-blue-500 mt-1.5 shrink-0"></span><div><p class="text-gray-800 dark:text-gray-200 font-medium">Placed order #ORD-5021</p><p class="text-xs text-gray-500 dark:text-gray-400">Yesterday, 10:45 AM</p></div></li>
                                    <li class="flex items-start gap-3"><span class="w-2.5 h-2.5 rounded-full bg-yellow-500 mt-1.5 shrink-0"></span><div><p class="text-gray-800 dark:text-gray-200 font-medium">Left a 5-star review on Smart Watch</p><p class="text-xs text-gray-500 dark:text-gray-400">Dec 21, 2026</p></div></li>
                                    <li class="flex items-start gap-3"><span class="w-2.5 h-2.5 rounded-full bg-purple-500 mt-1.5 shrink-0"></span><div><p class="text-gray-800 dark:text-gray-200 font-medium">Saved 2 items to Wishlist</p><p class="text-xs text-gray-500 dark:text-gray-400">Dec 15, 2026</p></div></li>
                                </ul>
                            </div>

                            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 transition-colors duration-300">
                                <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Admin Notes</h3>
                                <textarea rows="4" placeholder="Add internal note about this customer..." class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 outline-none focus:ring-2 focus:ring-blue-500 text-sm">Prefers afternoon delivery before 6 PM. Eligible for VIP express shipping.</textarea>
                                <button type="button" class="mt-3 w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">Save Note</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<!-- External JavaScript File -->
@endsection

@push('scripts')
<script>
        const customersData = {
            'CUST-1042': { name: 'Karim Ahmed', initials: 'KA', color: 'bg-blue-600', email: 'karim@example.com', phone: '+880 1711-000000', address: 'House 18, Road 11, Banani, Dhaka 1213, Bangladesh', joined: 'March 14, 2025', group: 'VIP Member', groupCls: 'bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-300', status: 'Active', statusCls: 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300', active: true, orders: '24', spent: '$2.5k', avg: '$104' },
            'CUST-1043': { name: 'Farah Khan', initials: 'FK', color: 'bg-emerald-600', email: 'farah@example.com', phone: '+880 1812-334455', address: 'Flat 4B, Agrabad Access Road, Chattogram 4100, Bangladesh', joined: 'May 02, 2025', group: 'VIP Member', groupCls: 'bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-300', status: 'Active', statusCls: 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300', active: true, orders: '18', spent: '$1.85k', avg: '$103' },
            'CUST-1044': { name: 'Nabil Rahman', initials: 'NR', color: 'bg-orange-500', email: 'nabil@example.com', phone: '+880 1913-556677', address: 'Zindabazar Commercial Area, Sylhet 3100, Bangladesh', joined: 'July 19, 2025', group: 'Wholesale', groupCls: 'bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300', status: 'Active', statusCls: 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300', active: true, orders: '15', spent: '$1.52k', avg: '$101' },
            'CUST-1045': { name: 'Sumaiya Chowdhury', initials: 'SC', color: 'bg-purple-600', email: 'sumaiya@example.com', phone: '+880 1614-778899', address: 'Shaheb Bazar, Boalia, Rajshahi 6100, Bangladesh', joined: 'October 08, 2025', group: 'Regular', groupCls: 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300', status: 'Inactive', statusCls: 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-300', active: false, orders: '6', spent: '$385', avg: '$64' },
            'CUST-1046': { name: 'Asif Iqbal', initials: 'AI', color: 'bg-red-500', email: 'asif@example.com', phone: '+880 1515-990011', address: 'KDA Avenue, Sonadanga, Khulna 9100, Bangladesh', joined: 'January 22, 2026', group: 'Regular', groupCls: 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300', status: 'Blocked', statusCls: 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-300', active: false, orders: '2', spent: '$110', avg: '$55' }
        };

        const params = new URLSearchParams(window.location.search);
        const custId = params.get('id');
        const c = customersData[custId];
        if (c) {
            document.title = `${c.name} - Customer Details`;
            document.getElementById('cust-heading-name').textContent = c.name;
            document.getElementById('cust-meta').textContent = `Customer ID #${custId} • Joined ${c.joined}`;
            const av = document.getElementById('cust-avatar');
            av.textContent = c.initials;
            av.className = `w-20 h-20 rounded-full ${c.color} text-white text-2xl font-bold flex items-center justify-center mx-auto`;
            document.getElementById('cust-card-name').textContent = c.name;
            document.getElementById('cust-email').textContent = c.email;
            document.getElementById('cust-contact-email').textContent = c.email;
            document.getElementById('cust-phone').textContent = c.phone;
            document.getElementById('cust-address').textContent = c.address;
            const grp = document.getElementById('cust-group');
            grp.textContent = c.group;
            grp.className = `${c.groupCls} text-xs font-medium px-2.5 py-0.5 rounded-full`;
            const st = document.getElementById('cust-status');
            st.textContent = c.status;
            st.className = `${c.statusCls} text-xs font-medium px-2.5 py-0.5 rounded-full`;
            document.getElementById('cust-orders').textContent = c.orders;
            document.getElementById('cust-spent').textContent = c.spent;
            document.getElementById('cust-avg').textContent = c.avg;
            document.getElementById('cust-active-toggle').checked = c.active;
        }
    </script>
@endpush
