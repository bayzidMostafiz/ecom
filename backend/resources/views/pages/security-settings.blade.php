@extends('layouts.admin')

@section('title', 'Security Settings')
@section('header', 'Security Settings')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="max-w-6xl mx-auto">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Security Settings</h2>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Configure 2FA, SSL enforcement, session timeouts, IP allowlists, and active logins.</p>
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
                            <a href="/email-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-envelope w-5 mr-2"></i> Email</a>
                            <a href="/sms-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-comment-sms w-5 mr-2"></i> SMS</a>
                            <a href="/api-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-code w-5 mr-2"></i> API</a>
                            <a href="/security-settings" class="block w-full text-left px-4 py-3 bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-lg font-medium transition-colors border-l-4 border-blue-600 dark:border-blue-500"><i class="fa-solid fa-shield-halved w-5 mr-2"></i> Security</a>
                        </div>
                        <!-- Settings Content -->
                        <div class="md:col-span-9 space-y-6">
                            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 sm:p-8">
                                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6 pb-4 border-b border-gray-100 dark:border-gray-700">Authentication &amp; Protection</h3>
                                <form onsubmit="event.preventDefault(); showToast('Security policies updated.');">
                                    <div class="space-y-4">
                                        <label class="flex items-center justify-between cursor-pointer">
                                            <div><p class="text-sm font-medium text-gray-800 dark:text-gray-200">Enforce Two-Factor Authentication (2FA)</p><p class="text-xs text-gray-500 dark:text-gray-400">Require authenticator OTP for all admin and staff accounts.</p></div>
                                            <div class="relative shrink-0"><input type="checkbox" class="sr-only peer" checked><div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 rounded-full peer peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div></div>
                                        </label>
                                        <label class="flex items-center justify-between cursor-pointer">
                                            <div><p class="text-sm font-medium text-gray-800 dark:text-gray-200">Force HTTPS / SSL Redirect</p><p class="text-xs text-gray-500 dark:text-gray-400">Automatically redirect all HTTP traffic to secure HTTPS.</p></div>
                                            <div class="relative shrink-0"><input type="checkbox" class="sr-only peer" checked><div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 rounded-full peer peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div></div>
                                        </label>
                                        <label class="flex items-center justify-between cursor-pointer">
                                            <div><p class="text-sm font-medium text-gray-800 dark:text-gray-200">Enable reCAPTCHA on Login &amp; Checkout</p><p class="text-xs text-gray-500 dark:text-gray-400">Protect forms from bots and automated brute-force attempts.</p></div>
                                            <div class="relative shrink-0"><input type="checkbox" class="sr-only peer" checked><div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 rounded-full peer peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div></div>
                                        </label>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-5 border-t border-gray-100 dark:border-gray-700">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Session Timeout (minutes)</label>
                                                <input type="number" value="60" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Max Failed Login Attempts</label>
                                                <input type="number" value="5" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none">
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Admin IP Allowlist (one per line)</label>
                                            <textarea rows="3" placeholder="103.112.54.10&#10;192.168.1.0/24" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white font-mono text-xs outline-none"></textarea>
                                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Leave blank to allow logins from any IP address.</p>
                                        </div>
                                    </div>
                                    <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-700 flex justify-end">
                                        <button type="submit" class="px-6 py-2 bg-blue-600 rounded-lg text-white hover:bg-blue-700 text-sm font-medium">Save Security Policy</button>
                                    </div>
                                </form>
                            </div>

                            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Active Admin Sessions</h3>
                                    <button type="button" onclick="showToast('All other sessions signed out.')" class="text-xs text-red-600 dark:text-red-400 hover:underline font-medium">Sign out all others</button>
                                </div>
                                <div class="overflow-x-auto">
                                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                        <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                            <tr><th class="px-5 py-3">Device / Browser</th><th class="px-5 py-3">Location / IP</th><th class="px-5 py-3">Last Active</th><th class="px-5 py-3 text-right">Action</th></tr>
                                        </thead>
                                        <tbody>
                                            <tr class="border-b dark:border-gray-700"><td class="px-5 py-3.5 font-medium text-gray-900 dark:text-white">Chrome on Windows <span class="ml-2 text-xs bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300 px-2 py-0.5 rounded-full">Current</span></td><td class="px-5 py-3.5">Dhaka, BD • 103.112.54.12</td><td class="px-5 py-3.5">Active now</td><td class="px-5 py-3.5 text-right text-xs text-gray-400">—</td></tr>
                                            <tr><td class="px-5 py-3.5 font-medium text-gray-900 dark:text-white">Safari on iPhone 15</td><td class="px-5 py-3.5">Dhaka, BD • 103.112.54.88</td><td class="px-5 py-3.5">3 hours ago</td><td class="px-5 py-3.5 text-right"><button type="button" onclick="showToast('Session revoked.')" class="text-xs font-medium text-red-600 dark:text-red-400 hover:underline">Revoke</button></td></tr>
                                        </tbody>
                                    </table>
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
