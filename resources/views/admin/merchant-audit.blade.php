@extends('layouts.admin')

@section('title', 'Audit Merchant')

@section('content')
<div class="admin-card">
	<div class="admin-toolbar">
		<div>
			<p class="admin-kicker">Legna da Ardere Trasaghis</p>
			<h1>Audit Merchant Center</h1>
		</div>
		<div class="admin-toolbar__actions">
			<a href="{{ route('admin.edit') }}" class="admin-button admin-button--quiet">Testi</a>
		</div>
	</div>

	<p>Ultimo audit: {{ $report['audited_at'] }}. Questo controllo non pubblica dati e non invia alcuna revisione a Google.</p>

	<ul>
		<li>Prodotti controllati: {{ $report['total'] }}</li>
		<li>Prodotti senza blocco critico di catalogo: {{ $report['compliant'] }}</li>
		<li>Elementi da correggere: {{ $report['needs_correction'] }}</li>
		<li>Errori critici: {{ $report['critical'] }}</li>
		<li>Avvisi: {{ $report['warnings'] }}</li>
		<li>Prodotti indicati disponibili: {{ $report['in_stock'] }}</li>
		<li>Coordinate bancarie pubblicate: {{ $report['bank_details_present'] ? 'sì' : 'no' }}</li>
		<li>Sitemap in robots.txt: {{ $report['robots_sitemap_ok'] ? 'corretta' : 'da correggere' }}</li>
		<li>Account Merchant Center controllato: {{ ! empty($report['merchant_center_checked']) ? 'sì' : 'no — verifica manuale' }}</li>
	</ul>

	@if ($report['critical'] > 0)
		<div class="admin-alert admin-alert--error">
			<p>Sono presenti errori critici. Verificare IBAN, stock e impostazioni Merchant Center a mano.</p>
		</div>
	@endif

	@foreach ($report['issues'] as $issue)
		<p><strong>{{ $issue['severity'] }}</strong> · {{ $issue['field'] }} — {{ $issue['detail'] }}</p>
	@endforeach
</div>
@endsection
