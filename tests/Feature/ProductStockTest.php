<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use Database\Seeders\ProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ProductStockTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_source_keeps_every_product_in_stock(): void
    {
        $products = json_decode((string) file_get_contents(database_path('data/products.json')), true);

        $this->assertIsArray($products);
        $this->assertCount(49, $products);

        foreach ($products as $product) {
            $this->assertTrue($product['in_stock']);
        }
    }

    public function test_in_stock_products_have_unlimited_quantity(): void
    {
        $product = new Product(['in_stock' => true, 'stock_quantity' => 1]);

        $this->assertTrue($product->hasUnlimitedStock());
        $this->assertTrue($product->isAvailable());
        $this->assertNull($product->quantityCap());
        $this->assertSame('Disponibile', $product->stockLabel());
        $this->assertTrue($product->reserveStock(500));
        $this->assertSame(1, $product->stock_quantity);
    }

    public function test_seeded_catalog_has_every_product_available_to_buy(): void
    {
        $this->seed(ProductSeeder::class);

        $this->assertSame(49, Product::query()->count());
        Product::query()->each(function (Product $product): void {
            $this->assertTrue($product->isAvailable(), $product->slug);
            $this->assertTrue($product->hasUnlimitedStock(), $product->slug);
        });

        $this->get(route('shop'))
            ->assertOk()
            ->assertDontSee('Esaurito', false)
            ->assertSee('Aggiungi al carrello', false);
    }

    public function test_product_page_shows_unlimited_availability(): void
    {
        $product = Product::factory()->create([
            'slug' => 'pellet-stock-illimitato',
            'price' => 100,
            'regular_price' => 100,
            'in_stock' => true,
            'stock_quantity' => 1,
        ]);

        $this->get(route('product', $product->slug))
            ->assertOk()
            ->assertSee('>Disponibile<', false)
            ->assertDontSee('Disponibile:', false)
            ->assertDontSee('"inventoryLevel"', false);
    }

    public function test_cart_accepts_any_quantity_when_stock_is_unlimited(): void
    {
        $product = Product::factory()->create([
            'in_stock' => true,
            'stock_quantity' => 1,
        ]);

        $this->post(route('cart.add', $product), ['quantity' => 41])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame(41, session('cart')[$product->id]);
    }

    public function test_checkout_does_not_reduce_catalog_stock(): void
    {
        Mail::fake();

        $product = Product::factory()->create([
            'price' => 50,
            'regular_price' => 50,
            'in_stock' => true,
            'stock_quantity' => 40,
        ]);

        $this->withSession(['cart' => [$product->id => 2]])
            ->post(route('checkout.store'), $this->checkoutPayload())
            ->assertRedirect();

        $product->refresh();
        $this->assertSame(40, $product->stock_quantity);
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
