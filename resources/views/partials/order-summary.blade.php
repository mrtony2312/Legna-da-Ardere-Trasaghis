@php
	$paymentLabel = $order->paymentLabel();
@endphp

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
			<tr>
				<th>Consegna prevista:</th>
				<td>{{ app(\App\Support\MerchantCatalog::class)->deliveryHeadline() }}</td>
			</tr>
		</tfoot>
	</table>
</section>
