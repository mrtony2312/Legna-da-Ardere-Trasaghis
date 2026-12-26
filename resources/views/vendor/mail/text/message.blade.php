<x-mail::layout>
    {{-- Header --}}
    <x-slot:header>
        <x-mail::header :url="config('app.url')">
            Legna da Ardere Trasaghis
        </x-mail::header>
    </x-slot:header>

    {{-- Body --}}
    {{ $slot }}

    {{-- Subcopy --}}
    @isset($subcopy)
        <x-slot:subcopy>
            <x-mail::subcopy>
                {{ $subcopy }}
            </x-mail::subcopy>
        </x-slot:subcopy>
    @endisset

    {{-- Footer --}}
    <x-slot:footer>
        <x-mail::footer>
            Legna da Ardere Trasaghis
            LEGNA DA ARDERE TRASAGHIS DI FORGIARINI ALEX E MICHELE SNC
            Via Armando Diaz, SNC, 33010 Trasaghis (UD), Italia
            P.IVA e C.F. 03162980308
            +39 347 156 6134
            +39 333 232 0916
            contatto@legnatrasaghis.it
            {{ config('app.url') }}
            © {{ date('Y') }} Legna da Ardere Trasaghis. Tutti i diritti riservati.
        </x-mail::footer>
    </x-slot:footer>
</x-mail::layout>
