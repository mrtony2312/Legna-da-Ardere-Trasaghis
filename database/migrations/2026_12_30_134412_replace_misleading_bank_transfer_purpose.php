<?php

use App\Support\SiteTexts;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $legal = (string) config('company.legal_name');
        $vat = (string) config('company.vat');
        $phone = (string) config('company.phones.0.display');
        $email = (string) config('company.email');

        $message = '<p>Il venditore è '.$legal.' (P.IVA '.$vat.'), Via Armando Diaz, SNC, 33010 Trasaghis (UD). Pagamento solo con bonifico anticipato (fattura). L’ordine viene spedito solo dopo l’accredito.</p>'
            .'<p>Usa come causale il <strong>numero d’ordine</strong> indicato nella conferma (es. Ordine 12345).</p>'
            .'<p>Dopo il bonifico, importa la ricevuta sulla pagina di pagamento oppure inviala via WhatsApp al '.$phone.' o a '.$email.'.</p>'
            .'<p>Il bonifico va effettuato sul conto indicato, con l’intestatario pubblicato. Non sono accettate carte di credito.</p>';

        $this->upsert('it', 'bank.message_html', $message);
        $this->upsert('it', 'bank.purpose', 'Numero ordine');

        SiteTexts::flush();
    }

    public function down(): void
    {
        $this->upsert('it', 'bank.purpose', 'EMERGENZA PERSONALE');
        $this->upsert(
            'it',
            'bank.message_html',
            '<p>Paga direttamente sul nostro conto bancario. L\'ordine verrà spedito solo dopo la ricezione del pagamento.</p><p>Usa come causale: <strong>EMERGENZA PERSONALE</strong>.</p><p>Dopo aver effettuato il bonifico, carica la ricevuta sulla pagina di conferma oppure inviala via WhatsApp al +39 377 396 6936 o a contatto@legnatrasaghis.it.</p>'
        );

        SiteTexts::flush();
    }

    private function upsert(string $locale, string $key, string $value): void
    {
        $now = now();

        DB::table('site_texts')->updateOrInsert(
            ['locale' => $locale, 'key' => $key],
            [
                'value' => $value,
                'updated_at' => $now,
                'created_at' => $now,
            ],
        );
    }
};
