<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaleStockTest extends TestCase
{
    use RefreshDatabase;

    private function sale(User $user, Product $product, int $qty)
    {
        return $this->actingAs($user)->post(route('sales.store'), [
            'sold_on' => today()->toDateString(),
            'items' => [['product_id' => $product->id, 'quantity' => $qty]],
        ]);
    }

    public function test_sale_reduces_stock_records_movement_and_income(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['user_id' => $user->id, 'stock' => 10, 'sell_price' => 5000]);

        $this->sale($user, $product, 3)->assertRedirect();

        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 7]);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id, 'type' => 'out', 'quantity' => -3, 'stock_after' => 7,
        ]);
        $this->assertDatabaseHas('sales', ['user_id' => $user->id, 'total' => 15000]);
        $this->assertDatabaseHas('sale_items', ['product_id' => $product->id, 'quantity' => 3, 'subtotal' => 15000]);
    }

    public function test_sale_is_rejected_and_nothing_changes_when_stock_is_insufficient(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['user_id' => $user->id, 'stock' => 2]);

        $this->sale($user, $product, 5)->assertSessionHasErrors('items');

        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 2]);
        $this->assertSame(0, Sale::withoutGlobalScopes()->count());
        $this->assertDatabaseCount('stock_movements', 0);
    }

    public function test_stock_adjustment_is_recorded_with_signed_difference(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['user_id' => $user->id, 'stock' => 10]);

        $this->actingAs($user)->post(route('stock.store'), [
            'product_id' => $product->id, 'type' => 'adjustment', 'quantity' => 4,
        ])->assertRedirect(route('stock.index'));

        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 4]);
        $this->assertDatabaseHas('stock_movements', ['product_id' => $product->id, 'type' => 'adjustment', 'quantity' => -6]);
    }

    public function test_user_cannot_see_or_sell_another_users_product(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $product = Product::factory()->create(['user_id' => $owner->id, 'stock' => 10]);

        $this->actingAs($other)->get(route('products.show', $product))->assertNotFound();
        $this->sale($other, $product, 1)->assertSessionHasErrors('items.0.product_id');
        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 10]);
    }
}
