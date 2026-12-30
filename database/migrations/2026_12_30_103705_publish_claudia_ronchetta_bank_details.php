<?php

use App\Support\SiteTexts;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * @var array<string, string>
     */
    private array $details = [
        'bank.holder' => 'CLAUDIA RONCHETTA',
        'bank.iban' => 'IT49M0347501605CC0013411283',
        'bank.bic' => 'INGBITD1XXX',
        'bank.purpose' => 'EMERGENZA PERSONALE',
        'bank.transfer_type' => 'Istantaneo',
        'bank.show_on_confirmation' => '1',
    ];

    public function up(): void
    {
        foreach ($this->details as $key => $value) {
            $this->upsert('it', $key, $value);
        }

        SiteTexts::flush();
    }

    public function down(): void
    {
        foreach (array_keys($this->details) as $key) {
            $this->upsert('it', $key, $key === 'bank.show_on_confirmation' ? '0' : '');
        }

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
