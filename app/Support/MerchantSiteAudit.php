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
            'issues' => $issues,
        ];
    }
}
