@extends('layouts.admin')

@section('title', 'Revenue Reports')
@section('header', 'Revenue Reports')

@section('content')
<div class="flex-1 overflow-y-auto p-6">
    <!-- Page Header + Filter + Export -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Revenue Overview</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Detailed breakdown of your store's live revenue streams ({{ $range['label'] }}).</p>
        </div>
        <div class="flex items-center gap-3">
            <form method="GET" action="{{ route('admin.revenue') }}" class="inline">
                <select name="range" onchange="this.form.submit()" class="px-4 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 outline-none">
                    <option value="7d" {{ $range['key'] === '7d' ? 'selected' : '' }}>Last 7 Days</option>
                    <option value="30d" {{ $range['key'] === '30d' ? 'selected' : '' }}>Last 30 Days</option>
                    <option value="month" {{ $range['key'] === 'month' ? 'selected' : '' }}>This Month</option>
                    <option value="year" {{ $range['key'] === 'year' ? 'selected' : '' }}>Last 12 Months</option>
                    <option value="all" {{ $range['key'] === 'all' ? 'selected' : '' }}>All Time</option>
                </select>
            </form>
            <a href="{{ route('admin.revenue.export', ['range' => $range['key']]) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium transition-colors shadow-sm whitespace-nowrap">
                <i class="fa-solid fa-download"></i>
                <span>Export Report</span>
            </a>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="flex items-center justify-between gap-3">
                <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Revenue</h3>
                <span class="w-9 h-9 rounded-lg bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-wallet text-sm"></i>
                </span>
            </div>
            <p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">{{ $formatMoney($totalRevenue) }}</p>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1.5">{{ $ordersCount }} valid orders</p>
        </div>

        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="flex items-center justify-between gap-3">
                <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Average Order Value</h3>
                <span class="w-9 h-9 rounded-lg bg-green-100 dark:bg-green-900/40 text-green-600 dark:text-green-400 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-receipt text-sm"></i>
                </span>
            </div>
            <p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">{{ $formatMoney($aov) }}</p>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1.5">Per completed/active order</p>
        </div>

        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="flex items-center justify-between gap-3">
                <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Avg Revenue / Customer</h3>
                <span class="w-9 h-9 rounded-lg bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-users text-sm"></i>
                </span>
            </div>
            <p class="text-2xl font-bold text-gray-800 dark:text-white mt-3">{{ $formatMoney($arpu) }}</p>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1.5">Active paying buyers</p>
        </div>

        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="flex items-center justify-between gap-3">
                <h3 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Revenue Growth</h3>
                <span class="w-9 h-9 rounded-lg bg-amber-100 dark:bg-amber-900/40 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-chart-line text-sm"></i>
                </span>
            </div>
            <p class="text-2xl font-bold mt-3 {{ ($growthPercent ?? 0) >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-500 dark:text-red-400' }}">
                @if ($growthPercent === null)
                    —
                @else
                    {{ $growthPercent >= 0 ? '+' : '' }}{{ $growthPercent }}%
                @endif
            </p>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1.5">
                @if ($growthPercent === null)
                    All-time cumulative total
                @else
                    vs previous period
                @endif
            </p>
        </div>
    </div>

    <!-- Interactive Chart.js Revenue Over Time -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-gray-800 dark:text-white">Revenue Over Time</h3>
            <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300">{{ $range['label'] }}</span>
        </div>
        @if (count($chartLabels) > 0)
            <div class="relative h-72 w-full">
                <canvas id="revenueChart"></canvas>
            </div>
        @else
            <div class="h-56 flex items-center justify-center text-sm text-gray-500 dark:text-gray-400">
                No revenue records found for this date range.
            </div>
        @endif
    </div>

    <!-- Breakdown Table -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-gray-800 dark:text-white">{{ $range['groupBy'] === 'month' ? 'Monthly Revenue Breakdown' : 'Daily Revenue Breakdown' }}</h3>
            <a href="{{ url('/profit-loss') }}" class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline">View Full Report</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                    <tr>
                        <th class="px-6 py-3">{{ $range['groupBy'] === 'month' ? 'Month' : 'Date' }}</th>
                        <th class="px-6 py-3">Gross Revenue</th>
                        <th class="px-6 py-3">Net Revenue (est.)</th>
                        <th class="px-6 py-3">Orders</th>
                        <th class="px-6 py-3">Avg Order</th>
                        <th class="px-6 py-3">Growth (%)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($breakdown as $row)
                        <tr class="border-b dark:border-gray-700 last:border-b-0 hover:bg-gray-50 dark:hover:bg-gray-700/30">
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">{{ $row['period'] }}</td>
                            <td class="px-6 py-4 font-semibold text-gray-800 dark:text-gray-200">{{ $formatMoney($row['gross']) }}</td>
                            <td class="px-6 py-4">{{ $formatMoney($row['net']) }}</td>
                            <td class="px-6 py-4">{{ $row['orders'] }}</td>
                            <td class="px-6 py-4">{{ $formatMoney($row['avg_order']) }}</td>
                            <td class="px-6 py-4">
                                @if ($row['growth'] === null)
                                    <span class="text-gray-400">—</span>
                                @elseif ($row['growth'] >= 0)
                                    <span class="text-green-600 dark:text-green-400 font-medium">+{{ $row['growth'] }}%</span>
                                @else
                                    <span class="text-red-500 dark:text-red-400 font-medium">{{ $row['growth'] }}%</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">No orders recorded in this range.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    (function () {
        const canvas = document.getElementById('revenueChart');
        if (!canvas || typeof Chart === 'undefined') return;

        const labels = @json($chartLabels);
        const rawValues = @json($chartValues);
        const rate = {{ (float) ($storeCurrency['exchange_rate'] ?? 1) }};
        const symbol = @json($storeCurrency['symbol'] ?? '$');
        const values = rawValues.map(v => Number((v * rate).toFixed(2)));
        const isDark = document.documentElement.classList.contains('dark');
        const gridColor = isDark ? 'rgba(148, 163, 184, 0.14)' : 'rgba(148, 163, 184, 0.25)';
        const textColor = isDark ? '#9ca3af' : '#4b5563';

        new Chart(canvas, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Gross Revenue',
                    data: values,
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.15)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: '#3b82f6',
                    pointRadius: 4,
                    pointHoverRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: ctx => symbol + Number(ctx.parsed.y).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })
                        }
                    }
                },
                scales: {
                    x: { ticks: { color: textColor }, grid: { display: false } },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: textColor,
                            callback: v => symbol + Number(v).toLocaleString()
                        },
                        grid: { color: gridColor }
                    }
                }
            }
        });
    })();
</script>
@endpush
