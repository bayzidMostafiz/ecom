<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RevenueController extends Controller
{
    private function resolveRange(string $range): array
    {
        $now = Carbon::now();

        return match ($range) {
            '7d' => [
                'key' => '7d',
                'label' => 'Last 7 Days',
                'start' => $now->copy()->subDays(6)->startOfDay(),
                'end' => $now->copy()->endOfDay(),
                'prevStart' => $now->copy()->subDays(13)->startOfDay(),
                'prevEnd' => $now->copy()->subDays(7)->endOfDay(),
                'groupBy' => 'day',
            ],
            'month' => [
                'key' => 'month',
                'label' => 'This Month',
                'start' => $now->copy()->startOfMonth(),
                'end' => $now->copy()->endOfDay(),
                'prevStart' => $now->copy()->subMonth()->startOfMonth(),
                'prevEnd' => $now->copy()->subMonth()->endOfMonth(),
                'groupBy' => 'day',
            ],
            'year' => [
                'key' => 'year',
                'label' => 'Last 12 Months',
                'start' => $now->copy()->subMonths(11)->startOfMonth(),
                'end' => $now->copy()->endOfDay(),
                'prevStart' => $now->copy()->subMonths(23)->startOfMonth(),
                'prevEnd' => $now->copy()->subMonths(12)->endOfMonth(),
                'groupBy' => 'month',
            ],
            'all' => [
                'key' => 'all',
                'label' => 'All Time',
                'start' => null,
                'end' => null,
                'prevStart' => null,
                'prevEnd' => null,
                'groupBy' => 'month',
            ],
            default => [
                'key' => '30d',
                'label' => 'Last 30 Days',
                'start' => $now->copy()->subDays(29)->startOfDay(),
                'end' => $now->copy()->endOfDay(),
                'prevStart' => $now->copy()->subDays(59)->startOfDay(),
                'prevEnd' => $now->copy()->subDays(30)->endOfDay(),
                'groupBy' => 'day',
            ],
        };
    }

    private function buildData(string $rangeKey): array
    {
        $range = $this->resolveRange($rangeKey);

        $baseQuery = Order::query()
            ->whereNotIn('status', ['cancelled', 'returned']);

        if ($range['start'] && $range['end']) {
            $baseQuery->whereBetween('placed_at', [$range['start'], $range['end']]);
        }

        $orders = (clone $baseQuery)->orderBy('placed_at')->get();

        $totalRevenue = (float) $orders->sum('grand_total');
        $ordersCount = $orders->count();
        $payingCustomers = $orders->pluck('user_id')->filter()->unique()->count();
        $aov = $ordersCount > 0 ? $totalRevenue / $ordersCount : 0.0;
        $arpu = $payingCustomers > 0 ? $totalRevenue / $payingCustomers : 0.0;

        // Refunds inside same range
        $refundQuery = DB::table('refunds')->whereIn('status', ['approved', 'refunded']);
        if ($range['start'] && $range['end']) {
            $refundQuery->whereBetween('created_at', [$range['start'], $range['end']]);
        }
        $totalRefunds = (float) $refundQuery->sum('amount');
        $netRevenue = max(0, $totalRevenue - $totalRefunds);

        // Previous period comparison for growth %
        $growthPercent = null;
        if ($range['prevStart'] && $range['prevEnd']) {
            $prevRevenue = (float) Order::query()
                ->whereNotIn('status', ['cancelled', 'returned'])
                ->whereBetween('placed_at', [$range['prevStart'], $range['prevEnd']])
                ->sum('grand_total');

            if ($prevRevenue > 0) {
                $growthPercent = round((($totalRevenue - $prevRevenue) / $prevRevenue) * 100, 1);
            } elseif ($totalRevenue > 0) {
                $growthPercent = 100.0;
            } else {
                $growthPercent = 0.0;
            }
        }

        // Build grouped chart & breakdown rows
        $grouped = [];
        foreach ($orders as $order) {
            $dt = $order->placed_at ? Carbon::parse($order->placed_at) : Carbon::parse($order->created_at);
            if ($range['groupBy'] === 'month') {
                $sortKey = $dt->format('Y-m');
                $label = $dt->format('F Y');
            } else {
                $sortKey = $dt->format('Y-m-d');
                $label = $dt->format('M d, Y');
            }

            if (! isset($grouped[$sortKey])) {
                $grouped[$sortKey] = [
                    'period' => $label,
                    'gross' => 0.0,
                    'orders' => 0,
                ];
            }
            $grouped[$sortKey]['gross'] += (float) $order->grand_total;
            $grouped[$sortKey]['orders']++;
        }

        ksort($grouped);

        $chartLabels = [];
        $chartValues = [];
        $breakdown = [];
        $prevRowGross = null;

        foreach ($grouped as $row) {
            $rowNet = round($row['gross'] * 0.92, 2); // net after ~8% platform/refund allowance
            $rowGrowth = null;
            if ($prevRowGross !== null && $prevRowGross > 0) {
                $rowGrowth = round((($row['gross'] - $prevRowGross) / $prevRowGross) * 100, 1);
            }
            $chartLabels[] = $row['period'];
            $chartValues[] = round($row['gross'], 2);
            $breakdown[] = [
                'period' => $row['period'],
                'gross' => $row['gross'],
                'net' => $rowNet,
                'orders' => $row['orders'],
                'avg_order' => $row['orders'] > 0 ? $row['gross'] / $row['orders'] : 0,
                'growth' => $rowGrowth,
            ];
            $prevRowGross = $row['gross'];
        }

        // Show newest period first in breakdown table
        $breakdown = array_reverse($breakdown);

        return compact(
            'range',
            'totalRevenue',
            'netRevenue',
            'totalRefunds',
            'ordersCount',
            'aov',
            'arpu',
            'growthPercent',
            'chartLabels',
            'chartValues',
            'breakdown'
        );
    }

    public function index(Request $request): View
    {
        $rangeKey = $request->string('range', '30d')->value();
        $data = $this->buildData($rangeKey);
        $data['currentSlug'] = 'revenue';

        return view('admin.revenue', $data);
    }

    public function export(Request $request): StreamedResponse
    {
        $rangeKey = $request->string('range', '30d')->value();
        $data = $this->buildData($rangeKey);

        $defaultCode = Setting::getValue('general', 'default_currency', 'USD');
        $cur = DB::table('currencies')->where('code', $defaultCode)->first();
        $rate = (float) ($cur->exchange_rate ?? 1.0);
        $code = $cur->code ?? 'USD';

        $filename = "ebazaar-revenue-{$data['range']['key']}.csv";

        return response()->streamDownload(function () use ($data, $rate, $code) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Period', "Gross Revenue ({$code})", "Net Revenue ({$code})", 'Orders', "Avg Order ({$code})", 'Growth (%)']);
            foreach ($data['breakdown'] as $row) {
                fputcsv($out, [
                    $row['period'],
                    number_format($row['gross'] * $rate, 2, '.', ''),
                    number_format($row['net'] * $rate, 2, '.', ''),
                    $row['orders'],
                    number_format($row['avg_order'] * $rate, 2, '.', ''),
                    $row['growth'] !== null ? $row['growth'] . '%' : '—',
                ]);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
