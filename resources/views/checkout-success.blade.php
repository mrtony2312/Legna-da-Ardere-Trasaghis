@extends('layouts.app')

@section('title', 'Ordine convalidato - Legna da Ardere Trasaghis')
@section('body_class', 'page-template-default page theme-motta woocommerce woocommerce-order-received no-sidebar elementor-default elementor-kit-8')

@section('content')
<div id="page-header" class="page-header page-header--checkout">
	<div class="container clearfix">
		<div class="page-header__content">
			<h1 class="page-header__title">Ordine convalidato</h1>
		</div>
	</div>
</div>

<div id="site-content" class="site-content">
	<div class="container clearfix ph-order-received">
		<div class="ph-order-received__banner" role="status">
			<p class="ph-order-received__status">Ordine convalidato con successo.</p>
			<p class="ph-order-received__thanks">Grazie. Abbiamo ricevuto la ricevuta del bonifico per l’ordine n. {{ $order->reference }}.</p>
			<p class="ph-order-received__thanks">{{ app(\App\Support\MerchantCatalog::class)->deliveryHeadline() }}</p>
		</div>

		<div class="ph-order-received__actions">
			<a class="ph-order-received__action ph-order-received__action--primary" href="{{ route('shop') }}">Nuovo ordine</a>
			<a class="ph-order-received__action ph-order-received__action--ghost" href="{{ route('home') }}">Esci dal sito</a>
		</div>

		@if($canViewProof ?? false)
			<section class="ph-order-received__proof ph-order-received__proof--preview" aria-labelledby="payment-proof-preview-title">
				<h2 id="payment-proof-preview-title">Ricevuta inviata</h2>
				<p class="ph-order-received__proof-name">{{ $order->payment_proof_original_name }}</p>
				@if($order->paymentProofIsImage())
					<img class="ph-order-received__proof-image" src="{{ route('checkout.proof.show', $order) }}" alt="Ricevuta del bonifico caricata">
				@elseif($order->paymentProofIsPdf())
					<iframe class="ph-order-received__proof-pdf" title="Ricevuta del bonifico in PDF" src="{{ route('checkout.proof.show', $order) }}"></iframe>
				@endif
				<p><a class="ph-order-received__proof-open" href="{{ route('checkout.proof.show', $order) }}" target="_blank" rel="noopener">Apri il file</a></p>
			</section>
		@endif

		@include('partials.order-summary')
	</div>
</div>
@endsection
