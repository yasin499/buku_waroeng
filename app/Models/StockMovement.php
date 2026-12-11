<?php

namespace App\Models;

use App\Models\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    use BelongsToUser;

    public const TYPES = ['in' => 'Stok masuk', 'out' => 'Stok keluar', 'adjustment' => 'Penyesuaian'];

    protected $fillable = ['user_id', 'product_id', 'sale_id', 'type', 'quantity', 'stock_after', 'note'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }
}
