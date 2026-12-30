<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCatalogSyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_restock_the_catalog(): void
    {
        $this->post(route('admin.catalog.sync'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_restore_default_stock_on_every_product(): void
    {
        $product = Product::factory()->create([
            'in_stock' => false,
            'stock_quantity' => 0,
        ]);

        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->post(route('admin.catalog.sync'))
            ->assertRedirect(route('admin.edit'))
            ->assertSessionHas('success');

        $product->refresh();
        $this->assertTrue($product->in_stock);
        $this->assertSame(Product::DEFAULT_STOCK_QUANTITY, $product->stock_quantity);
        $this->assertNull($product->availability_override);
    }
}
