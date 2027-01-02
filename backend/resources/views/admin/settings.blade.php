@extends('layouts.admin')

@section('title', 'General Settings')
@section('header', 'System Settings')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
    <div class="max-w-6xl mx-auto">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">Settings</h2>
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
            <div class="md:col-span-3 space-y-1">
                <a href="/settings" class="block w-full text-left px-4 py-3 bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-lg font-medium border-l-4 border-blue-600"><i class="fa-solid fa-sliders w-5 mr-2"></i> General</a>
                <a href="/store-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium border-l-4 border-transparent"><i class="fa-solid fa-store w-5 mr-2"></i> Store</a>
                <a href="/currency-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium border-l-4 border-transparent"><i class="fa-solid fa-coins w-5 mr-2"></i> Currency</a>
                <a href="/tax-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium border-l-4 border-transparent"><i class="fa-solid fa-percent w-5 mr-2"></i> Tax</a>
                <a href="/language-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium border-l-4 border-transparent"><i class="fa-solid fa-language w-5 mr-2"></i> Language</a>
                <a href="/email-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium border-l-4 border-transparent"><i class="fa-solid fa-envelope w-5 mr-2"></i> Email</a>
                <a href="/sms-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium border-l-4 border-transparent"><i class="fa-solid fa-comment-sms w-5 mr-2"></i> SMS</a>
                <a href="/api-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium border-l-4 border-transparent"><i class="fa-solid fa-code w-5 mr-2"></i> API</a>
                <a href="/security-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium border-l-4 border-transparent"><i class="fa-solid fa-shield-halved w-5 mr-2"></i> Security</a>
            </div>
            <div class="md:col-span-9">
                <form id="general-settings-form" data-ajax="true" method="POST" action="{{ route('admin.settings.save') }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 sm:p-8 space-y-6">
                    @csrf
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white pb-4 border-b border-gray-100 dark:border-gray-700">General Information</h3>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Store Name</label>
                        <input name="store_name" required value="{{ $settings['store_name'] }}" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Contact Email</label>
                            <input name="contact_email" type="email" value="{{ $settings['contact_email'] }}" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Contact Phone</label>
                            <input name="contact_phone" value="{{ $settings['contact_phone'] }}" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Default Currency</label>
                            <select name="default_currency" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none focus:ring-2 focus:ring-blue-500">
                                @foreach ($currencies as $cur)
                                    <option value="{{ $cur->code }}" {{ $settings['default_currency'] === $cur->code ? 'selected' : '' }}>
                                        {{ $cur->code }} — {{ $cur->name }} ({{ $cur->symbol }})
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Updates prices live across Dashboard, Products, Orders &amp; Invoices. <a href="/currency-settings" class="text-blue-600 dark:text-blue-400 hover:underline">Manage currencies →</a></p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Timezone</label>
                            <select name="timezone" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="Asia/Dhaka" {{ $settings['timezone'] === 'Asia/Dhaka' ? 'selected' : '' }}>Asia/Dhaka (UTC+6)</option>
                                <option value="UTC" {{ $settings['timezone'] === 'UTC' ? 'selected' : '' }}>UTC</option>
                                <option value="America/New_York" {{ $settings['timezone'] === 'America/New_York' ? 'selected' : '' }}>EST</option>
                            </select>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-gray-100 dark:border-gray-700 flex justify-end">
                        <button id="save-settings-btn" type="submit" class="inline-flex items-center justify-center gap-2 min-w-[150px] px-6 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-75 disabled:cursor-not-allowed font-medium transition-colors">
                            <svg id="save-settings-spinner" class="hidden w-4 h-4 animate-spin text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                            </svg>
                            <span id="save-settings-label">Save Settings</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const form = document.getElementById('general-settings-form');
        const btn = document.getElementById('save-settings-btn');
        const spinner = document.getElementById('save-settings-spinner');
        const label = document.getElementById('save-settings-label');
        if (!form || !btn) return;

        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            btn.disabled = true;
            spinner.classList.remove('hidden');
            label.textContent = 'Saving...';

            try {
                const formData = new FormData(form);
                const token = form.querySelector('input[name="_token"]')?.value || '';
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token,
                    },
                    body: formData,
                });

                const data = await res.json();
                if (!res.ok) {
                    if (window.showToast) window.showToast(data?.message || 'Failed to save settings.');
                    return;
                }

                // Update top-right header currency badge live without page reload
                if (data.currency) {
                    const badge = document.getElementById('header-currency-badge');
                    if (badge) {
                        badge.textContent = data.currency.symbol + ' ' + data.currency.code;
                    }
                }

                if (window.showToast) window.showToast(data.message || 'Settings saved successfully.');
            } catch (err) {
                if (window.showToast) window.showToast('Network error while saving settings.');
            } finally {
                btn.disabled = false;
                spinner.classList.add('hidden');
                label.textContent = 'Save Settings';
            }
        });
    })();
</script>
@endpush
