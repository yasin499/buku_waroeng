<?php

namespace App\Models;

use App\Models\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use BelongsToUser;

    public const CATEGORIES = [
        'Belanja barang', 'Listrik, air, gas', 'Gaji', 'Sewa tempat', 'Transport', 'Lain-lain',
    ];

    protected $fillable = ['user_id', 'spent_on', 'category', 'description', 'amount'];

    protected $casts = ['spent_on' => 'date'];
}
