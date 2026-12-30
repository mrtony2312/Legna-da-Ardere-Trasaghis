@php
    $bottomCartCount = (int) ($cartCount ?? collect(session('cart', []))->sum());
@endphp
<div class="tf-toolbar-bottom">
	<div class="toolbar-item">
		<a href="{{ route('home') }}">
			<span class="toolbar-icon"><i class="icon icon-StoreFront"></i></span>
			<span class="toolbar-label">Inizio</span>
		</a>
	</div>
	<div class="toolbar-item">
		<a href="{{ route('shop') }}">
			<span class="toolbar-icon"><i class="icon icon-GridView"></i></span>
			<span class="toolbar-label">Negozio</span>
		</a>
	</div>
	<div class="toolbar-item">
		<a href="{{ route('cart') }}" data-cart-link data-cart-flash>
			<span class="toolbar-icon">
				<i class="icon icon-ShoppingBag"></i>
				<span class="toolbar-count {{ $bottomCartCount > 0 ? '' : 'hidden' }}" data-cart-counter>{{ $bottomCartCount }}</span>
			</span>
			<span class="toolbar-label">Carrello</span>
		</a>
	</div>
	<div class="toolbar-item">
		<a href="{{ route('wishlist') }}">
			<span class="toolbar-icon"><i class="icon icon-HearchStroke"></i></span>
			<span class="toolbar-label">Lista</span>
		</a>
	</div>
	<div class="toolbar-item">
		<a href="{{ auth()->check() ? route('account') : route('login') }}">
			<span class="toolbar-icon"><i class="icon icon-User"></i></span>
			<span class="toolbar-label">Account</span>
		</a>
	</div>
</div>
