@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block; text-decoration: none;">
@php
    $logoPath = public_path('images/logo-trasaghis.png');
    $logoSrc = asset('images/logo-trasaghis.png');

    if (is_file($logoPath) && isset($message)) {
        $logoSrc = $message->embed($logoPath);
    }
@endphp
<img src="{{ $logoSrc }}" width="220" alt="Legna da Ardere Trasaghis" style="width:220px;height:auto;border:0;display:block;">
</a>
</td>
</tr>
