<x-mail::layout>
{{-- Header --}}
<x-slot:header>
<x-mail::header :url="config('app.url')">
Legna da Ardere Trasaghis
</x-mail::header>
</x-slot:header>

{{-- Body --}}
{!! $slot !!}

{{-- Subcopy --}}
@isset($subcopy)
<x-slot:subcopy>
<x-mail::subcopy>
{!! $subcopy !!}
</x-mail::subcopy>
</x-slot:subcopy>
@endisset

{{-- Footer --}}
<x-slot:footer>
<x-mail::footer>
**Legna da Ardere Trasaghis**<br>
LEGNA DA ARDERE TRASAGHIS DI FORGIARINI ALEX E MICHELE SNC<br>
Via Armando Diaz, SNC, 33010 Trasaghis (UD), Italia<br>
P.IVA e C.F. 03162980308<br>
<a href="tel:+393471566134">+39 347 156 6134</a><br>
<a href="tel:+393332320916">+39 333 232 0916</a><br>
<a href="mailto:contatto@legnatrasaghis.it">contatto@legnatrasaghis.it</a><br>
<a href="{{ config('app.url') }}">{{ config('app.url') }}</a><br><br>
© {{ date('Y') }} Legna da Ardere Trasaghis. Tutti i diritti riservati.
</x-mail::footer>
</x-slot:footer>
</x-mail::layout>
