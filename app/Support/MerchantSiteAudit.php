<?php

namespace App\Support;

use App\Models\Product;

class MerchantSiteAudit
{
    public function __construct(private MerchantValidator $validator) {}

    /**
     * @return array{
     *     audited_at: string,
     *     total: int,
     *     compliant: int,
     *     needs_correction: int,
     *     critical: int,
     *     warnings: int,
     *     in_stock: int,
     *     bank_details_present: bool,
     *     robots_sitemap_ok: bool,
     *     merchant_center_checked: bool,
     *     issues: list<array{severity: string, field: string, detail: string}>
     * }
     */
    public function run(): array
    {
        $catalog = $this->validator->validateCatalog();
        $issues = [];

        foreach ($catalog['issues'] as $issue) {
            $issues[] = [
                'severity' => $issue['severity'],
                'field' => $issue['field'],
                'detail' => ($issue['name'] ?? 'catalogo').': '.$issue['reason'],
            ];
        }

        $robots = (string) file_get_contents(public_path('robots.txt'));
        $expectedSitemap = 'Sitemap: https://legnatrasaghis.it/sitemap.xml';
        $robotsOk = str_contains($robots, $expectedSitemap);
        if (! $robotsOk) {
            $issues[] = [
                'severity' => 'CRITICAL',
                'field' => 'robots.txt',
                'detail' => 'La sitemap dichiarata in robots.txt non punta a https://legnatrasaghis.it/sitemap.xml.',
            ];
        }

        $bankDetailsPresent = SiteTexts::hasBankDetails('it');
        if (! $bankDetailsPresent) {
            $issues[] = [
                'severity' => 'CRITICAL',
                'field' => 'payment',
                'detail' => 'Le coordinate bancarie non sono pubblicate. Il bonifico resta l’unico pagamento, ma il cliente non vede un IBAN.',
            ];
        }

        $holder = trim(SiteTexts::text('bank.holder'));
        $legalName = trim((string) config('company.legal_name'));
        if ($bankDetailsPresent && $holder !== '' && strcasecmp($holder, $legalName) !== 0) {
            $issues[] = [
                'severity' => 'WARNING',
                'field' => 'business_identity',
                'detail' => 'Il titolare del conto pubblicato non coincide con la ragione sociale. Confermare che il bonifico è intestato a un conto legittimo della società, poi allineare Merchant Center. Non inventare un IBAN.',
            ];
        }

        $purpose = trim(SiteTexts::text('bank.purpose'));
        if ($purpose !== '' && (str_contains(mb_strtolower($purpose), 'emergenza') || str_contains(mb_strtolower($purpose), 'personale'))) {
            $issues[] = [
                'severity' => 'WARNING',
                'field' => 'payment',
                'detail' => 'La causale del bonifico pubblicata può apparire fuorviante rispetto a un acquisto commerciale. Confermare con il commerciante se va sostituita con il numero d’ordine.',
            ];
        }

        $inStock = Product::query()->where('in_stock', true)->where('stock_quantity', '>', 0)->count();
        $missingQuantity = Product::query()
            ->where('in_stock', true)
            ->where(function ($query): void {
                $query->whereNull('stock_quantity')->orWhere('stock_quantity', '<', 1);
            })
            ->count();
        if ($missingQuantity > 0) {
            $issues[] = [
                'severity' => 'WARNING',
                'field' => 'availability',
                'detail' => 'Alcuni prodotti sono indicati disponibili senza una quantità di stock positiva.',
            ];
        }

        $issues[] = [
            'severity' => 'WARNING',
            'field' => 'availability',
            'detail' => 'Il catalogo è pubblicato come disponibile (stock illimitato sul sito). Confermare che ogni SKU può essere evaso realmente dall’indirizzo di Trasaghis, altrimenti impostare out_of_stock.',
        ];

        $smallImages = 0;
        foreach (Product::query()->get() as $product) {
            $relative = ltrim(str_replace('\\', '/', (string) $product->image), '/');
            $localImage = $relative !== '' ? public_path($relative) : '';
            if ($localImage === '' || ! is_file($localImage)) {
                continue;
            }
            $size = @getimagesize($localImage);
            if (is_array($size) && ($size[0] < 500 || $size[1] < 500)) {
                $smallImages++;
            }
        }
        if ($smallImages > 0) {
            $issues[] = [
                'severity' => 'WARNING',
                'field' => 'image_link',
                'detail' => $smallImages.' immagini primarie sono sotto 500×500 px (obbligo Merchant Center dal 31 gennaio 2027). Sostituire con foto reali, senza upscale.',
            ];
        }

        $issues[] = [
            'severity' => 'INFO',
            'field' => 'merchant_center',
            'detail' => 'Stato account, verifica sito, shipping/returns Merchant Center e PID non sono stati letti: accesso Google non fornito. Nessuna revisione è stata inviata.',
        ];

        $critical = collect($issues)->where('severity', 'CRITICAL')->count();
        $warnings = collect($issues)->where('severity', 'WARNING')->count();
        $needsCorrection = $catalog['blocked'] + ($robotsOk ? 0 : 1) + ($bankDetailsPresent ? 0 : 1);

        return [
            'audited_at' => now(config('merchant.market.timezone', 'Europe/Rome'))->toDateTimeString(),
            'total' => $catalog['total'],
            'compliant' => max(0, $catalog['total'] - $catalog['blocked']),
            'needs_correction' => $needsCorrection,
            'critical' => $critical,
            'warnings' => $warnings,
            'in_stock' => $inStock,
            'bank_details_present' => $bankDetailsPresent,
            'robots_sitemap_ok' => $robotsOk,
            'merchant_center_checked' => false,
            'issues' => $issues,
        ];
    }
}
