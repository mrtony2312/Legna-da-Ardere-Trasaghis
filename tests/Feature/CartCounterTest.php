<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartCounterTest extends TestCase
{
    use RefreshDatabase;

    public function test_shop_bottom_cart_shows_the_live_item_count(): void
    {
        $product = Product::factory()->create(['in_stock' => true, 'stock_quantity' => 40]);

        $this->get(route('shop'))
            ->assertOk()
            ->assertSee('id="motta-mobile-navigation-bar"', false)
            ->assertSee('data-cart-counter', false)
            ->assertSee('data-cart-flash', false);

        $this->withSession(['cart' => [$product->id => 2]])
            ->get(route('shop'))
            ->assertOk()
            ->assertSee('data-cart-counter>2</span>', false);
    }

    public function test_home_bottom_cart_shows_the_live_item_count(): void
    {
        $product = Product::factory()->create(['in_stock' => true, 'stock_quantity' => 40]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('tf-toolbar-bottom', false)
            ->assertSee('data-cart-counter', false);

        $this->withSession(['cart' => [$product->id => 3]])
            ->get(route('home'))
            ->assertOk()
            ->assertSee('data-cart-counter>3</span>', false);
    }

    public function test_ajax_add_to_cart_returns_the_updated_count(): void
    {
        $product = Product::factory()->create(['in_stock' => true, 'stock_quantity' => 40]);

        $this->postJson(route('cart.add', $product), ['quantity' => 1])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'count' => 1,
            ]);
    }
}
