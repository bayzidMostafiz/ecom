@extends('layouts.admin')

@section('title', 'Language Settings')
@section('header', 'Language Settings')

@section('content')
<!-- Page Content -->
            <div class="flex-1 overflow-y-auto p-6">
                <div class="max-w-6xl mx-auto">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Language Settings</h2>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage storefront languages, translation progress, RTL layout, and date formats.</p>
                        </div>
                        <button type="button" onclick="showToast('Language pack selector opened.')" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium self-start sm:self-auto"><i class="fa-solid fa-plus mr-2"></i> Add Language</button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                        <!-- Settings Sidebar (Internal) -->
                        <div class="md:col-span-3 space-y-1">
                            <a href="/settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-sliders w-5 mr-2"></i> General</a>
                            <a href="/store-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-store w-5 mr-2"></i> Store</a>
                            <a href="/currency-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-coins w-5 mr-2"></i> Currency</a>
                            <a href="/tax-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-percent w-5 mr-2"></i> Tax</a>
                            <a href="/language-settings" class="block w-full text-left px-4 py-3 bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-lg font-medium transition-colors border-l-4 border-blue-600 dark:border-blue-500"><i class="fa-solid fa-language w-5 mr-2"></i> Language</a>
                            <a href="/email-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-envelope w-5 mr-2"></i> Email</a>
                            <a href="/sms-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-comment-sms w-5 mr-2"></i> SMS</a>
                            <a href="/api-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-code w-5 mr-2"></i> API</a>
                            <a href="/security-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium transition-colors border-l-4 border-transparent"><i class="fa-solid fa-shield-halved w-5 mr-2"></i> Security</a>
                        </div>
                        <!-- Settings Content -->
                        <div class="md:col-span-9 space-y-6">
                            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 sm:p-8">
                                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6 pb-4 border-b border-gray-100 dark:border-gray-700">Localization Preferences</h3>
                                <form onsubmit="event.preventDefault(); showToast('Language preferences saved.');">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Default Store Language</label>
                                            <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none">
                                                <option selected>English (US)</option>
                                                <option>Bengali (বাংলা)</option>
                                                <option>Arabic (العربية)</option>
                                                <option>Hindi (हिन्दी)</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Date Format</label>
                                            <select class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none">
                                                <option selected>Jan 02, 2027</option>
                                                <option>02/01/2027 (DD/MM/YYYY)</option>
                                                <option>2027-01-02 (ISO)</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mt-6 pt-5 border-t border-gray-100 dark:border-gray-700 space-y-3">
                                        <label class="flex items-center justify-between cursor-pointer">
                                            <div><p class="text-sm font-medium text-gray-800 dark:text-gray-200">Auto-detect Visitor Language</p><p class="text-xs text-gray-500 dark:text-gray-400">Switch storefront language based on browser headers.</p></div>
                                            <div class="relative shrink-0"><input type="checkbox" class="sr-only peer" checked><div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 rounded-full peer peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div></div>
                                        </label>
                                        <label class="flex items-center justify-between cursor-pointer">
                                            <div><p class="text-sm font-medium text-gray-800 dark:text-gray-200">Enable RTL Support</p><p class="text-xs text-gray-500 dark:text-gray-400">Mirror layout automatically for right-to-left scripts like Arabic.</p></div>
                                            <div class="relative shrink-0"><input type="checkbox" class="sr-only peer"><div class="w-11 h-6 bg-gray-200 dark:bg-gray-700 rounded-full peer peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div></div>
                                        </label>
                                    </div>
                                    <div class="mt-6 flex justify-end"><button type="submit" class="px-6 py-2 bg-blue-600 rounded-lg text-white hover:bg-blue-700 text-sm font-medium">Save Preferences</button></div>
                                </form>
                            </div>

                            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Installed Languages</h3>
                                <div class="overflow-x-auto">
                                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                                        <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                            <tr><th class="px-5 py-3">Language</th><th class="px-5 py-3">Code</th><th class="px-5 py-3">Translation Progress</th><th class="px-5 py-3">Direction</th><th class="px-5 py-3">Status</th></tr>
                                        </thead>
                                        <tbody>
                                            <tr class="border-b dark:border-gray-700"><td class="px-5 py-3.5 font-medium text-gray-900 dark:text-white">English <span class="ml-2 text-xs bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300 px-2 py-0.5 rounded-full">Default</span></td><td class="px-5 py-3.5">en</td><td class="px-5 py-3.5 w-48"><div class="flex items-center gap-2"><div class="w-full bg-gray-200 dark:bg-gray-700 h-2 rounded-full"><div class="bg-green-500 h-2 rounded-full" style="width:100%"></div></div><span class="text-xs">100%</span></div></td><td class="px-5 py-3.5">LTR</td><td class="px-5 py-3.5"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span></td></tr>
                                            <tr class="border-b dark:border-gray-700"><td class="px-5 py-3.5 font-medium text-gray-900 dark:text-white">Bengali (বাংলা)</td><td class="px-5 py-3.5">bn</td><td class="px-5 py-3.5"><div class="flex items-center gap-2"><div class="w-full bg-gray-200 dark:bg-gray-700 h-2 rounded-full"><div class="bg-blue-500 h-2 rounded-full" style="width:92%"></div></div><span class="text-xs">92%</span></div></td><td class="px-5 py-3.5">LTR</td><td class="px-5 py-3.5"><span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Active</span></td></tr>
                                            <tr><td class="px-5 py-3.5 font-medium text-gray-900 dark:text-white">Arabic (العربية)</td><td class="px-5 py-3.5">ar</td><td class="px-5 py-3.5"><div class="flex items-center gap-2"><div class="w-full bg-gray-200 dark:bg-gray-700 h-2 rounded-full"><div class="bg-amber-500 h-2 rounded-full" style="width:45%"></div></div><span class="text-xs">45%</span></div></td><td class="px-5 py-3.5">RTL</td><td class="px-5 py-3.5"><span class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-medium px-2.5 py-0.5 rounded-full">Draft</span></td></tr>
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
