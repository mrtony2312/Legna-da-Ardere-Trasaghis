<?php

namespace Tests\Feature;

use App\Mail\NewOrderAdminNotification;
use App\Mail\OrderConfirmation;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CheckoutOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_place_a_bank_transfer_order(): void
    {
        Mail::fake();

        $product = Product::factory()->create([
            'price' => 80.50,
            'regular_price' => 80.50,
            'in_stock' => true,
        ]);

        $response = $this->withSession(['cart' => [$product->id => 2]])
            ->post(route('checkout.store'), [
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
            ]);

        $order = Order::query()->first();
        $this->assertNotNull($order);
        $this->assertSame(161.0, (float) $order->total);
        $this->assertSame('cliente@example.com', $order->email);
        $this->assertSame('pending', $order->status);
        $this->assertCount(1, $order->items);
        $this->assertSame(2, (int) $order->items->first()->quantity);

        $response->assertRedirect(route('checkout.payment', $order));
        $this->assertEmpty(session('cart', []));
        Mail::assertSent(OrderConfirmation::class, function (OrderConfirmation $mail) use ($order): bool {
            return $mail->order->is($order) && $mail->hasTo('cliente@example.com') && $mail->attachments() === [];
        });
        Mail::assertSent(NewOrderAdminNotification::class, function (NewOrderAdminNotification $mail) use ($order): bool {
            return $mail->order->is($order);
        });

        $this->get(route('checkout.success', $order))
            ->assertRedirect(route('checkout.payment', $order));

        $this->get(route('checkout.payment', $order))
            ->assertOk()
            ->assertSee('Pagamento', false)
            ->assertSee('Importa la ricevuta', false)
            ->assertSee('dopo la conferma del pagamento', false)
            ->assertSee('Invia la ricevuta', false)
            ->assertSee('Bonifico anticipato', false)
            ->assertSee('bonifico anticipato (fattura)', false)
            ->assertSee('numero d’ordine', false)
            ->assertSee('CLAUDIA RONCHETTA', false)
            ->assertSee('IT49M0347501605CC0013411283', false)
            ->assertSee('INGBITD1XXX', false)
            ->assertSee('Ordine '.$order->reference, false)
            ->assertDontSee('EMERGENZA PERSONALE', false)
            ->assertSee('Istantaneo', false)
            ->assertDontSee('Ordine convalidato con successo.', false)
            ->assertDontSee('Licari Alessia', false)
            ->assertDontSee('IT09Q3608105138217896017932', false)
            ->assertDontSee('PPAYITR1XXX', false);
    }

    public function test_guest_uploads_payment_proof_then_order_mails_are_sent(): void
    {
        Mail::fake();
        Storage::fake('local');

        $product = Product::factory()->create([
            'price' => 80.50,
            'regular_price' => 80.50,
            'in_stock' => true,
        ]);

        $this->withSession(['cart' => [$product->id => 1]])
            ->post(route('checkout.store'), [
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
            ])
            ->assertRedirect();

        $order = Order::query()->first();
        $this->assertNotNull($order);

        $proof = UploadedFile::fake()->create('ricevuta-bonifico.pdf', 80, 'application/pdf');

        $this->post(route('checkout.proof', $order), [
            'payment_proof' => $proof,
        ])->assertRedirect(route('checkout.success', $order));

        $order->refresh();
        $this->assertTrue($order->hasPaymentProof());
        $this->assertSame('processing', $order->status);
        $this->assertSame('ricevuta-bonifico.pdf', $order->payment_proof_original_name);
        Storage::disk('local')->assertExists($order->payment_proof_path);

        Mail::assertSent(OrderConfirmation::class, 2);
        Mail::assertSent(NewOrderAdminNotification::class, 2);
        Mail::assertSent(OrderConfirmation::class, function (OrderConfirmation $mail) use ($order): bool {
            return $mail->order->is($order)
                && $mail->hasTo('cliente@example.com')
                && $mail->attachments() !== [];
        });

        $this->get(route('checkout.payment', $order))
            ->assertRedirect(route('checkout.success', $order));

        $this->get(route('checkout.success', $order))
            ->assertOk()
            ->assertSee('Ordine convalidato con successo.', false)
            ->assertSee('dopo la conferma del pagamento', false)
            ->assertSee('Nuovo ordine', false)
            ->assertSee('Esci dal sito', false)
            ->assertSee(route('shop'), false)
            ->assertSee(route('home'), false)
            ->assertSee('ricevuta-bonifico.pdf', false)
            ->assertSee(route('checkout.proof.show', $order), false)
            ->assertSee('<iframe', false)
            ->assertDontSee('Importa la ricevuta', false);

        $this->get(route('checkout.proof.show', $order))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_guest_sees_uploaded_payment_photo_on_confirmation(): void
    {
        Storage::fake('local');

        $product = Product::factory()->create([
            'price' => 80.50,
            'regular_price' => 80.50,
            'in_stock' => true,
        ]);

        $this->withSession(['cart' => [$product->id => 1]])
            ->post(route('checkout.store'), [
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
            ]);

        $order = Order::query()->first();
        $this->assertNotNull($order);

        $proof = UploadedFile::fake()->image('scontrino.jpg', 640, 480);

        $this->post(route('checkout.proof', $order), [
            'payment_proof' => $proof,
        ])->assertRedirect(route('checkout.success', $order));

        $this->get(route('checkout.success', $order))
            ->assertOk()
            ->assertSee('Ordine convalidato con successo.', false)
            ->assertSee('scontrino.jpg', false)
            ->assertSee('<img', false)
            ->assertSee(route('checkout.proof.show', $order), false);

        $this->get(route('checkout.proof.show', $order))
            ->assertOk()
            ->assertHeader('content-type', 'image/jpeg');
    }

    public function test_stranger_cannot_upload_payment_proof_for_another_order(): void
    {
        Storage::fake('local');

        $order = Order::factory()->create();
        $proof = UploadedFile::fake()->image('bonifico.jpg');

        $this->post(route('checkout.proof', $order), [
            'payment_proof' => $proof,
        ])->assertForbidden();

        $this->assertFalse($order->fresh()->hasPaymentProof());
    }

    public function test_stranger_cannot_view_payment_proof(): void
    {
        Storage::fake('local');

        $order = Order::factory()->create([
            'payment_proof_path' => 'payment-proofs/1/ricevuta.pdf',
            'payment_proof_original_name' => 'ricevuta.pdf',
        ]);
        Storage::disk('local')->put($order->payment_proof_path, 'fake-pdf');

        $this->get(route('checkout.proof.show', $order))->assertForbidden();
    }

    public function test_checkout_page_is_compact_on_mobile_markup(): void
    {
        $product = Product::factory()->create([
            'price' => 50,
            'regular_price' => 50,
            'in_stock' => true,
        ]);

        $this->withSession(['cart' => [$product->id => 1]])
            ->get(route('checkout'))
            ->assertOk()
            ->assertSee('ph-checkout__mobile-bar', false)
            ->assertSee('data-checkout-submit', false)
            ->assertSee('checkout.css', false);
    }

    public function test_validation_errors_are_shown_when_required_fields_are_missing(): void
    {
        $product = Product::factory()->create(['in_stock' => true]);

        $this->withSession(['cart' => [$product->id => 1]])
            ->from(route('checkout'))
            ->post(route('checkout.store'), [
                'payment_method' => 'bonifico',
                'country' => 'IT',
            ])
            ->assertRedirect(route('checkout'))
            ->assertSessionHasErrors(['email', 'first_name', 'last_name', 'address', 'postal_code', 'city']);
    }
}
