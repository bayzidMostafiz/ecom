@extends('layouts.admin')

@section('title', 'Store Settings')
@section('header', 'Store Settings')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="max-w-6xl mx-auto">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Store Settings</h2>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Configure storefront branding, business identity, checkout options, and social links.</p>
                        </div>
                        
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                        <!-- Settings Sidebar (Internal) -->
                        <div class="md:col-span-3 space-y-1">
                            <a href="/settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-sliders w-5 mr-2"></i> General</a>
                            <a href="/store-settings" class="block w-full text-left px-4 py-3 bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-lg font-medium transition-colors border-l-4 border-blue-600 dark:border-blue-500"><i class="fa-solid fa-store w-5 mr-2"></i> Store</a>
                            <a href="/currency-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-coins w-5 mr-2"></i> Currency</a>
                            <a href="/tax-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-percent w-5 mr-2"></i> Tax</a>
                            <a href="/language-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-language w-5 mr-2"></i> Language</a>
                            <a href="/email-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-envelope w-5 mr-2"></i> Email</a>
                            <a href="/sms-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-comment-sms w-5 mr-2"></i> SMS</a>
                            <a href="/api-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-code w-5 mr-2"></i> API</a>
                            <a href="/security-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-shield-halved w-5 mr-2"></i> Security</a>
                        </div>
                        <!-- Settings Content -->
                        <div class="md:col-span-9 space-y-6">
                            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 sm:p-8 transition-colors duration-300">
                                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6 pb-4 border-b border-gray-100 dark:border-gray-700">Store Profile &amp; Branding</h3>
                                <form onsubmit="event.preventDefault(); showToast('Store settings saved.');">
                                    <div class="space-y-6">
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div class="flex items-center gap-4 p-4 rounded-xl border border-dashed border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700/40">
                                                <div class="w-16 h-16 rounded-xl bg-blue-600 text-white flex items-center justify-center text-2xl shrink-0"><i class="fa-solid fa-cart-shopping"></i></div>
                                                <div>
                                                    <p class="text-sm font-semibold text-gray-800 dark:text-white">Store Logo</p>
                                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">PNG or SVG, recommended 240x80px</p>
                                                    <button type="button" onclick="showToast('Logo upload dialog opened.')" class="mt-2 px-3 py-1.5 text-xs font-medium bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200">Change Logo</button>
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-4 p-4 rounded-xl border border-dashed border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700/40">
                                                <div class="w-16 h-16 rounded-xl bg-gray-900 text-blue-400 flex items-center justify-center text-2xl font-bold shrink-0 font-heading">eB</div>
                                                <div>
                                                    <p class="text-sm font-semibold text-gray-800 dark:text-white">Favicon</p>
                                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">ICO or PNG, square 64x64px</p>
                                                    <button type="button" onclick="showToast('Favicon upload dialog opened.')" class="mt-2 px-3 py-1.5 text-xs font-medium bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200">Upload Favicon</button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Storefront Tagline</label>
                                                <input type="text" value="Fast, Trusted Everyday Shopping" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Legal Business Name</label>
                                                <input type="text" value="eBazaar Commerce Ltd." class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none">
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Order ID Prefix</label>
                                                <input type="text" value="EBZ-" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Minimum Order Amount</label>
                                                <input type="number" value="250" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Trade License / BIN</label>
                                                <input type="text" value="TRAD/DSCC/048219" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none">
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Business Hours</label>
                                                <input type="text" value="Sat - Thu, 9:00 AM - 8:00 PM" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Support WhatsApp</label>
                                                <input type="tel" value="+880 1712-345678" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none">
                                            </div>
                                        </div>

                                        <div class="pt-6 border-t border-gray-100 dark:border-gray-700 space-y-4">
                                            <h4 class="text-sm font-semibold text-gray-800 dark:text-gray-200">Social Links</h4>
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div class="relative"><i class="fa-brands fa-facebook-f absolute left-3.5 top-3 text-gray-400"></i><input type="url" value="https://facebook.com/ebazaar" class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none"></div>
                                                <div class="relative"><i class="fa-brands fa-instagram absolute left-3.5 top-3 text-gray-400"></i><input type="url" value="https://instagram.com/ebazaar" class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none"></div>
                                                <div class="relative"><i class="fa-brands fa-youtube absolute left-3.5 top-3 text-gray-400"></i><input type="url" value="https://youtube.com/@ebazaar" class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none"></div>
                                                <div class="relative"><i class="fa-brands fa-tiktok absolute left-3.5 top-3 text-gray-400"></i><input type="url" value="https://tiktok.com/@ebazaar" class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none"></div>
                                            </div>
                                        </div>

                                        <div class="pt-6 border-t border-gray-100 dark:border-gray-700 space-y-3">
                                            <label class="flex items-center justify-between cursor-pointer">
                                                <div>
                                                    <p class="text-sm font-medium text-gray-800 dark:text-gray-200">Guest Checkout</p>
                                                    <p class="text-xs text-gray-500 dark:text-gray-400">Allow shoppers to place orders without creating an account.</p>
                                                </div>
                                                <div class="relative shrink-0"><input type="checkbox" class="sr-only peer" checked><div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 rounded-full peer peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div></div>
                                            </label>
                                            <label class="flex items-center justify-between cursor-pointer">
                                                <div>
                                                    <p class="text-sm font-medium text-gray-800 dark:text-gray-200">Multi-Vendor Storefront</p>
                                                    <p class="text-xs text-gray-500 dark:text-gray-400">Display seller badges and dedicated store pages publicly.</p>
                                                </div>
                                                <div class="relative shrink-0"><input type="checkbox" class="sr-only peer" checked><div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 rounded-full peer peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div></div>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-700 flex justify-end">
                                        <button type="submit" class="px-6 py-2 bg-blue-600 rounded-lg text-white hover:bg-blue-700 transition-colors font-medium">Save Store Settings</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
@endsection

@section('modals')
<div id="toast" class="hidden fixed top-20 right-6 z-50 flex items-center gap-2.5 bg-gray-900 dark:bg-gray-700 text-white px-4 py-3 rounded-lg shadow-lg border border-gray-700 dark:border-gray-600 text-sm">
        <i class="fa-solid fa-circle-check text-green-400"></i>
        <span id="toast-msg">Settings saved successfully.</span>
    </div>
@endsection

@push('scripts')
<script>
        function showToast(msg) {
            var toast = document.getElementById('toast');
            var text = document.getElementById('toast-msg');
            if (!toast || !text) return;
            text.textContent = msg || 'Settings saved successfully.';
            toast.classList.remove('hidden');
            clearTimeout(window.__toastTimer);
            window.__toastTimer = setTimeout(function () {
                toast.classList.add('hidden');
            }, 2600);
        }
        function copyText(val, label) {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(val).catch(function () {});
            }
            showToast((label || 'Value') + ' copied to clipboard.');
        }
        function toggleSecret(id, btn) {
            var input = document.getElementById(id);
            if (!input) return;
            var icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                if (icon) { icon.classList.replace('fa-eye', 'fa-eye-slash'); }
            } else {
                input.type = 'password';
                if (icon) { icon.classList.replace('fa-eye-slash', 'fa-eye'); }
            }
        }
    </script>
@endpush
