<x-mail::message>
# Grazie per il tuo ordine, {{ $order->first_name ?: $order->name }}!

Il tuo ordine **#{{ $order->reference }}** è stato registrato.

{{ app(\App\Support\MerchantCatalog::class)->deliveryHeadline() }}
@if($order->hasPaymentProof())
 Abbiamo ricevuto i tuoi dati e la prova del bonifico (in allegato).
@else
 Ti confermiamo i dati dell’ordine. Dopo il bonifico, carica la ricevuta sulla pagina di conferma: te la invieremo in allegato.
@endif

@if($order->isBankTransfer())
**Bonifico anticipato**

{{ \App\Support\SiteTexts::plain('bank.message_html') }}

@if(\App\Support\SiteTexts::hasBankDetails())
**Nome:** {{ \App\Support\SiteTexts::text('bank.holder') }}  
**IBAN:** {{ \App\Support\SiteTexts::text('bank.iban') }}  
**BIC / SWIFT:** {{ \App\Support\SiteTexts::text('bank.bic') }}  
**Causale:** {{ \App\Support\SiteTexts::transferPurpose($order) }}  
**Tipo di trasferimento:** {{ \App\Support\SiteTexts::text('bank.transfer_type') }}
@endif
@endif

## Riepilogo ordine

<x-mail::table>
| Prodotto | Quantità | Prezzo |
| :------ | :---: | ----: |
@foreach($order->items as $item)
| {{ $item->product_name }} | {{ $item->quantity }} | {{ number_format((float) $item->unit_price, 2, ',', '.') }} € |
@endforeach
| **Totale** |  | **{{ number_format((float) $order->total, 2, ',', '.') }} €** |
</x-mail::table>

<x-mail::panel>
**Indirizzo di consegna**<br>
{{ $order->name }}<br>
{{ $order->address }}@if($order->address_2), {{ $order->address_2 }}@endif<br>
{{ $order->postal_code }} {{ $order->city }}@if($order->provinceName()), {{ $order->provinceName() }}@endif<br>
{{ $order->countryName() }}<br>
@if($order->phone)
Tel.: {{ $order->phone }}
@endif
</x-mail::panel>

<x-mail::button :url="route('tracking-order', ['order_id' => $order->reference, 'email' => $order->email])" color="primary">
Traccia ordine
</x-mail::button>

@if (filled(config('mail.admin_address')))
Per domande sul tuo ordine scrivici in qualsiasi momento a [{{ config('mail.admin_address') }}](mailto:{{ config('mail.admin_address') }}).
@else
Per domande sul tuo ordine chiamaci al {{ config('company.phones.0.display') }}.
@endif

Cordiali saluti,<br>
Il team Legna da Ardere Trasaghis
</x-mail::message>
