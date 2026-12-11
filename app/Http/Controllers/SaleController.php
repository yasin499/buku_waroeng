<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaleRequest;
use App\Models\Product;
use App\Models\Sale;
use App\Services\SaleService;

class SaleController extends Controller
{
    public function index()
    {
        return view('sales.index', ['sales' => Sale::withCount('items')->latest('sold_on')->latest('id')->paginate(15)]);
    }

    public function create()
    {
        $products = Product::orderBy('name')->get()->map(fn ($p) => [
            'id' => $p->id, 'name' => $p->name, 'price' => (int) $p->sell_price, 'stock' => $p->stock, 'unit' => $p->unit,
        ])->values();

        return view('sales.create', compact('products'));
    }

    public function store(SaleRequest $request, SaleService $sales)
    {
        $data = $request->validated();
        $sale = $sales->create($data['items'], $data['sold_on'], $data['note'] ?? null);

        return redirect()->route('sales.show', $sale)->with('status', 'Penjualan dicatat dan stok dikurangi.');
    }

    public function show(Sale $sale)
    {
        return view('sales.show', ['sale' => $sale->load('items')]);
    }

    public function receipt(Sale $sale)
    {
        return view('sales.receipt', ['sale' => $sale->load('items')]);
    }
}
