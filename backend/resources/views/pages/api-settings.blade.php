@extends('layouts.admin')

@section('title', 'API Settings')
@section('header', 'API Settings')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="max-w-6xl mx-auto">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">API Settings</h2>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage REST API keys, access scopes, rate limits, and outbound webhooks.</p>
                        </div>
                        <button type="button" onclick="showToast('New API key generated.')" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium self-start sm:self-auto"><i class="fa-solid fa-key mr-2"></i> Generate Key</button>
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
                            <a href="/api-settings" class="block w-full text-left px-4 py-3 bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-lg font-medium transition-colors border-l-4 border-blue-600 dark:border-blue-500"><i class="fa-solid fa-code w-5 mr-2"></i> API</a>
                            <a href="/security-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-shield-halved w-5 mr-2"></i> Security</a>
                        </div>
                        <!-- Settings Content -->
                        <div class="md:col-span-9 space-y-6">
                            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 sm:p-8">
                                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6 pb-4 border-b border-gray-100 dark:border-gray-700">API Access &amp; Limits</h3>
                                <form onsubmit="event.preventDefault(); showToast('API settings updated.');">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">REST API Base URL</label>
                                            <div class="flex gap-2">
                                                <input type="text" readonly value="https://api.ebazaar.com/v2" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-700/60 text-gray-700 dark:text-gray-300 font-mono text-xs outline-none">
                                                <button type="button" onclick="copyText('https://api.ebazaar.com/v2', 'Base URL')" class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-300"><i class="fa-regular fa-copy"></i></button>
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Rate Limit (req / min)</label>
                                            <input type="number" value="120" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none">
                                        </div>
                                    </div>
                                    <div class="mt-6 pt-5 border-t border-gray-100 dark:border-gray-700 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                        <label class="flex items-center gap-3 cursor-pointer">
                                            <div class="relative shrink-0"><input type="checkbox" class="sr-only peer" checked><div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 rounded-full peer peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div></div>
                                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Enable Public REST API</span>
                                        </label>
                                        <button type="submit" class="px-6 py-2 bg-blue-600 rounded-lg text-white hover:bg-blue-700 text-sm font-medium">Save API Config</button>
                                    </div>
                                </form>
                            </div>

                            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">API Keys</h3>
                                <div class="overflow-x-auto">
                                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                        <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                            <tr><th class="px-5 py-3">Name</th><th class="px-5 py-3">Key</th><th class="px-5 py-3">Scope</th><th class="px-5 py-3">Last Used</th><th class="px-5 py-3 text-right">Action</th></tr>
                                        </thead>
                                        <tbody>
                                            <tr class="border-b dark:border-gray-700"><td class="px-5 py-3.5 font-medium text-gray-900 dark:text-white">Mobile App (Live)</td><td class="px-5 py-3.5 font-mono text-xs">ebz_live_••••9a4c</td><td class="px-5 py-3.5">Read/Write</td><td class="px-5 py-3.5">2 mins ago</td><td class="px-5 py-3.5 text-right space-x-2"><button type="button" onclick="copyText('ebz_live_prod_9a4c', 'API Key')" class="text-blue-500 hover:text-blue-700"><i class="fa-regular fa-copy"></i></button><button type="button" onclick="showToast('Key revoked.')" class="text-red-500 hover:text-red-700"><i class="fa-solid fa-trash-can"></i></button></td></tr>
                                            <tr><td class="px-5 py-3.5 font-medium text-gray-900 dark:text-white">Courier Sync</td><td class="px-5 py-3.5 font-mono text-xs">ebz_live_••••3f18</td><td class="px-5 py-3.5">Orders Read</td><td class="px-5 py-3.5">14 mins ago</td><td class="px-5 py-3.5 text-right space-x-2"><button type="button" onclick="copyText('ebz_live_courier_3f18', 'API Key')" class="text-blue-500 hover:text-blue-700"><i class="fa-regular fa-copy"></i></button><button type="button" onclick="showToast('Key revoked.')" class="text-red-500 hover:text-red-700"><i class="fa-solid fa-trash-can"></i></button></td></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Webhooks</h3>
                                <div class="space-y-3">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 p-4 rounded-lg border border-gray-200 dark:border-gray-700">
                                        <div><p class="font-mono text-xs text-gray-900 dark:text-white">https://erp.ebazaar.com/hooks/orders</p><p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Events: order.created, order.paid, order.refunded</p></div>
                                        <span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full self-start sm:self-auto">Healthy</span>
                                    </div>
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 p-4 rounded-lg border border-gray-200 dark:border-gray-700">
                                        <div><p class="font-mono text-xs text-gray-900 dark:text-white">https://courier.example.com/webhook/dispatch</p><p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Events: shipment.dispatched</p></div>
                                        <span class="bg-amber-100 dark:bg-amber-900 text-amber-800 dark:text-amber-300 text-xs font-medium px-2.5 py-0.5 rounded-full self-start sm:self-auto">Retrying</span>
                                    </div>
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
