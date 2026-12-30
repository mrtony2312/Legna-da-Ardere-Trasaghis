<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MerchantAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_open_the_merchant_audit(): void
    {
        $this->get(route('admin.merchant-audit'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_audit_reports_published_bank_details_without_printing_an_iban(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(route('admin.merchant-audit'))
            ->assertOk()
            ->assertSee('Audit Merchant Center', false)
            ->assertSee('Coordinate bancarie pubblicate: sì', false)
            ->assertSee('Account Merchant Center controllato: no', false)
            ->assertSee('titolare del conto pubblicato non coincide', false)
            ->assertDontSee('IT49M0347501605CC0013411283', false)
            ->assertDontSee('IT60', false)
            ->assertDontSee('EMERGENZA PERSONALE', false);
    }

    public function test_quick_view_hides_the_cart_button_when_the_product_is_unavailable(): void
    {
        $category = Category::factory()->create(['slug' => 'pellet-di-legno']);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'slug' => 'pellet-esaurito',
            'in_stock' => false,
            'stock_quantity' => 0,
        ]);

        $this->get(route('product.quickview', $product->slug))
            ->assertOk()
            ->assertSee('Questo articolo non è attualmente disponibile all’acquisto.', false)
            ->assertDontSee('Aggiungi al carrello', false);
    }

    public function test_merchant_audit_command_reports_bank_details_present(): void
    {
        $this->artisan('merchant:audit')
            ->expectsOutputToContain('Bank details present: yes');
    }
}
