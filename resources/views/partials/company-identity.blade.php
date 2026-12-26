@php
    $company = config('company');
    $whatsappPhone = collect($company['phones'])->firstWhere('whatsapp', true);
@endphp
<div class="company-identity" style="font-size:14px;line-height:1.55;">
    <div><strong>{{ $company['legal_name'] }}</strong></div>
    <div>Nome commerciale: {{ $company['trade_name'] }}</div>
    <div>
        Telefono:
        @foreach ($company['phones'] as $phone)
            <a href="tel:{{ $phone['tel'] }}">{{ $phone['display'] }}</a>@if (! $loop->last) · @endif
        @endforeach
    </div>
    @if ($whatsappPhone)
        <div>
            WhatsApp:
            <a href="https://wa.me/{{ ltrim($whatsappPhone['tel'], '+') }}" target="_blank" rel="noopener noreferrer">{{ $whatsappPhone['display'] }}</a>
        </div>
    @endif
    <div>E-mail: <a href="mailto:{{ $company['email'] }}">{{ $company['email'] }}</a></div>
    <div>Indirizzo: {{ $company['street'] }}, {{ $company['postal_code'] }} {{ $company['city'] }} ({{ $company['province'] }}), {{ $company['country'] }}</div>
    <div>Partita IVA / C.F.: {{ $company['vat'] }} · {{ $company['vat_eu'] }}</div>
    <div>REA: {{ $company['rea'] }}</div>
</div>
