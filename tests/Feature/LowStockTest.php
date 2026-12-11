<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LowStockTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_is_low_when_stock_is_at_or_below_minimum(): void
    {
        $this->assertTrue(Product::factory()->make(['stock' => 4, 'min_stock' => 5])->isLowStock());
        $this->assertTrue(Product::factory()->make(['stock' => 5, 'min_stock' => 5])->isLowStock());
        $this->assertFalse(Product::factory()->make(['stock' => 6, 'min_stock' => 5])->isLowStock());
    }

    public function test_low_stock_scope_and_dashboard_only_show_own_low_products(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        Product::factory()->create(['user_id' => $user->id, 'name' => 'Gula Menipis', 'stock' => 2, 'min_stock' => 5]);
        Product::factory()->create(['user_id' => $user->id, 'name' => 'Beras Aman', 'stock' => 50, 'min_stock' => 5]);
        Product::factory()->create(['user_id' => $other->id, 'name' => 'Milik Orang Lain', 'stock' => 0, 'min_stock' => 5]);

        $this->actingAs($user);
        $this->assertSame(['Gula Menipis'], Product::lowStock()->pluck('name')->all());

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Gula Menipis')
            ->assertDontSee('Beras Aman')
            ->assertDontSee('Milik Orang Lain');
    }

    public function test_low_stock_filter_on_product_list(): void
    {
        $user = User::factory()->create();
        Product::factory()->create(['user_id' => $user->id, 'name' => 'Gula Menipis', 'stock' => 1, 'min_stock' => 5]);
        Product::factory()->create(['user_id' => $user->id, 'name' => 'Beras Aman', 'stock' => 50, 'min_stock' => 5]);

        $this->actingAs($user)->get(route('products.index', ['filter' => 'low']))
            ->assertOk()->assertSee('Gula Menipis')->assertDontSee('Beras Aman');
    }
}
