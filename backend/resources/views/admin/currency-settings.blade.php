@extends('layouts.admin')

@section('title', 'Currency Settings')
@section('header', 'Currency Settings')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
    <div class="max-w-6xl mx-auto">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Currency Settings</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Active default currency: <strong>{{ $defaultCode }}</strong> — switching immediately converts prices across the dashboard.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
            <div class="md:col-span-3 space-y-1">
                <a href="/settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium border-l-4 border-transparent"><i class="fa-solid fa-sliders w-5 mr-2"></i> General</a>
                <a href="/store-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium border-l-4 border-transparent"><i class="fa-solid fa-store w-5 mr-2"></i> Store</a>
                <a href="/currency-settings" class="block w-full text-left px-4 py-3 bg-blue-50 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-lg font-medium border-l-4 border-blue-600"><i class="fa-solid fa-coins w-5 mr-2"></i> Currency</a>
                <a href="/tax-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium border-l-4 border-transparent"><i class="fa-solid fa-percent w-5 mr-2"></i> Tax</a>
                <a href="/language-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium border-l-4 border-transparent"><i class="fa-solid fa-language w-5 mr-2"></i> Language</a>
                <a href="/email-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium border-l-4 border-transparent"><i class="fa-solid fa-envelope w-5 mr-2"></i> Email</a>
                <a href="/sms-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium border-l-4 border-transparent"><i class="fa-solid fa-comment-sms w-5 mr-2"></i> SMS</a>
                <a href="/api-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium border-l-4 border-transparent"><i class="fa-solid fa-code w-5 mr-2"></i> API</a>
                <a href="/security-settings" class="block w-full text-left px-4 py-3 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg font-medium border-l-4 border-transparent"><i class="fa-solid fa-shield-halved w-5 mr-2"></i> Security</a>
            </div>
            <div class="md:col-span-9 space-y-6">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Quick Switch Store Currency (Live MySQL)</h3>
                    <form id="quick-currency-form" data-ajax="true" method="POST" action="{{ route('admin.currency.default') }}" class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-end">
                        @csrf
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Active Currency</label>
                            <select name="code" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white outline-none">
                                @foreach ($currencies as $cur)
                                    <option value="{{ $cur->code }}" {{ $cur->code === $defaultCode ? 'selected' : '' }}>
                                        {{ $cur->code }} — {{ $cur->name }} ({{ $cur->symbol }}) • Rate: {{ $cur->exchange_rate }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button id="quick-currency-btn" type="submit" class="inline-flex items-center justify-center gap-2 min-w-[130px] px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-75 font-medium text-sm">
                            <svg id="quick-currency-spinner" class="hidden w-4 h-4 animate-spin text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                            </svg>
                            <span id="quick-currency-label">Set Default</span>
                        </button>
                    </form>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">All Currencies ({{ $currencies->count() }})</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                <tr><th class="px-4 py-3">Currency</th><th class="px-4 py-3">Code</th><th class="px-4 py-3">Symbol</th><th class="px-4 py-3">Rate (vs USD)</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Action</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($currencies as $cur)
                                    <tr class="border-b dark:border-gray-700 last:border-b-0">
                                        <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">
                                            {{ $cur->name }}
                                            @if ($cur->code === $defaultCode)
                                                <span class="ml-2 text-xs bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300 px-2 py-0.5 rounded-full">Default</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 font-mono text-xs">{{ $cur->code }}</td>
                                        <td class="px-4 py-3">{{ $cur->symbol }}</td>
                                        <td class="px-4 py-3">{{ $cur->exchange_rate }}</td>
                                        <td class="px-4 py-3">
                                            <span class="text-xs font-medium px-2.5 py-0.5 rounded-full {{ $cur->is_active ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-300' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300' }}">{{ $cur->is_active ? 'Active' : 'Disabled' }}</span>
                                        </td>
                                        <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                            @if ($cur->code !== $defaultCode)
                                                <form method="POST" action="{{ route('admin.currency.default') }}" class="inline">@csrf<input type="hidden" name="code" value="{{ $cur->code }}"><button type="submit" class="text-xs text-blue-600 dark:text-blue-400 hover:underline font-medium">Make Default</button></form>
                                                <form method="POST" action="{{ route('admin.currency.toggle', $cur->id) }}" class="inline">@csrf @method('PATCH')<button type="submit" class="text-xs text-gray-600 dark:text-gray-400 hover:underline">{{ $cur->is_active ? 'Disable' : 'Enable' }}</button></form>
                                            @else
                                                <span class="text-xs text-gray-400">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const form = document.getElementById('quick-currency-form');
        const btn = document.getElementById('quick-currency-btn');
        const spinner = document.getElementById('quick-currency-spinner');
        const label = document.getElementById('quick-currency-label');
        if (!form || !btn) return;

        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            btn.disabled = true;
            spinner.classList.remove('hidden');
            label.textContent = 'Saving...';
            try {
                const token = form.querySelector('input[name="_token"]')?.value || '';
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token,
                    },
                    body: new FormData(form),
                });
                const data = await res.json();
                if (res.ok && data.currency) {
                    const badge = document.getElementById('header-currency-badge');
                    if (badge) badge.textContent = data.currency.symbol + ' ' + data.currency.code;
                    if (window.showToast) window.showToast(data.message);
                } else {
                    if (window.showToast) window.showToast(data?.message || 'Failed to update currency.');
                }
            } catch (err) {
                if (window.showToast) window.showToast('Network error.');
            } finally {
                btn.disabled = false;
                spinner.classList.add('hidden');
                label.textContent = 'Set Default';
            }
        });
    })();
</script>
@endpush
