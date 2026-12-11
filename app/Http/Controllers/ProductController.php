<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->orderBy('name');

        if ($request->filled('q')) {
            $query->where('name', 'like', '%'.$request->query('q').'%');
        }
        if ($request->query('filter') === 'low') {
            $query->lowStock();
        }

        return view('products.index', [
            'products' => $query->paginate(15)->withQueryString(),
            'lowCount' => Product::lowStock()->count(),
            'filter' => $request->query('filter'),
            'q' => $request->query('q'),
        ]);
    }

    public function create()
    {
        return view('products.create', ['product' => new Product(['unit' => 'pcs', 'stock' => 0, 'min_stock' => 5]), 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(ProductRequest $request, StockService $stock)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $stock) {
            $existing = Product::where('name', $data['name'])->first();

            if ($existing) {
                $existing->update(Arr::except($data, ['stock']));
                if ($data['stock'] > 0) {
                    $stock->move($existing->id, StockService::IN, (int) $data['stock'], 'Tambah stok');
                }
                return;
            }

            $product = Product::create(Arr::except($data, ['stock']) + ['stock' => 0]);
            if ($data['stock'] > 0) {
                $stock->move($product->id, StockService::IN, (int) $data['stock'], 'Stok awal');
            }
        });

        return redirect()->route('products.index')->with('status', 'Produk ditambahkan.');
    }

    public function show(Product $product)
    {
        return view('products.show', [
            'product' => $product->load('category'),
            'movements' => $product->movements()->latest('id')->limit(30)->get(),
        ]);
    }

    public function edit(Product $product)
    {
        return view('products.edit', ['product' => $product, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(ProductRequest $request, Product $product)
    {
        $product->update(Arr::except($request->validated(), ['stock']));

        return redirect()->route('products.show', $product)->with('status', 'Produk diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')->with('status', 'Produk dihapus.');
    }
}
