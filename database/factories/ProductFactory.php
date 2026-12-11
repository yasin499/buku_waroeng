<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->unique()->words(2, true),
            'unit' => 'pcs',
            'buy_price' => 1000,
            'sell_price' => 1500,
            'stock' => 10,
            'min_stock' => 2,
        ];
    }
}
