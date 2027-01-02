@extends('layouts.admin')

@section('title', 'Email Settings')
@section('header', 'Email Settings')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="max-w-6xl mx-auto">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Email Settings</h2>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Configure SMTP mail servers, sender identity, and automated email notifications.</p>
                        </div>
                        
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                        <!-- Settings Sidebar (Internal) -->
                        <div class="md:col-span-3 space-y-1">
                            <a href="/settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-sliders w-5 mr-2"></i> General</a>
                            <a href="/store-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-store w-5 mr-2"></i> Store</a>
                            <a href="/currency-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-coins w-5 mr-2"></i> Currency</a>
                            <a href="/tax-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-percent w-5 mr-2"></i> Tax</a>
                            <a href="/language-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-language w-5 mr-2"></i> Language</a>
                            <a href="/email-settings" class="block w-full text-left px-4 py-3 bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-lg font-medium transition-colors border-l-4 border-blue-600 dark:border-blue-500"><i class="fa-solid fa-envelope w-5 mr-2"></i> Email</a>
                            <a href="/sms-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-comment-sms w-5 mr-2"></i> SMS</a>
                            <a href="/api-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-code w-5 mr-2"></i> API</a>
                            <a href="/security-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-shield-halved w-5 mr-2"></i> Security</a>
                        </div>
                        <!-- Settings Content -->
                        <div class="md:col-span-9 space-y-6">
                            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 sm:p-8">
                                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6 pb-4 border-b border-gray-100 dark:border-gray-700">SMTP &amp; Mail Driver</h3>
                                <form onsubmit="event.preventDefault(); showToast('Email settings saved.');">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Mail Driver</label>
                                            <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none">
                                                <option selected>SMTP</option>
                                                <option>SendGrid</option>
                                                <option>Mailgun</option>
                                                <option>Amazon SES</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Encryption</label>
                                            <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none">
                                                <option selected>TLS</option>
                                                <option>SSL</option>
                                                <option>None</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">SMTP Host</label>
                                            <input type="text" value="smtp.mailgun.org" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">SMTP Port</label>
                                            <input type="number" value="587" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Username</label>
                                            <input type="text" value="postmaster@mg.ebazaar.com" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Password</label>
                                            <div class="relative">
                                                <input id="smtp-pass" type="password" value="smtp-secret-token-9482" class="w-full pl-4 pr-10 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none">
                                                <button type="button" onclick="toggleSecret('smtp-pass', this)" class="absolute right-3 top-2.5 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><i class="fa-regular fa-eye"></i></button>
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">From Name</label>
                                            <input type="text" value="eBazaar Notifications" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">From Email Address</label>
                                            <input type="email" value="no-reply@ebazaar.com" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none">
                                        </div>
                                    </div>
                                    <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-700 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                        <div class="flex gap-2">
                                            <input type="email" placeholder="test@example.com" class="px-3.5 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none">
                                            <button type="button" onclick="showToast('Test email queued for delivery.')" class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 text-sm font-medium">Send Test</button>
                                        </div>
                                        <button type="submit" class="px-6 py-2 bg-blue-600 rounded-lg text-white hover:bg-blue-700 text-sm font-medium">Save Mail Config</button>
                                    </div>
                                </form>
                            </div>

                            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Automated Email Triggers</h3>
                                <div class="divide-y divide-gray-100 dark:divide-gray-700">
                                    <label class="py-3 flex items-center justify-between cursor-pointer"><span class="text-sm text-gray-700 dark:text-gray-300">Order Confirmation &amp; Invoice</span><div class="relative"><input type="checkbox" class="sr-only peer" checked><div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 rounded-full peer peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div></div></label>
                                    <label class="py-3 flex items-center justify-between cursor-pointer"><span class="text-sm text-gray-700 dark:text-gray-300">Shipment Tracking Updates</span><div class="relative"><input type="checkbox" class="sr-only peer" checked><div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 rounded-full peer peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div></div></label>
                                    <label class="py-3 flex items-center justify-between cursor-pointer"><span class="text-sm text-gray-700 dark:text-gray-300">Vendor Approval &amp; Payout Notice</span><div class="relative"><input type="checkbox" class="sr-only peer" checked><div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 rounded-full peer peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div></div></label>
                                    <label class="py-3 flex items-center justify-between cursor-pointer"><span class="text-sm text-gray-700 dark:text-gray-300">Abandoned Cart Reminder (24h)</span><div class="relative"><input type="checkbox" class="sr-only peer"><div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 rounded-full peer peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div></div></label>
                                </div>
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
