<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ProductStockTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_source_sets_forty_units_on_every_product(): void
    {
        $products = json_decode((string) file_get_contents(database_path('data/products.json')), true);

        $this->assertIsArray($products);
        $this->assertCount(49, $products);

        foreach ($products as $product) {
            $this->assertSame(40, $product['stock_quantity']);
            $this->assertTrue($product['in_stock']);
        }
    }

    public function test_null_stock_quantity_is_treated_as_forty_units_when_in_stock(): void
    {
        $product = new Product(['in_stock' => true]);

        $this->assertSame(40, $product->availableQuantity());
        $this->assertTrue($product->isAvailable());
    }

    public function test_product_page_shows_forty_available_units(): void
    {
        $product = Product::factory()->create([
            'slug' => 'pellet-stock-quaranta',
            'price' => 100,
            'regular_price' => 100,
            'in_stock' => true,
            'stock_quantity' => 40,
        ]);

        $this->get(route('product', $product->slug))
            ->assertOk()
            ->assertSee('Disponibile: 40 unità', false)
            ->assertSee('max="40"', false)
            ->assertSee('"inventoryLevel"', false)
            ->assertSee('"value":40', false);
    }

    public function test_cart_rejects_a_quantity_above_available_stock(): void
    {
        $product = Product::factory()->create([
            'in_stock' => true,
            'stock_quantity' => 40,
        ]);

        $this->post(route('cart.add', $product), ['quantity' => 41])
            ->assertRedirect()
            ->assertSessionHas('error', 'Sono disponibili solo 40 unità di questo articolo.');

        $this->assertEmpty(session('cart', []));

        $this->post(route('cart.add', $product), ['quantity' => 40])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame(40, session('cart')[$product->id]);
    }

    public function test_checkout_decrements_stock_and_blocks_a_larger_quantity(): void
    {
        Mail::fake();

        $product = Product::factory()->create([
            'price' => 50,
            'regular_price' => 50,
            'in_stock' => true,
            'stock_quantity' => 40,
        ]);

        $this->withSession(['cart' => [$product->id => 41]])
            ->from(route('checkout'))
            ->post(route('checkout.store'), $this->checkoutPayload())
            ->assertRedirect(route('checkout'))
            ->assertSessionHas('error');

        $this->assertSame(40, $product->fresh()->stock_quantity);
        $this->assertSame(0, Order::query()->count());

        $this->withSession(['cart' => [$product->id => 2]])
            ->post(route('checkout.store'), $this->checkoutPayload())
            ->assertRedirect();

        $product->refresh();
        $this->assertSame(38, $product->stock_quantity);
        $this->assertTrue($product->in_stock);
        $this->assertSame(1, Order::query()->count());
    }

    /**
     * @return array<string, string>
     */
    private function checkoutPayload(): array
    {
        return [
            'email' => 'cliente@example.com',
            'first_name' => 'Mario',
            'last_name' => 'Rossi',
            'country' => 'IT',
            'address' => 'Via Roma 1',
            'postal_code' => '10121',
            'city' => 'Torino',
            'state' => 'TO',
            'phone' => '+393331112233',
            'payment_method' => 'bonifico',
        ];
    }
}
