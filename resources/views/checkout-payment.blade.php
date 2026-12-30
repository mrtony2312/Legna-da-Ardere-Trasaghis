@extends('layouts.app')

@section('title', 'Pagamento - Legna da Ardere Trasaghis')
@section('body_class', 'page-template-default page theme-motta woocommerce woocommerce-checkout no-sidebar elementor-default elementor-kit-8')

@section('content')
<div id="page-header" class="page-header page-header--checkout">
	<div class="container clearfix">
		<div class="page-header__content">
			<h1 class="page-header__title">Pagamento</h1>
		</div>
	</div>
</div>

<div id="site-content" class="site-content">
	<div class="container clearfix ph-order-received">
		<p class="ph-order-received__lead">Effettua il bonifico con i dati qui sotto, poi importa la ricevuta per convalidare l’ordine n. {{ $order->reference }}.</p>
		<p class="ph-order-received__lead">{{ app(\App\Support\MerchantCatalog::class)->deliveryHeadline() }} La spedizione parte dopo la conferma del pagamento.</p>

		@if($errors->any())
			<div class="ph-checkout__errors" role="alert">
				<ul>
					@foreach ($errors->all() as $error)
						<li>{{ $error }}</li>
					@endforeach
				</ul>
			</div>
		@endif

		@if($order->isBankTransfer())
			<div class="ph-order-received__instructions">
				@include('partials.bank-transfer-instructions', [
					'showAccount' => true,
				])
			</div>

			<section class="ph-order-received__proof" aria-labelledby="payment-proof-title">
				<h2 id="payment-proof-title">Importa la ricevuta</h2>
				<p>Carica il PDF oppure una foto dello scontrino (JPG, PNG o WebP, max 8 MB). Dopo l’invio vedrai la conferma dell’ordine.</p>
				<form method="POST" action="{{ route('checkout.proof', $order) }}" enctype="multipart/form-data" class="ph-order-received__proof-form">
					@csrf
					<label class="ph-order-received__proof-label" for="payment_proof">File (PDF, JPG, PNG o WebP, max 8 MB)</label>
					<input id="payment_proof" class="ph-order-received__proof-input" type="file" name="payment_proof" accept=".pdf,.jpg,.jpeg,.png,.webp,application/pdf,image/jpeg,image/png,image/webp" required>
					@error('payment_proof')
						<p class="ph-order-received__proof-error">{{ $message }}</p>
					@enderror
					<button type="submit" class="ph-order-received__proof-submit">Invia la ricevuta</button>
				</form>
			</section>
		@endif

		@include('partials.order-summary')
	</div>
</div>
@endsection
