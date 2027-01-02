@extends('layouts.admin')

@section('title', 'Currency Settings')
@section('header', 'Currency Settings')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="max-w-6xl mx-auto">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Currency Settings</h2>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage default currency, symbol placement, decimal format, and exchange rates.</p>
                        </div>
                        <button type="button" onclick="showToast('Add currency form opened.')" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium self-start sm:self-auto"><i class="fa-solid fa-plus mr-2"></i> Add Currency</button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                        <!-- Settings Sidebar (Internal) -->
                        <div class="md:col-span-3 space-y-1">
                            <a href="/settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-sliders w-5 mr-2"></i> General</a>
                            <a href="/store-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-store w-5 mr-2"></i> Store</a>
                            <a href="/currency-settings" class="block w-full text-left px-4 py-3 bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-lg font-medium transition-colors border-l-4 border-blue-600 dark:border-blue-500"><i class="fa-solid fa-coins w-5 mr-2"></i> Currency</a>
                            <a href="/tax-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-percent w-5 mr-2"></i> Tax</a>
                            <a href="/language-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-language w-5 mr-2"></i> Language</a>
                            <a href="/email-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-envelope w-5 mr-2"></i> Email</a>
                            <a href="/sms-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-comment-sms w-5 mr-2"></i> SMS</a>
                            <a href="/api-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-code w-5 mr-2"></i> API</a>
                            <a href="/security-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-shield-halved w-5 mr-2"></i> Security</a>
                        </div>
                        <!-- Settings Content -->
                        <div class="md:col-span-9 space-y-6">
                            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 sm:p-8">
                                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6 pb-4 border-b border-gray-100 dark:border-gray-700">Currency Formatting</h3>
                                <form onsubmit="event.preventDefault(); showToast('Currency format saved.');">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Primary Currency</label>
                                            <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none">
                                                <option>BDT — Bangladeshi Taka (৳)</option>
                                                <option selected>USD — US Dollar ($)</option>
                                                <option>EUR — Euro (€)</option>
                                                <option>GBP — British Pound (£)</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Symbol Position</label>
                                            <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none">
                                                <option selected>Left ($1,250.00)</option>
                                                <option>Left with space ($ 1,250.00)</option>
                                                <option>Right (1,250.00$)</option>
                                                <option>Right with space (1,250.00 USD)</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Thousand Separator</label>
                                            <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none">
                                                <option selected>Comma (,)</option>
                                                <option>Dot (.)</option>
                                                <option>Space ( )</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Decimal Places</label>
                                            <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none">
                                                <option>0 ($1,250)</option>
                                                <option selected>2 ($1,250.00)</option>
                                                <option>3 ($1,250.000)</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mt-6 pt-5 border-t border-gray-100 dark:border-gray-700 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                        <label class="flex items-center gap-3 cursor-pointer">
                                            <div class="relative shrink-0"><input type="checkbox" class="sr-only peer" checked><div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 rounded-full peer peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div></div>
                                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Auto-sync exchange rates daily</span>
                                        </label>
                                        <button type="submit" class="px-6 py-2 bg-blue-600 rounded-lg text-white hover:bg-blue-700 text-sm font-medium">Save Format</button>
                                    </div>
                                </form>
                            </div>

                            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Supported Currencies</h3>
                                    <button type="button" onclick="showToast('Exchange rates refreshed just now.')" class="text-sm text-blue-600 dark:text-blue-400 hover:underline font-medium"><i class="fa-solid fa-rotate mr-1"></i> Sync Rates</button>
                                </div>
                                <div class="overflow-x-auto">
                                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                        <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                            <tr><th class="px-5 py-3">Currency</th><th class="px-5 py-3">Code</th><th class="px-5 py-3">Symbol</th><th class="px-5 py-3">Rate (vs USD)</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Action</th></tr>
                                        </thead>
                                        <tbody>
                                            <tr class="border-b dark:border-gray-700"><td class="px-5 py-3.5 font-medium text-gray-900 dark:text-white">US Dollar <span class="ml-2 text-xs bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300 px-2 py-0.5 rounded-full">Default</span></td><td class="px-5 py-3.5">USD</td><td class="px-5 py-3.5">$</td><td class="px-5 py-3.5">1.0000</td><td class="px-5 py-3.5"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span></td><td class="px-5 py-3.5 text-right"><button type="button" onclick="showToast('Editing BDT format.')" class="text-blue-500 hover:text-blue-700"><i class="fa-regular fa-pen-to-square"></i></button></td></tr>
                                            <tr class="border-b dark:border-gray-700"><td class="px-5 py-3.5 font-medium text-gray-900 dark:text-white">Bangladeshi Taka</td><td class="px-5 py-3.5">BDT</td><td class="px-5 py-3.5">৳</td><td class="px-5 py-3.5">119.5000</td><td class="px-5 py-3.5"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span></td><td class="px-5 py-3.5 text-right"><button type="button" onclick="showToast('Editing USD rate.')" class="text-blue-500 hover:text-blue-700"><i class="fa-regular fa-pen-to-square"></i></button></td></tr>
                                            <tr class="border-b dark:border-gray-700"><td class="px-5 py-3.5 font-medium text-gray-900 dark:text-white">Euro</td><td class="px-5 py-3.5">EUR</td><td class="px-5 py-3.5">€</td><td class="px-5 py-3.5">0.9200</td><td class="px-5 py-3.5"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span></td><td class="px-5 py-3.5 text-right"><button type="button" onclick="showToast('Editing EUR rate.')" class="text-blue-500 hover:text-blue-700"><i class="fa-regular fa-pen-to-square"></i></button></td></tr>
                                            <tr><td class="px-5 py-3.5 font-medium text-gray-900 dark:text-white">British Pound</td><td class="px-5 py-3.5">GBP</td><td class="px-5 py-3.5">£</td><td class="px-5 py-3.5">0.7900</td><td class="px-5 py-3.5"><span class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Disabled</span></td><td class="px-5 py-3.5 text-right"><button type="button" onclick="showToast('Editing GBP rate.')" class="text-blue-500 hover:text-blue-700"><i class="fa-regular fa-pen-to-square"></i></button></td></tr>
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
