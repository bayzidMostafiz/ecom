@php
    $currentSlug = $currentSlug ?? (request()->path() === '/' ? 'index' : trim(request()->path(), '/'));
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Overview') - eBazaar Panel</title>
    <!-- Apply dark mode BEFORE first paint to prevent white flash on navigation -->
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('color-theme');
                if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            } catch (e) {}
        })();
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                        heading: ['Lato', 'sans-serif'],
                    },
                },
            },
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="bg-gray-100 dark:bg-gray-900 font-sans antialiased text-gray-900 dark:text-gray-200 transition-colors duration-300">
    <div class="flex h-screen overflow-hidden">
        <div id="sidebar-overlay" class="fixed inset-0 bg-gray-900/50 z-30 hidden md:hidden"></div>
        <aside id="sidebar" class="fixed md:relative z-40 w-72 bg-gray-900 text-gray-300 flex flex-col h-screen transition-transform duration-300 -translate-x-full md:translate-x-0">
            <a href="{{ url('/') }}" class="h-16 flex items-center px-6 bg-gray-950 border-b border-gray-800 shrink-0">
                <i class="fa-solid fa-cart-shopping text-blue-500 text-2xl mr-3"></i>
                <span class="font-heading text-white text-xl font-bold tracking-wider">eBazaar Panel</span>
            </a>
            <nav class="flex-1 overflow-y-auto sidebar-scroll py-4 px-3 space-y-1">


                <!-- 1. Dashboard -->
                <div>
                    <button onclick="toggleMenu('dashboard')" class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg hover:bg-gray-800 hover:text-white transition-colors">
                        <div class="flex items-center">
                            <i class="fa-solid fa-chart-line w-6 text-center"></i>
                            <span class="ml-3 font-medium">Dashboard</span>
                        </div>
                        <i id="dashboard-icon" class="fa-solid fa-chevron-down text-xs transition-transform duration-300 {{ in_array($currentSlug ?? 'index', ['index','revenue','recent-orders','top-products','visitors']) ? 'rotate-180' : '' }}"></i>
                    </button>
                    <ul id="dashboard" class="submenu {{ in_array($currentSlug ?? 'index', ['index','revenue','recent-orders','top-products','visitors']) ? 'open' : '' }} ml-9 mt-1 space-y-1 text-sm">
                        <li><a href="{{ url('/') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['index']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Overview</a></li>
                        <li><a href="{{ url('/revenue') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['revenue']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Revenue</a></li>
                        <li><a href="{{ url('/recent-orders') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['recent-orders']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Recent Orders</a></li>
                        <li><a href="{{ url('/top-products') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['top-products']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Top Products</a></li>
                        <li><a href="{{ url('/visitors') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['visitors']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Visitors</a></li>
                    </ul>
                </div>

                <!-- 2. Products -->
                <div>
                    <button onclick="toggleMenu('products')" class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg hover:bg-gray-800 hover:text-white transition-colors">
                        <div class="flex items-center">
                            <i class="fa-solid fa-box-open w-6 text-center"></i>
                            <span class="ml-3 font-medium">Products</span>
                        </div>
                        <i id="products-icon" class="fa-solid fa-chevron-down text-xs transition-transform duration-300 {{ in_array($currentSlug ?? 'index', ['products','add-product','categories','subcategories','brands','tags','reviews','variations','attributes','bulk-upload','import-export']) ? 'rotate-180' : '' }}"></i>
                    </button>
                    <ul id="products" class="submenu {{ in_array($currentSlug ?? 'index', ['products','add-product','categories','subcategories','brands','tags','reviews','variations','attributes','bulk-upload','import-export']) ? 'open' : '' }} ml-9 mt-1 space-y-1 text-sm">
                        <li><a href="{{ url('/products') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['products']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">All Products</a></li>
                        <li><a href="{{ url('/add-product') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['add-product']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Add New</a></li>
                        <li><a href="{{ url('/categories') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['categories']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Categories</a></li>
                        <li><a href="{{ url('/subcategories') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['subcategories']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Subcategories</a></li>
                        <li><a href="{{ url('/brands') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['brands']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Brands</a></li>
                        <li><a href="{{ url('/tags') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['tags']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Tags</a></li>
                        <li><a href="{{ url('/reviews') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['reviews']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Reviews</a></li>
                        <li><a href="{{ url('/variations') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['variations']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Variations</a></li>
                        <li><a href="{{ url('/attributes') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['attributes']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Attributes</a></li>
                        <li><a href="{{ url('/bulk-upload') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['bulk-upload']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Bulk Upload</a></li>
                        <li><a href="{{ url('/import-export') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['import-export']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Import/Export</a></li>
                    </ul>
                </div>

                <!-- 3. Orders -->
                <div>
                    <button onclick="toggleMenu('orders')" class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg hover:bg-gray-800 hover:text-white transition-colors">
                        <div class="flex items-center">
                            <i class="fa-solid fa-bag-shopping w-6 text-center"></i>
                            <span class="ml-3 font-medium">Orders</span>
                        </div>
                        <i id="orders-icon" class="fa-solid fa-chevron-down text-xs transition-transform duration-300 {{ in_array($currentSlug ?? 'index', ['orders','pending-orders','processing-orders','completed-orders','cancelled-orders','returned-orders','invoices','shipments']) ? 'rotate-180' : '' }}"></i>
                    </button>
                    <ul id="orders" class="submenu {{ in_array($currentSlug ?? 'index', ['orders','pending-orders','processing-orders','completed-orders','cancelled-orders','returned-orders','invoices','shipments']) ? 'open' : '' }} ml-9 mt-1 space-y-1 text-sm">
                        <li><a href="{{ url('/orders') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['orders']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">All Orders</a></li>
                        <li><a href="{{ url('/pending-orders') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['pending-orders']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Pending</a></li>
                        <li><a href="{{ url('/processing-orders') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['processing-orders']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Processing</a></li>
                        <li><a href="{{ url('/completed-orders') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['completed-orders']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Completed</a></li>
                        <li><a href="{{ url('/cancelled-orders') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['cancelled-orders']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Cancelled</a></li>
                        <li><a href="{{ url('/returned-orders') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['returned-orders']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Returned</a></li>
                        <li><a href="{{ url('/invoices') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['invoices']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Invoices</a></li>
                        <li><a href="{{ url('/shipments') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['shipments']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Shipments</a></li>
                    </ul>
                </div>

                <!-- 4. Customers -->
                <div>
                    <button onclick="toggleMenu('customers')" class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg hover:bg-gray-800 hover:text-white transition-colors">
                        <div class="flex items-center">
                            <i class="fa-solid fa-users w-6 text-center"></i>
                            <span class="ml-3 font-medium">Customers</span>
                        </div>
                        <i id="customers-icon" class="fa-solid fa-chevron-down text-xs transition-transform duration-300 {{ in_array($currentSlug ?? 'index', ['customers','customer-groups','wishlists','customer-details']) ? 'rotate-180' : '' }}"></i>
                    </button>
                    <ul id="customers" class="submenu {{ in_array($currentSlug ?? 'index', ['customers','customer-groups','wishlists','customer-details']) ? 'open' : '' }} ml-9 mt-1 space-y-1 text-sm">
                        <li><a href="{{ url('/customers') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['customers','customer-details']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">All Customers</a></li>
                        <li><a href="{{ url('/customer-groups') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['customer-groups']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Groups</a></li>
                        <li><a href="{{ url('/wishlists') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['wishlists']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Wishlists</a></li>
                    </ul>
                </div>

                <!-- 5. Vendors -->
                <div>
                    <button onclick="toggleMenu('vendors')" class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg hover:bg-gray-800 hover:text-white transition-colors">
                        <div class="flex items-center">
                            <i class="fa-solid fa-store w-6 text-center"></i>
                            <span class="ml-3 font-medium">Vendors</span>
                        </div>
                        <i id="vendors-icon" class="fa-solid fa-chevron-down text-xs transition-transform duration-300 {{ in_array($currentSlug ?? 'index', ['vendors','vendor-requests','vendor-products','vendor-withdrawals','vendor-commissions','vendor-details']) ? 'rotate-180' : '' }}"></i>
                    </button>
                    <ul id="vendors" class="submenu {{ in_array($currentSlug ?? 'index', ['vendors','vendor-requests','vendor-products','vendor-withdrawals','vendor-commissions','vendor-details']) ? 'open' : '' }} ml-9 mt-1 space-y-1 text-sm">
                        <li><a href="{{ url('/vendors') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['vendors','vendor-details']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">All Vendors</a></li>
                        <li><a href="{{ url('/vendor-requests') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['vendor-requests']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Requests</a></li>
                        <li><a href="{{ url('/vendor-products') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['vendor-products']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Products</a></li>
                        <li><a href="{{ url('/vendor-withdrawals') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['vendor-withdrawals']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Withdrawals</a></li>
                        <li><a href="{{ url('/vendor-commissions') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['vendor-commissions']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Commissions</a></li>
                    </ul>
                </div>

                <!-- 6. Content -->
                <div>
                    <button onclick="toggleMenu('content')" class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg hover:bg-gray-800 hover:text-white transition-colors">
                        <div class="flex items-center">
                            <i class="fa-solid fa-layer-group w-6 text-center"></i>
                            <span class="ml-3 font-medium">Content</span>
                        </div>
                        <i id="content-icon" class="fa-solid fa-chevron-down text-xs transition-transform duration-300 {{ in_array($currentSlug ?? 'index', ['banners','sliders','pages','blogs','faqs','testimonials']) ? 'rotate-180' : '' }}"></i>
                    </button>
                    <ul id="content" class="submenu {{ in_array($currentSlug ?? 'index', ['banners','sliders','pages','blogs','faqs','testimonials']) ? 'open' : '' }} ml-9 mt-1 space-y-1 text-sm">
                        <li><a href="{{ url('/banners') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['banners']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Banners</a></li>
                        <li><a href="{{ url('/sliders') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['sliders']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Sliders</a></li>
                        <li><a href="{{ url('/pages') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['pages']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Pages</a></li>
                        <li><a href="{{ url('/blogs') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['blogs']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Blogs</a></li>
                        <li><a href="{{ url('/faqs') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['faqs']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">FAQs</a></li>
                        <li><a href="{{ url('/testimonials') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['testimonials']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Testimonials</a></li>
                    </ul>
                </div>

                <!-- 7. Marketing -->
                <div>
                    <button onclick="toggleMenu('marketing')" class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg hover:bg-gray-800 hover:text-white transition-colors">
                        <div class="flex items-center">
                            <i class="fa-solid fa-bullhorn w-6 text-center"></i>
                            <span class="ml-3 font-medium">Marketing</span>
                        </div>
                        <i id="marketing-icon" class="fa-solid fa-chevron-down text-xs transition-transform duration-300 {{ in_array($currentSlug ?? 'index', ['coupons','campaigns','flash-sales','email-marketing','push-notifications','sms-marketing','referrals','affiliates']) ? 'rotate-180' : '' }}"></i>
                    </button>
                    <ul id="marketing" class="submenu {{ in_array($currentSlug ?? 'index', ['coupons','campaigns','flash-sales','email-marketing','push-notifications','sms-marketing','referrals','affiliates']) ? 'open' : '' }} ml-9 mt-1 space-y-1 text-sm">
                        <li><a href="{{ url('/coupons') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['coupons']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Coupons</a></li>
                        <li><a href="{{ url('/campaigns') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['campaigns']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Campaigns</a></li>
                        <li><a href="{{ url('/flash-sales') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['flash-sales']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Flash Sales</a></li>
                        <li><a href="{{ url('/email-marketing') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['email-marketing']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Email</a></li>
                        <li><a href="{{ url('/push-notifications') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['push-notifications']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Push Notifications</a></li>
                        <li><a href="{{ url('/sms-marketing') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['sms-marketing']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">SMS</a></li>
                        <li><a href="{{ url('/referrals') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['referrals']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Referrals</a></li>
                        <li><a href="{{ url('/affiliates') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['affiliates']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Affiliates</a></li>
                    </ul>
                </div>

                <!-- 8. Payments -->
                <div>
                    <button onclick="toggleMenu('payments')" class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg hover:bg-gray-800 hover:text-white transition-colors">
                        <div class="flex items-center">
                            <i class="fa-solid fa-credit-card w-6 text-center"></i>
                            <span class="ml-3 font-medium">Payments</span>
                        </div>
                        <i id="payments-icon" class="fa-solid fa-chevron-down text-xs transition-transform duration-300 {{ in_array($currentSlug ?? 'index', ['payment-methods','transactions','refunds','wallet','payouts']) ? 'rotate-180' : '' }}"></i>
                    </button>
                    <ul id="payments" class="submenu {{ in_array($currentSlug ?? 'index', ['payment-methods','transactions','refunds','wallet','payouts']) ? 'open' : '' }} ml-9 mt-1 space-y-1 text-sm">
                        <li><a href="{{ url('/payment-methods') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['payment-methods']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Methods</a></li>
                        <li><a href="{{ url('/transactions') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['transactions']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Transactions</a></li>
                        <li><a href="{{ url('/refunds') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['refunds']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Refunds</a></li>
                        <li><a href="{{ url('/wallet') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['wallet']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Wallet</a></li>
                        <li><a href="{{ url('/payouts') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['payouts']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Payouts</a></li>
                    </ul>
                </div>

                <!-- 9. Shipping -->
                <div>
                    <button onclick="toggleMenu('shipping')" class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg hover:bg-gray-800 hover:text-white transition-colors">
                        <div class="flex items-center">
                            <i class="fa-solid fa-truck-fast w-6 text-center"></i>
                            <span class="ml-3 font-medium">Shipping</span>
                        </div>
                        <i id="shipping-icon" class="fa-solid fa-chevron-down text-xs transition-transform duration-300 {{ in_array($currentSlug ?? 'index', ['shipping-methods','shipping-zones','shipping-charges','couriers','tracking']) ? 'rotate-180' : '' }}"></i>
                    </button>
                    <ul id="shipping" class="submenu {{ in_array($currentSlug ?? 'index', ['shipping-methods','shipping-zones','shipping-charges','couriers','tracking']) ? 'open' : '' }} ml-9 mt-1 space-y-1 text-sm">
                        <li><a href="{{ url('/shipping-methods') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['shipping-methods']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Methods</a></li>
                        <li><a href="{{ url('/shipping-zones') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['shipping-zones']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Zones</a></li>
                        <li><a href="{{ url('/shipping-charges') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['shipping-charges']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Charges</a></li>
                        <li><a href="{{ url('/couriers') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['couriers']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Couriers</a></li>
                        <li><a href="{{ url('/tracking') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['tracking']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Tracking</a></li>
                    </ul>
                </div>

                <!-- 10. Inventory -->
                <div>
                    <button onclick="toggleMenu('inventory')" class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg hover:bg-gray-800 hover:text-white transition-colors">
                        <div class="flex items-center">
                            <i class="fa-solid fa-boxes-stacked w-6 text-center"></i>
                            <span class="ml-3 font-medium">Inventory</span>
                        </div>
                        <i id="inventory-icon" class="fa-solid fa-chevron-down text-xs transition-transform duration-300 {{ in_array($currentSlug ?? 'index', ['inventory','stock-alerts','purchases','suppliers']) ? 'rotate-180' : '' }}"></i>
                    </button>
                    <ul id="inventory" class="submenu {{ in_array($currentSlug ?? 'index', ['inventory','stock-alerts','purchases','suppliers']) ? 'open' : '' }} ml-9 mt-1 space-y-1 text-sm">
                        <li><a href="{{ url('/inventory') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['inventory']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Stock</a></li>
                        <li><a href="{{ url('/stock-alerts') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['stock-alerts']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Alerts</a></li>
                        <li><a href="{{ url('/purchases') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['purchases']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Purchases</a></li>
                        <li><a href="{{ url('/suppliers') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['suppliers']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Suppliers</a></li>
                    </ul>
                </div>

                <!-- 11. Reports -->
                <div>
                    <button onclick="toggleMenu('reports')" class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg hover:bg-gray-800 hover:text-white transition-colors">
                        <div class="flex items-center">
                            <i class="fa-solid fa-chart-pie w-6 text-center"></i>
                            <span class="ml-3 font-medium">Reports</span>
                        </div>
                        <i id="reports-icon" class="fa-solid fa-chevron-down text-xs transition-transform duration-300 {{ in_array($currentSlug ?? 'index', ['sales','product-reports','customer-reports','tax-reports','profit-loss','abandoned-carts']) ? 'rotate-180' : '' }}"></i>
                    </button>
                    <ul id="reports" class="submenu {{ in_array($currentSlug ?? 'index', ['sales','product-reports','customer-reports','tax-reports','profit-loss','abandoned-carts']) ? 'open' : '' }} ml-9 mt-1 space-y-1 text-sm">
                        <li><a href="{{ url('/sales') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['sales']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Sales</a></li>
                        <li><a href="{{ url('/product-reports') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['product-reports']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Products</a></li>
                        <li><a href="{{ url('/customer-reports') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['customer-reports']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Customers</a></li>
                        <li><a href="{{ url('/tax-reports') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['tax-reports']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Taxes</a></li>
                        <li><a href="{{ url('/profit-loss') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['profit-loss']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Profit/Loss</a></li>
                        <li><a href="{{ url('/abandoned-carts') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['abandoned-carts']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Abandoned Cart</a></li>
                    </ul>
                </div>

                <!-- 12. Users & Roles -->
                <div>
                    <button onclick="toggleMenu('users')" class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg hover:bg-gray-800 hover:text-white transition-colors">
                        <div class="flex items-center">
                            <i class="fa-solid fa-user-shield w-6 text-center"></i>
                            <span class="ml-3 font-medium">Users & Roles</span>
                        </div>
                        <i id="users-icon" class="fa-solid fa-chevron-down text-xs transition-transform duration-300 {{ in_array($currentSlug ?? 'index', ['admins','staff','roles','activity-logs']) ? 'rotate-180' : '' }}"></i>
                    </button>
                    <ul id="users" class="submenu {{ in_array($currentSlug ?? 'index', ['admins','staff','roles','activity-logs']) ? 'open' : '' }} ml-9 mt-1 space-y-1 text-sm">
                        <li><a href="{{ url('/admins') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['admins']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Admins</a></li>
                        <li><a href="{{ url('/staff') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['staff']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Staff</a></li>
                        <li><a href="{{ url('/roles') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['roles']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Roles</a></li>
                        <li><a href="{{ url('/activity-logs') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['activity-logs']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Logs</a></li>
                    </ul>
                </div>

                <!-- 13. Customization -->
                <div>
                    <button onclick="toggleMenu('customization')" class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg hover:bg-gray-800 hover:text-white transition-colors">
                        <div class="flex items-center">
                            <i class="fa-solid fa-paint-roller w-6 text-center"></i>
                            <span class="ml-3 font-medium">Customization</span>
                        </div>
                        <i id="customization-icon" class="fa-solid fa-chevron-down text-xs transition-transform duration-300 {{ in_array($currentSlug ?? 'index', ['themes','homepage-builder','menus','footer-builder','header-builder','seo']) ? 'rotate-180' : '' }}"></i>
                    </button>
                    <ul id="customization" class="submenu {{ in_array($currentSlug ?? 'index', ['themes','homepage-builder','menus','footer-builder','header-builder','seo']) ? 'open' : '' }} ml-9 mt-1 space-y-1 text-sm">
                        <li><a href="{{ url('/themes') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['themes']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Themes</a></li>
                        <li><a href="{{ url('/homepage-builder') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['homepage-builder']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Homepage</a></li>
                        <li><a href="{{ url('/menus') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['menus']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Menus</a></li>
                        <li><a href="{{ url('/footer-builder') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['footer-builder']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Footer</a></li>
                        <li><a href="{{ url('/header-builder') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['header-builder']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Header</a></li>
                        <li><a href="{{ url('/seo') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['seo']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">SEO</a></li>
                    </ul>
                </div>

                <!-- 14. Communication -->
                <div>
                    <button onclick="toggleMenu('communication')" class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg hover:bg-gray-800 hover:text-white transition-colors">
                        <div class="flex items-center">
                            <i class="fa-solid fa-comments w-6 text-center"></i>
                            <span class="ml-3 font-medium">Communication</span>
                        </div>
                        <i id="communication-icon" class="fa-solid fa-chevron-down text-xs transition-transform duration-300 {{ in_array($currentSlug ?? 'index', ['live-chat','tickets','messages','subscribers']) ? 'rotate-180' : '' }}"></i>
                    </button>
                    <ul id="communication" class="submenu {{ in_array($currentSlug ?? 'index', ['live-chat','tickets','messages','subscribers']) ? 'open' : '' }} ml-9 mt-1 space-y-1 text-sm">
                        <li><a href="{{ url('/live-chat') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['live-chat']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Chat</a></li>
                        <li><a href="{{ url('/tickets') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['tickets']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Tickets</a></li>
                        <li><a href="{{ url('/messages') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['messages']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Messages</a></li>
                        <li><a href="{{ url('/subscribers') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['subscribers']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Subscribers</a></li>
                    </ul>
                </div>

                <!-- 15. Settings -->
                <div>
                    <button onclick="toggleMenu('settings')" class="w-full flex items-center justify-between px-3 py-2.5 rounded-lg hover:bg-gray-800 hover:text-white transition-colors">
                        <div class="flex items-center">
                            <i class="fa-solid fa-gear w-6 text-center"></i>
                            <span class="ml-3 font-medium">Settings</span>
                        </div>
                        <i id="settings-icon" class="fa-solid fa-chevron-down text-xs transition-transform duration-300 {{ in_array($currentSlug ?? 'index', ['settings','store-settings','currency-settings','tax-settings','language-settings','email-settings','sms-settings','api-settings','security-settings']) ? 'rotate-180' : '' }}"></i>
                    </button>
                    <ul id="settings" class="submenu {{ in_array($currentSlug ?? 'index', ['settings','store-settings','currency-settings','tax-settings','language-settings','email-settings','sms-settings','api-settings','security-settings']) ? 'open' : '' }} ml-9 mt-1 space-y-1 text-sm">
                        <li><a href="{{ url('/settings') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['settings']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">General</a></li>
                        <li><a href="{{ url('/store-settings') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['store-settings']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Store</a></li>
                        <li><a href="{{ url('/currency-settings') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['currency-settings']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Currency</a></li>
                        <li><a href="{{ url('/tax-settings') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['tax-settings']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Tax</a></li>
                        <li><a href="{{ url('/language-settings') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['language-settings']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Language</a></li>
                        <li><a href="{{ url('/email-settings') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['email-settings']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Email</a></li>
                        <li><a href="{{ url('/sms-settings') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['sms-settings']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">SMS</a></li>
                        <li><a href="{{ url('/api-settings') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['api-settings']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">API</a></li>
                        <li><a href="{{ url('/security-settings') }}" class="block py-1.5 px-3 rounded-md {{ in_array($currentSlug ?? 'index', ['security-settings']) ? 'bg-gray-800 text-white' : 'hover:bg-gray-800 hover:text-white' }}">Security</a></li>
                    </ul>
                </div>

            
            </nav>
        </aside>
        <main class="flex-1 flex flex-col bg-gray-50 dark:bg-gray-900 overflow-hidden transition-colors duration-300">
            <header class="h-16 bg-white dark:bg-gray-800 shadow-sm border-b border-transparent dark:border-gray-700 flex items-center justify-between px-6 z-10 transition-colors duration-300">
                <div class="flex items-center">
                    <button id="sidebar-toggle" class="md:hidden mr-4 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-white focus:outline-none">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                    <h1 class="text-xl font-semibold text-gray-800 dark:text-white">@yield('header', 'Dashboard Overview')</h1>
                </div>
                <div class="flex items-center space-x-5 text-gray-500 dark:text-gray-400">
                    <a id="header-currency-badge" href="{{ url('/currency-settings') }}" title="Change store currency" class="hidden sm:inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-1 rounded-full bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 hover:opacity-80">
                        {{ $storeCurrency['symbol'] ?? '$' }} {{ $storeCurrency['code'] ?? 'USD' }}
                    </a>
                    <span class="hidden md:inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-1 rounded-full bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-300">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Live MySQL
                    </span>
                    <button id="theme-toggle" class="hover:text-gray-700 dark:hover:text-white focus:outline-none">
                        <i id="theme-icon" class="fa-solid fa-moon text-xl transition-transform"></i>
                    </button>
                    <!-- Live MySQL Notifications Dropdown -->
                    <div class="relative">
                        <button type="button" id="notif-bell-btn" aria-label="Notifications" class="relative hover:text-gray-700 dark:hover:text-white focus:outline-none">
                            <i class="fa-regular fa-bell text-xl"></i>
                            @if (!empty($headerNotifications))
                                <span id="notif-dot" class="absolute -top-0.5 -right-0.5 w-2 h-2 rounded-full bg-red-500"></span>
                            @endif
                        </button>
                        <div id="notif-dropdown" class="hidden absolute right-0 mt-2 w-80 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-100 dark:border-gray-700 z-50 overflow-hidden">
                            <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
                                <span class="text-sm font-semibold text-gray-800 dark:text-white font-heading">Notifications</span>
                                <button type="button" id="notif-mark-read" class="text-xs text-blue-600 dark:text-blue-400 hover:underline">Mark all read</button>
                            </div>
                            <div class="divide-y divide-gray-100 dark:divide-gray-700 max-h-72 overflow-y-auto text-sm">
                                @forelse ($headerNotifications ?? [] as $n)
                                    <a href="{{ url($n['url']) }}" class="flex items-start gap-3 px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                        <i class="fa-solid {{ $n['icon'] }} {{ $n['color'] }} mt-1"></i>
                                        <div>
                                            <p class="font-medium text-gray-800 dark:text-gray-100">{{ $n['title'] }}</p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $n['meta'] }}</p>
                                        </div>
                                    </a>
                                @empty
                                    <p class="px-4 py-6 text-center text-xs text-gray-500">No new notifications.</p>
                                @endforelse
                            </div>
                            <a href="{{ url('/activity-logs') }}" class="block px-4 py-2.5 text-center text-xs font-medium text-blue-600 dark:text-blue-400 bg-gray-50 dark:bg-gray-700/40 hover:underline">View activity logs</a>
                        </div>
                    </div>
                    @php
                        $adminName = $headerAdmin->name ?? 'Admin User';
                        $adminEmail = $headerAdmin->email ?? 'admin@ebazaar.com';
                        $adminInitial = strtoupper(substr(trim($adminName), 0, 1));
                    @endphp
                    <div class="relative">
                        <button id="user-menu-button" class="w-8 h-8 rounded-full bg-blue-500 text-white flex items-center justify-center font-bold focus:outline-none ring-2 ring-transparent hover:ring-blue-300 transition-all">{{ $adminInitial }}</button>
                        <div id="user-dropdown" class="hidden absolute right-0 mt-2 w-52 bg-white dark:bg-gray-800 rounded-md shadow-lg py-1 border border-gray-100 dark:border-gray-700 z-50">
                            <div class="px-4 py-2 border-b border-gray-100 dark:border-gray-700">
                                <p class="text-sm font-semibold text-gray-800 dark:text-white">{{ $adminName }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ $adminEmail }}</p>
                            </div>
                            <a href="{{ url('/profile') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700"><i class="fa-solid fa-user mr-2"></i> Update Profile</a>
                            <a href="{{ url('/settings') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700"><i class="fa-solid fa-gear mr-2"></i> Settings</a>
                            <a href="{{ url('/api/v1/store/products') }}" target="_blank" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700"><i class="fa-solid fa-code mr-2"></i> JSON API</a>
                            <div class="border-t border-gray-100 dark:border-gray-700 mt-1"></div>
                            <a href="#" class="block px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-gray-100 dark:hover:bg-gray-700"><i class="fa-solid fa-arrow-right-from-bracket mr-2"></i> Logout</a>
                        </div>
                    </div>
                </div>
            </header>
            @if (session('success'))
                <div class="mx-6 mt-4 px-4 py-3 rounded-lg bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 border border-green-200 dark:border-green-800 text-sm flex items-center gap-2 shrink-0">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="mx-6 mt-4 px-4 py-3 rounded-lg bg-red-100 dark:bg-red-900/40 text-red-800 dark:text-red-300 border border-red-200 dark:border-red-800 text-sm flex items-center gap-2 shrink-0">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
    @yield('modals')
    <script src="{{ asset('js/script.js') }}"></script>
    @stack('scripts')
</body>
</html>