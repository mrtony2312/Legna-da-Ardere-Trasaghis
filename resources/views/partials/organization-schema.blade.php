@php
    $origin = rtrim((string) config('app.url'), '/');
    $graph = [
        '@context' => 'https://schema.org',
        '@graph' => [
            app(\App\Support\MerchantCatalog::class)->organizationGraph(),
            [
                '@type' => 'WebSite',
                '@id' => $origin.'/#website',
                'url' => $origin,
                'name' => config('company.trade_name'),
                'inLanguage' => 'it',
                'publisher' => ['@id' => $origin.'/#organization'],
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($graph, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) !!}</script>
