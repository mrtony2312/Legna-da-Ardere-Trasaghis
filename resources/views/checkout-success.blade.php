@extends('layouts.app')

@section('title', 'Ordine confermato - Legna da Ardere Trasaghis')
@section('body_class', 'page-template-default page theme-motta woocommerce woocommerce-order-received no-sidebar elementor-default elementor-kit-8')

@section('content')


@php
	$paymentLabel = $order->paymentLabel();
@endphp

<div id="page-header" class="page-header page-header--checkout">
	<div class="container clearfix">
		<div class="page-header__content">
			<h1 class="page-header__title">Cassa</h1>
		</div>
	</div>
</div>

<div id="site-content" class="site-content">
	<div class="container clearfix ph-order-received">
		<p class="ph-order-received__thanks">Grazie. Il tuo ordine è stato ricevuto. Ti abbiamo inviato una conferma a {{ $order->email }}.</p>

		@if(session('success'))
			<p class="ph-order-received__flash" role="status">{{ session('success') }}</p>
		@endif

		@if($order->isBankTransfer())
			<div class="ph-order-received__instructions">
				@include('partials.bank-transfer-instructions', [
					'showAccount' => true,
				])
			</div>

			@if($order->hasPaymentProof())
				<p class="ph-order-received__proof-done">Abbiamo già ricevuto la tua prova di bonifico. L’ordine è in elaborazione.</p>
			@elseif($canUploadProof ?? false)
				<section class="ph-order-received__proof" aria-labelledby="payment-proof-title">
					<h2 id="payment-proof-title">Carica la prova del bonifico</h2>
					<p>Dopo il pagamento, importa la ricevuta in PDF oppure una foto dello scontrino. Ti invieremo di nuovo i dati con il file in allegato.</p>
					<form method="POST" action="{{ route('checkout.proof', $order) }}" enctype="multipart/form-data" class="ph-order-received__proof-form">
						@csrf
						<label class="ph-order-received__proof-label" for="payment_proof">File (PDF, JPG, PNG o WebP, max 8 MB)</label>
						<input id="payment_proof" class="ph-order-received__proof-input" type="file" name="payment_proof" accept=".pdf,.jpg,.jpeg,.png,.webp,application/pdf,image/jpeg,image/png,image/webp" required>
						@error('payment_proof')
							<p class="ph-order-received__proof-error">{{ $message }}</p>
						@enderror
						<button type="submit" class="ph-order-received__proof-submit">Conferma l’ordine</button>
					</form>
				</section>
			@endif
		@endif

		<section class="ph-order-received__details">
			<h2>Riepilogo ordine</h2>
			<table class="shop_table order_details">
				<thead>
					<tr>
						<th class="product-name">Prodotto</th>
						<th class="product-total">Totale</th>
					</tr>
				</thead>
				<tbody>
					@foreach ($order->items as $item)
						<tr>
							<td class="product-name">{{ $item->product_name }} <strong class="product-quantity">×&nbsp;{{ $item->quantity }}</strong></td>
							<td class="product-total">€{{ number_format($item->unit_price * $item->quantity, 2) }}</td>
						</tr>
					@endforeach
				</tbody>
				<tfoot>
					<tr>
						<th>Subtotale:</th>
						<td>€{{ number_format($order->total, 2) }}</td>
					</tr>
					<tr>
						<th>Totale:</th>
						<td><strong>€{{ number_format($order->total, 2) }}</strong></td>
					</tr>
					<tr>
						<th>Metodo di pagamento:</th>
						<td>{{ $paymentLabel }}</td>
					</tr>
					<tr>
						<th>Numero ordine:</th>
						<td>{{ $order->reference }}</td>
					</tr>
					<tr>
						<th>Data:</th>
						<td>{{ $order->created_at->translatedFormat('j F Y') }}</td>
					</tr>
				</tfoot>
			</table>
		</section>
	</div>
</div>
@endsection