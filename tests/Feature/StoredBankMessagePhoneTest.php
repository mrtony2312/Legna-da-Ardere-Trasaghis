<?php

namespace Tests\Feature;

use App\Models\SiteText;
use App\Support\SiteTexts;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoredBankMessagePhoneTest extends TestCase
{
    use RefreshDatabase;

    public function test_stored_bank_message_uses_the_current_whatsapp_number(): void
    {
        SiteText::query()->create([
            'locale' => 'it',
            'key' => 'bank.message_html',
            'value' => '<p>Invia la copia del bonifico al +39 347 156 6134.</p>',
        ]);
        SiteTexts::stored('it');

        $migration = require database_path('migrations/2026_12_30_085357_replace_phone_in_stored_bank_message.php');
        $migration->up();

        $this->get('/metodi-di-pagamento')
            ->assertOk()
            ->assertSee('Invia la copia del bonifico al +39 377 396 6936.', false)
            ->assertDontSee('Invia la copia del bonifico al +39 347 156 6134.', false);
    }
}
