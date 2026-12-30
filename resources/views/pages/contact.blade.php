@extends('layouts.app')

@section('title', 'Contattaci - Legna da Ardere Trasaghis')
@section('body_class', 'page-template-default page theme-motta no-sidebar elementor-default elementor-kit-8')

@section('content')
<div id="site-content" class="site-content pages-shell">
	<div class="container clearfix">
		<section class="contact-page">
			<h1 class="contact-page__title">Contattaci</h1>

			<div class="contact-intro">
				<p><strong>Siamo qui per te</strong></p>
				<p>Hai domande sui nostri prodotti, sul tuo ordine, sulle condizioni di consegna oppure hai bisogno di una consulenza personalizzata?</p>
				<p>Il team di Legna da Ardere Trasaghis è a tua disposizione. Supportiamo clienti privati e aziende per i prodotti in vendita sul negozio: legna da ardere, pellet, bricchetti e stufe a pellet.</p>
				<p>Il negozio è gestito da LEGNA DA ARDERE TRASAGHIS DI FORGIARINI ALEX E MICHELE SNC, società in nome collettivo. Puoi chiamarci, scriverci a <a href="mailto:contatto@legnatrasaghis.it">contatto@legnatrasaghis.it</a> o usare il modulo.</p>
			</div>

			@php
				$company = config('company');
				$whatsappPhone = collect($company['phones'])->firstWhere('whatsapp', true);
			@endphp
			<div class="contact-info">
				<div class="contact-info__item">
					<span>{{ $company['legal_name'] }}</span>
				</div>
				<div class="contact-info__item">
					<span>Nome commerciale: {{ $company['trade_name'] }}</span>
				</div>
				<div class="contact-info__item">
					<span class="contact-info__icon" aria-hidden="true">
						<svg viewBox="0 0 24 24" width="28" height="28"><path fill="currentColor" d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.2.2 2.5.6 3.6.1.4 0 .7-.3 1l-2.2 2.2z"/></svg>
					</span>
					<span>
						@foreach ($company['phones'] as $phone)
							<a href="tel:{{ $phone['tel'] }}">{{ $phone['display'] }}</a>@if (! $loop->last) · @endif
						@endforeach
					</span>
				</div>
				@if ($whatsappPhone)
				<div class="contact-info__item">
					<span>WhatsApp: <a href="https://wa.me/{{ ltrim($whatsappPhone['tel'], '+') }}" target="_blank" rel="noopener noreferrer">{{ $whatsappPhone['display'] }}</a></span>
				</div>
				@endif
				<div class="contact-info__item">
					<span class="contact-info__icon" aria-hidden="true">
						<svg viewBox="0 0 24 24" width="28" height="28"><path fill="currentColor" d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5L4 8V6l8 5 8-5v2z"/></svg>
					</span>
					<a href="mailto:{{ $company['email'] }}">{{ $company['email'] }}</a>
				</div>
				<div class="contact-info__item">
					<span class="contact-info__icon" aria-hidden="true">
						<svg viewBox="0 0 24 24" width="28" height="28"><path fill="currentColor" d="M21.5 3.5 2.5 12l8.2 2.3L13 22.5l8.5-19z"/></svg>
					</span>
					<span>Via Armando Diaz, SNC, 33010 Trasaghis (UD), Friuli-Venezia Giulia, Italia</span>
				</div>
				<div class="contact-info__item">
					<span>Partita IVA e codice fiscale 03162980308 · IT03162980308 · REA UD-374925</span>
				</div>
			</div>

			<div class="contact-form-wrap">
				<h2 class="contact-form-wrap__title">Modulo di contatto</h2>

				@if (session('success'))
					<div class="pages-alert pages-alert--success">{{ session('success') }}</div>
				@endif

				@if ($errors->any())
					<div class="pages-alert pages-alert--error">
						@foreach ($errors->all() as $error)
							<p>{{ $error }}</p>
						@endforeach
					</div>
				@endif

				<form method="POST" action="{{ route('contact.store') }}" class="contact-form">
					@csrf
					<div class="contact-field">
						<label for="contact-name">Il tuo nome</label>
						<input id="contact-name" type="text" name="name" value="{{ old('name') }}" required>
					</div>
					<div class="contact-field">
						<label for="contact-email">La tua e-mail</label>
						<input id="contact-email" type="email" name="email" value="{{ old('email') }}" required>
					</div>
					<div class="contact-field">
						<label for="contact-subject">Oggetto</label>
						<input id="contact-subject" type="text" name="subject" value="{{ old('subject') }}">
					</div>
					<div class="contact-field">
						<label for="contact-message">Il tuo messaggio</label>
						<textarea id="contact-message" name="message" rows="6" required>{{ old('message') }}</textarea>
					</div>
					<button type="submit" class="contact-submit">Invia la mia richiesta</button>
				</form>
			</div>
		</section>
	</div>
</div>
@endsection
