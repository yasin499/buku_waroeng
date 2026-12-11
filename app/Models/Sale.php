<?php

namespace App\Models;

use App\Models\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    use BelongsToUser;

    protected $fillable = ['user_id', 'sold_on', 'total', 'note'];

    protected $casts = ['sold_on' => 'date'];

    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }
}
