<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Services\ReportService;

class DashboardController extends Controller
{
    public function __invoke(ReportService $reports)
    {
        $today = today();
        $monthStart = today()->startOfMonth();

        return view('dashboard', [
            'todayTotals' => $reports->totals($today, $today),
            'weekTotals' => $reports->totals(today()->startOfWeek(), $today),
            'monthTotals' => $reports->totals($monthStart, $today),
            'yearTotals' => $reports->totals(today()->startOfYear(), $today),
            'series' => $reports->dailySeries(today()->subDays(13), $today),
            'topProducts' => $reports->topProducts($monthStart, $today, 5),
            'lowStock' => Product::lowStock()->orderByRaw('CAST(stock AS SIGNED) - CAST(min_stock AS SIGNED)')->limit(8)->get(),
            'lowStockCount' => Product::lowStock()->count(),
            'recentSales' => Sale::withCount('items')->latest('id')->limit(6)->get(),
        ]);
    }
}
