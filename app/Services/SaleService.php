<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleService
{
    public function __construct(private StockService $stock)
    {
    }

    /**
     * Mencatat penjualan, mengurangi stok, dan menulis riwayat stok
     * dalam satu transaksi. Gagal sebagian = batal seluruhnya.
     *
     * @param  array<int, array{product_id: int|string, quantity: int|string}>  $items
     */
    public function create(array $items, string $soldOn, ?string $note = null): Sale
    {
        // Gabungkan baris yang memilih produk sama.
        $lines = collect($items)
            ->groupBy('product_id')
            ->map(fn ($rows) => (int) $rows->sum('quantity'));

        return DB::transaction(function () use ($lines, $soldOn, $note) {
            $sale = Sale::create(['sold_on' => $soldOn, 'note' => $note, 'total' => 0]);
            $total = 0;

            foreach ($lines as $productId => $qty) {
                $product = Product::query()->lockForUpdate()->findOrFail($productId);

                if ($product->stock < $qty) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->name} tidak cukup. Tersisa {$product->stock} {$product->unit}, diminta {$qty}.",
                    ]);
                }

                $subtotal = $product->sell_price * $qty;

                $sale->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $qty,
                    'unit_price' => $product->sell_price,
                    'buy_price' => $product->buy_price,
                    'subtotal' => $subtotal,
                ]);

                $this->stock->move($product->id, StockService::OUT, $qty, "Penjualan #{$sale->id}", $sale->id);
                $total += $subtotal;
            }

            $sale->update(['total' => $total]);

            return $sale;
        });
    }
}
