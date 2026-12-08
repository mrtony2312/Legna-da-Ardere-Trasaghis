@props(['url'])
<tr>
<td class="header">
<table class="header-table" width="100%" cellpadding="0" cellspacing="0" role="presentation">
<tr>
<td class="brand-bar" style="height:6px;line-height:6px;font-size:0;background-color:#32373c;">&nbsp;</td>
</tr>
<tr>
<td align="center" style="padding:28px 24px 8px;background-color:#ffffff;">
<a href="{{ $url }}" style="display:inline-block;text-decoration:none;">
@php
    $logoPath = public_path('images/logo-trasaghis.png');
    $logoSrc = asset('images/logo-trasaghis.png');

    if (is_file($logoPath) && isset($message)) {
        $logoSrc = $message->embed($logoPath);
    }
@endphp
<img src="{{ $logoSrc }}" width="200" alt="Legna da Ardere Trasaghis" style="width:200px;height:auto;border:0;display:block;margin:0 auto;">
</a>
</td>
</tr>
<tr>
<td align="center" style="padding:0 24px 22px;background-color:#ffffff;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;font-size:12px;letter-spacing:0.08em;text-transform:uppercase;color:#6b645c;">
Legna da ardere · Pellet · Trasaghis
</td>
</tr>
</table>
</td>
</tr>
