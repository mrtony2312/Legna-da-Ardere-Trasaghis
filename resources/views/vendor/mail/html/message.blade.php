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
<a href="tel:+393471566134">+39 347 156 6134</a>
· <a href="tel:+393332320916">+39 333 232 0916</a><br>
Via Armando Diaz, SNC, 33010 Trasaghis (UD), Italia<br><br>
© {{ date('Y') }} LEGNA DA ARDERE TRASAGHIS DI FORGIARINI ALEX E MICHELE SNC. Tutti i diritti riservati.
</x-mail::footer>
</x-slot:footer>
</x-mail::layout>
