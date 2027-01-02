<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TopProductsController extends Controller
{
    private function resolveStart(string $range): ?Carbon
    {
        $now = Carbon::now();

        return match ($range) {
            '7d' => $now->copy()->subDays(6)->startOfDay(),
            '30d' => $now->copy()->subDays(29)->startOfDay(),
            'quarter' => $now->copy()->subDays(89)->startOfDay(),
            'year' => $now->copy()->subMonths(11)->startOfMonth(),
            default => null,
        };
    }

    private function buildData(Request $request): array
    {
        $range = $request->string('range', 'all')->value();
        $search = $request->string('search')->trim()->value();
        $start = $this->resolveStart($range);

        $joinOrderConstraint = function ($join) use ($start) {
            $join->on('products.id', '=', 'order_items.product_id');
            if ($start) {
                $join->where('order_items.created_at', '>=', $start);
            }
        };

        $query = Product::query()
            ->leftJoin('order_items', $joinOrderConstraint)
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->select(
                'products.id',
                'products.name',
                'products.sku',
                'products.price',
                'products.stock_qty',
                'products.low_stock_threshold',
                'categories.name as category_name',
                DB::raw('COALESCE(SUM(order_items.qty), 0) as units_sold'),
                DB::raw('COALESCE(SUM(order_items.line_total), 0) as revenue')
            )
            ->whereNull('products.deleted_at')
            ->groupBy(
                'products.id',
                'products.name',
                'products.sku',
                'products.price',
                'products.stock_qty',
                'products.low_stock_threshold',
                'categories.name'
            )
            ->orderByDesc('units_sold')
            ->orderByDesc('revenue')
            ->orderBy('products.id');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('products.name', 'like', "%{$search}%")
                    ->orWhere('products.sku', 'like', "%{$search}%")
                    ->orWhere('categories.name', 'like', "%{$search}%");
            });
        }

        $products = $query->get();

        $totalUnitsSold = (int) $products->sum('units_sold');
        $totalRevenue = (float) $products->sum('revenue');
        $avgUnitRevenue = $totalUnitsSold > 0 ? $totalRevenue / $totalUnitsSold : 0.0;
        $lowStockWinners = $products->filter(fn ($p) => (int) $p->stock_qty <= max(15, (int) $p->low_stock_threshold))->count();

        // Top 4 categories by revenue
        $catMap = [];
        foreach ($products as $p) {
            $cat = $p->category_name ?: 'Uncategorized';
            if (! isset($catMap[$cat])) {
                $catMap[$cat] = ['name' => $cat, 'revenue' => 0.0, 'units' => 0];
            }
            $catMap[$cat]['revenue'] += (float) $p->revenue;
            $catMap[$cat]['units'] += (int) $p->units_sold;
        }
        usort($catMap, fn ($a, $b) => $b['revenue'] <=> $a['revenue']);
        $topCategories = array_slice($catMap, 0, 4);
        $maxCatRev = max(1, (float) ($topCategories[0]['revenue'] ?? 1));
        $barColors = ['bg-blue-500', 'bg-purple-500', 'bg-green-500', 'bg-orange-500'];
        foreach ($topCategories as $idx => &$catRow) {
            $catRow['pct'] = $catRow['revenue'] > 0 ? max(6, (int) round(($catRow['revenue'] / $maxCatRev) * 100)) : 0;
            $catRow['color'] = $barColors[$idx % 4];
        }
        unset($catRow);

        $snapshot = $products->take(3);

        $rangeLabels = [
            '7d' => 'Last 7 Days',
            '30d' => 'Last 30 Days',
            'quarter' => 'This Quarter',
            'year' => 'This Year',
            'all' => 'All Time',
        ];

        return [
            'currentSlug' => 'top-products',
            'range' => $range,
            'rangeLabel' => $rangeLabels[$range] ?? 'All Time',
            'search' => $search,
            'products' => $products,
            'topCategories' => $topCategories,
            'snapshot' => $snapshot,
            'stats' => [
                'units_sold' => $totalUnitsSold,
                'revenue' => $totalRevenue,
                'avg_unit_revenue' => $avgUnitRevenue,
                'low_stock_winners' => $lowStockWinners,
                'active_count' => $products->where('units_sold', '>', 0)->count(),
            ],
        ];
    }

    public function index(Request $request): View
    {
        return view('admin.top-products', $this->buildData($request));
    }

    public function export(Request $request): StreamedResponse
    {
        $data = $this->buildData($request);
        $defaultCode = Setting::getValue('general', 'default_currency', 'USD');
        $cur = DB::table('currencies')->where('code', $defaultCode)->first();
        $rate = (float) ($cur->exchange_rate ?? 1.0);
        $code = $cur->code ?? 'USD';

        return response()->streamDownload(function () use ($data, $rate, $code) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Rank', 'Product', 'SKU', 'Category', 'Units Sold', "Revenue ({$code})", 'Stock Left']);
            foreach ($data['products'] as $i => $p) {
                fputcsv($out, [
                    '#' . ($i + 1),
                    $p->name,
                    $p->sku,
                    $p->category_name ?: 'Uncategorized',
                    (int) $p->units_sold,
                    number_format((float) $p->revenue * $rate, 2, '.', ''),
                    (int) $p->stock_qty,
                ]);
            }
            fclose($out);
        }, "ebazaar-top-products-{$data['range']}.csv", [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
