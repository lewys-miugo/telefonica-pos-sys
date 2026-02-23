<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function dailySales(Carbon $date): array
    {
        $sales = Sale::with('items')->whereDate('created_at', $date)->completed()->get();
        return [
            'date'         => $date->toDateString(),
            'total_sales'  => $sales->count(),
            'total_revenue'=> $sales->sum('total'),
            'total_profit' => $sales->sum('total_profit'),
            'by_method'    => $sales->groupBy('payment_method')->map(fn($g) => [
                'count' => $g->count(), 'total' => $g->sum('total'),
            ]),
            'sales'        => $sales,
        ];
    }

    public function productPerformance(Carbon $from, Carbon $to): \Illuminate\Support\Collection
    {
        return SaleItem::with('product')
            ->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])
            ->select('product_id', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(total) as total_revenue'),
                     DB::raw('SUM((unit_price - cost_price) * quantity) as total_profit'))
            ->groupBy('product_id')
            ->orderByDesc('total_revenue')
            ->get();
    }

    public function stockValuation(): array
    {
        $products = Product::where('type', 'physical')->get();
        return [
            'total_cost_value'   => $products->sum(fn($p) => $p->cost_price * $p->quantity),
            'total_retail_value' => $products->sum(fn($p) => $p->selling_price * $p->quantity),
            'products'           => $products->map(fn($p) => [
                'id'           => $p->id,
                'name'         => $p->name,
                'quantity'     => $p->quantity,
                'cost_value'   => $p->cost_price * $p->quantity,
                'retail_value' => $p->selling_price * $p->quantity,
            ]),
        ];
    }

    public function airtimeCommissions(Carbon $from, Carbon $to): array
    {
        $items = SaleItem::with('product.category')
            ->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])
            ->whereHas('product', fn($q) => $q->where('type', 'digital'))
            ->get();

        return [
            'total_sold'       => $items->sum('total'),
            'total_qty'        => $items->sum('quantity'),
            'estimated_comm'   => $items->sum(fn($i) => ($i->unit_price - $i->cost_price) * $i->quantity),
            'items'            => $items,
        ];
    }

    public function profitMargins(Carbon $from, Carbon $to): array
    {
        $sales = Sale::with('items')
            ->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])
            ->completed()
            ->get();

        $revenue = $sales->sum('total');
        $profit  = $sales->sum('total_profit');

        return [
            'revenue'        => $revenue,
            'profit'         => $profit,
            'margin_percent' => $revenue > 0 ? round(($profit / $revenue) * 100, 2) : 0,
            'sales_count'    => $sales->count(),
        ];
    }
}

