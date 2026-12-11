<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function sales(Request $request, ReportService $reports)
    {
        [$from, $to] = $this->range($request);
        $sales = Sale::withCount('items')->whereBetween('sold_on', [$from->toDateString(), $to->toDateString()])
            ->orderBy('sold_on')->orderBy('id')->get();

        if ($request->query('export') === 'csv') {
            return $this->csv($sales, $from, $to);
        }

        return view('reports.sales', [
            'from' => $from, 'to' => $to, 'sales' => $sales,
            'topProducts' => $reports->topProducts($from, $to, 10),
        ]);
    }

    public function stock(Request $request)
    {
        [$from, $to] = $this->range($request);

        $flows = StockMovement::query()->toBase()
            ->whereBetween('created_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->selectRaw('product_id, SUM(CASE WHEN quantity > 0 THEN quantity ELSE 0 END) as masuk, SUM(CASE WHEN quantity < 0 THEN -quantity ELSE 0 END) as keluar')
            ->groupBy('product_id')->get()->keyBy('product_id');

        $products = Product::with('category')->orderBy('name')->get();

        return view('reports.stock', [
            'from' => $from, 'to' => $to, 'products' => $products, 'flows' => $flows,
            'stockValue' => $products->sum(fn ($p) => $p->stock * $p->buy_price),
        ]);
    }

    public function finance(Request $request, ReportService $reports)
    {
        [$from, $to] = $this->range($request);

        return view('reports.finance', [
            'from' => $from, 'to' => $to,
            'totals' => $reports->totals($from, $to),
            'series' => $reports->dailySeries($from, $to),
            'byCategory' => $reports->expensesByCategory($from, $to),
        ]);
    }

    /** @return array{0: Carbon, 1: Carbon} */
    private function range(Request $request): array
    {
        $request->validate(['from' => ['nullable', 'date'], 'to' => ['nullable', 'date']]);

        $from = $request->filled('from') ? Carbon::parse($request->query('from')) : today()->startOfMonth();
        $to = $request->filled('to') ? Carbon::parse($request->query('to')) : today();

        if ($from->gt($to)) {
            [$from, $to] = [$to, $from];
        }
        // Batasi 366 hari agar grafik tetap ringan.
        if ($from->diffInDays($to) > 366) {
            $from = $to->copy()->subDays(366);
        }

        return [$from->startOfDay(), $to->startOfDay()];
    }

    private function csv($sales, Carbon $from, Carbon $to): StreamedResponse
    {
        $name = 'penjualan-'.$from->toDateString().'-sd-'.$to->toDateString().'.csv';

        return response()->streamDownload(function () use ($sales) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Tanggal', 'No. transaksi', 'Jumlah jenis barang', 'Total (Rp)', 'Catatan']);
            foreach ($sales as $s) {
                fputcsv($out, [$s->sold_on->toDateString(), $s->id, $s->items_count, $s->total, $s->note]);
            }
            fclose($out);
        }, $name, ['Content-Type' => 'text/csv']);
    }
}
