<div class="card-product">
    <div class="card-product_wrapper aspect-ratio-1">
        <a href="{{ route('product', $product->slug) }}" class="product-img">
            <img class="img-product" loading="lazy" width="331" height="331" src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">
        </a>
        <div class="product-action_bot">
            @if($product->isAvailable())
                <form action="{{ route('cart.add', $product) }}" method="POST">
                    @csrf
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn-action_choose text-caption">Aggiungi al carrello</button>
                </form>
            @else
                <button type="button" class="btn-action_choose text-caption" disabled>Esaurito</button>
            @endif
        </div>
    </div>
    <div class="card-product_info">
        <a href="{{ route('product', $product->slug) }}" class="name-product fw-medium link-underline">{{ $product->name }}</a>
        <div class="price-wrap">
            <span class="price-new h6 text-primary">&euro;{{ number_format($product->price, 2) }}</span>
        </div>
    </div>
</div>
