<?php

namespace App\Http\Controllers;

use App\Http\Requests\StockMovementRequest;
use App\Models\Product;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $query = StockMovement::with('product')->latest('id');

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->query('product_id'));
        }
        if (in_array($request->query('type'), ['in', 'out', 'adjustment'], true)) {
            $query->where('type', $request->query('type'));
        }

        return view('stock.index', [
            'movements' => $query->paginate(20)->withQueryString(),
            'products' => Product::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function create(Request $request)
    {
        return view('stock.create', [
            'products' => Product::orderBy('name')->get(),
            'selected' => $request->query('product_id'),
            'type' => in_array($request->query('type'), ['in', 'out', 'adjustment'], true) ? $request->query('type') : 'in',
        ]);
    }

    public function store(StockMovementRequest $request, StockService $stock)
    {
        $data = $request->validated();
        $stock->move((int) $data['product_id'], $data['type'], (int) $data['quantity'], $data['note'] ?? null);

        return redirect()->route('stock.index')->with('status', 'Perubahan stok tercatat.');
    }
}
