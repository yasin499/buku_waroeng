<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReportService
{
    /** @return array{sales:int, expenses:int, profit:int} */
    public function totals(Carbon $from, Carbon $to): array
    {
        $range = [$from->toDateString(), $to->toDateString()];
        $sales = (int) Sale::whereBetween('sold_on', $range)->sum('total');
        $expenses = (int) Expense::whereBetween('spent_on', $range)->sum('amount');

        return ['sales' => $sales, 'expenses' => $expenses, 'profit' => $sales - $expenses];
    }

    /** @return array{labels:string[], sales:int[], expenses:int[]} */
    public function dailySeries(Carbon $from, Carbon $to): array
    {
        $range = [$from->toDateString(), $to->toDateString()];

        $sales = Sale::query()->toBase()->whereBetween('sold_on', $range)
            ->selectRaw('sold_on as d, SUM(total) as t')->groupBy('sold_on')->pluck('t', 'd');
        $expenses = Expense::query()->toBase()->whereBetween('spent_on', $range)
            ->selectRaw('spent_on as d, SUM(amount) as t')->groupBy('spent_on')->pluck('t', 'd');

        $out = ['labels' => [], 'sales' => [], 'expenses' => []];
        for ($day = $from->copy(); $day->lte($to); $day->addDay()) {
            $key = $day->toDateString();
            $out['labels'][] = $day->translatedFormat('d M');
            $out['sales'][] = (int) ($sales[$key] ?? 0);
            $out['expenses'][] = (int) ($expenses[$key] ?? 0);
        }

        return $out;
    }

    public function topProducts(Carbon $from, Carbon $to, int $limit = 5): Collection
    {
        return SaleItem::query()
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->where('sales.user_id', Auth::id())
            ->whereBetween('sales.sold_on', [$from->toDateString(), $to->toDateString()])
            ->groupBy('sale_items.product_name')
            ->select('sale_items.product_name', DB::raw('SUM(sale_items.quantity) as qty'), DB::raw('SUM(sale_items.subtotal) as revenue'))
            ->orderByDesc('qty')
            ->limit($limit)
            ->get();
    }

    public function expensesByCategory(Carbon $from, Carbon $to): Collection
    {
        return Expense::query()->toBase()
            ->whereBetween('spent_on', [$from->toDateString(), $to->toDateString()])
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')->orderByDesc('total')->get();
    }
}
