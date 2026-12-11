<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

/**
 * Satu-satunya pintu perubahan stok. Setiap perubahan:
 * (1) berjalan dalam transaksi database dengan baris produk terkunci,
 * (2) selalu menulis riwayat pergerakan stok.
 */
class StockService
{
    public const IN = 'in';
    public const OUT = 'out';
    public const ADJUSTMENT = 'adjustment';

    /**
     * @param  int  $quantity  masuk/keluar: jumlah barang; penyesuaian: stok sebenarnya hasil hitung.
     */
    public function move(int $productId, string $type, int $quantity, ?string $note = null, ?int $saleId = null): StockMovement
    {
        return DB::transaction(function () use ($productId, $type, $quantity, $note, $saleId) {
            $product = Product::query()->lockForUpdate()->findOrFail($productId);

            $delta = match ($type) {
                self::IN => $quantity,
                self::OUT => -$quantity,
                self::ADJUSTMENT => $quantity - $product->stock,
                default => throw new InvalidArgumentException('Jenis pergerakan stok tidak dikenal.'),
            };

            $after = $product->stock + $delta;

            if ($after < 0) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok {$product->name} tidak cukup. Tersisa {$product->stock} {$product->unit}.",
                ]);
            }

            $product->update(['stock' => $after]);

            return StockMovement::create([
                'user_id' => $product->user_id,
                'product_id' => $product->id,
                'sale_id' => $saleId,
                'type' => $type,
                'quantity' => $delta,
                'stock_after' => $after,
                'note' => $note,
            ]);
        });
    }
}
