@extends('layouts.app')

@section('title', 'Pagina iniziale - Legna da Ardere Trasaghis')
@section('meta_description', 'Legna da ardere, pellet e combustibili domestici. Legna da Ardere Trasaghis, Trasaghis (UD), con consegna in Italia.')
@section('body_class', 'home wp-singular page-template-default page wp-embed-responsive wp-theme-motta wp-child-theme-motta-child theme-motta woocommerce-no-js product-card-layout-4 product-card-mobile-show-atc no-sidebar motta-shape--round site-content-no-top-spacing site-content-no-bottom-spacing motta-navigation-bar-show elementor-default elementor-kit-8')

@section('content')

@php
    $homeCartCount = (int) ($cartCount ?? collect(session('cart', []))->sum());
    $fashionSlides = [
        ['image' => asset('images/home/cat-legna.webp'), 'width' => 2048, 'height' => 2048, 'tag' => 'Legna da Ardere Trasaghis', 'title' => 'Calore per la tua casa', 'text' => 'Legna da ardere, bricchetti, pellet e stufe a pellet. Consegna gratuita in tutta l’Italia, in 2–4 giorni lavorativi.', 'href' => route('category', 'legna-da-ardere'), 'label' => 'Scopri la legna'],
        ['image' => asset('wp-content/uploads/2026/08/slider-934274-43347-44704.jpg'), 'width' => 1920, 'height' => 750, 'tag' => 'Pellet di legno', 'title' => 'Pellet su pallet', 'text' => 'Pellet per stufe e caldaie, consegnati su pallet in tutta l’Italia.', 'href' => route('category', 'pellet-di-legno'), 'label' => 'Vedi i pellet'],
        ['image' => asset('wp-content/uploads/2026/05/slider-zermatt-pellets-2.jpg'), 'width' => 1800, 'height' => 1000, 'tag' => 'Consegna in Italia', 'title' => 'Calore, anche fuori casa', 'text' => 'Legna, bricchetti, pellet e stufe a pellet, consegnati in tutta l’Italia.', 'href' => route('shop'), 'label' => 'Tutti i prodotti'],
    ];
    $flowProducts = collect();
    foreach (range(0, 3) as $flowIndex) {
        foreach ($homeRails as $rail) {
            $flowProduct = $rail['products'][$flowIndex] ?? null;
            if ($flowProduct) {
                $flowProducts->push(['product' => $flowProduct, 'category' => $rail['title']]);
            }
        }
    }
    $allProducts = collect($homeRails)->flatMap(fn (array $rail) => $rail['products']->take(1))->take(4);
    $panels = array_merge(
        [['key' => 'tutti', 'title' => 'Tutti', 'products' => $allProducts]],
        collect($homeRails)->map(fn (array $rail) => [
            'key' => $rail['slug'],
            'title' => $rail['title'],
            'products' => $rail['products']->take(4),
        ])->all()
    );
@endphp

<div id="site-content" class="site-content">
<style>
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..700&family=Instrument+Serif&display=swap');
body.home #site-header, body.home .motta-mobile-navigation { display:none !important; }
body.home { background:#fff; overflow-x:hidden; color:#1A1A1A; }
body.home #site-content { margin:0; padding:0; }
#fx { --ink:#1A1A1A; --muted:#686868; --line:#EBEBEB; --gold:#D5A734; --dark:#2F3723; font-family:"DM Sans", Arial, sans-serif; color:var(--ink); }
#fx a { color:inherit; }
#fx button { font-family:inherit; min-width:0 !important; width:auto; padding:0; background:transparent; border:0; color:inherit; box-shadow:none; }
.fx-top { background:#000; color:#fff; text-align:center; font-size:12px; letter-spacing:.04em; padding:10px 16px; }
.fx-head { background:#fff; border-bottom:1px solid var(--line); position:relative; z-index:20; }
.fx-head__row { display:grid; grid-template-columns:1fr auto 1fr; align-items:center; gap:12px; max-width:1440px; margin:0 auto; padding:8px 28px 2px; }
.fx-logo img { display:block; width:84px; height:auto; margin:0 auto; }
.fx-iconbtn, .fx-icons a { position:relative; display:inline-flex; align-items:center; justify-content:center; width:40px; height:40px; color:#1A1A1A; text-decoration:none; cursor:pointer; }
.fx-icons { display:flex; justify-content:flex-end; align-items:center; gap:4px; }
.fx-icons b { position:absolute; top:2px; right:0; min-width:16px; height:16px; padding:0 4px; border-radius:99px; background:#000; color:#fff; font-size:10px; line-height:16px; text-align:center; }
.fx-search { display:none; align-items:center; gap:8px; max-width:720px; margin:0 auto 14px; padding:0 28px; }
.fx-search.is-on { display:flex; }
.fx-search input { flex:1; height:44px; border:1px solid var(--line); padding:0 14px; font:inherit; font-size:14px; }
#fx .fx-search button { height:44px; padding:0 18px; background:#1A1A1A; color:#fff; font-size:13px; font-weight:700; letter-spacing:.06em; text-transform:uppercase; cursor:pointer; }
.fx-nav { display:flex; justify-content:center; align-items:center; flex-wrap:wrap; gap:4px 22px; max-width:1440px; margin:0 auto; padding:2px 20px 10px; }
.fx-nav a { color:#1A1A1A; text-decoration:none; font-size:13px; font-weight:500; padding:6px 0; border-bottom:1px solid transparent; }
.fx-nav a:hover, .fx-nav a.is-on { border-bottom-color:#1A1A1A; }
.fx-hero { position:relative; min-height:78vh; display:flex; align-items:center; overflow:hidden; background:#1A1A1A; }
.fx-hero__img { position:absolute; inset:0; width:100%; height:100%; object-fit:cover; object-position:center; }
.fx-hero__shade { position:absolute; inset:0; background:linear-gradient(90deg, rgba(0,0,0,.55), rgba(0,0,0,.12) 70%); }
.fx-hero__inner { position:relative; z-index:1; max-width:640px; padding:72px 8vw; color:#fff; }
.fx-hero__tag { margin:0 0 14px; font-size:13px; font-weight:700; letter-spacing:.16em; text-transform:uppercase; }
.fx-hero h1 { margin:0 0 16px; font-family:"Instrument Serif", Georgia, serif; font-size:clamp(42px, 6vw, 72px); font-weight:400; line-height:1.08; color:#fff; }
.fx-hero p { margin:0 0 28px; max-width:480px; font-size:16px; line-height:1.6; }
.fx-btn { display:inline-flex; align-items:center; justify-content:center; min-height:48px; padding:0 26px; background:#1A1A1A; color:#fff !important; text-decoration:none; font-size:13px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; border:0; cursor:pointer; }
.fx-btn--light { background:#fff; color:#1A1A1A !important; }
.fx-dots { position:absolute; left:8vw; bottom:28px; z-index:1; display:flex; gap:8px; }
#fx .fx-dots button { width:28px; min-width:28px; height:3px; padding:0; border:0; background:rgba(255,255,255,.45); cursor:pointer; }
.fx-dots button.is-on { background:#fff; }
.fx-section { max-width:1440px; margin:0 auto; padding:72px 28px; }
.fx-kicker { margin:0 0 10px; color:var(--gold); font-size:12px; font-weight:700; letter-spacing:.16em; text-transform:uppercase; text-align:center; }
.fx-section h2, .fx-dark h2, .fx-split h2 { margin:0 0 12px; font-family:"Instrument Serif", Georgia, serif; font-size:clamp(32px, 4vw, 48px); font-weight:400; text-align:center; color:var(--ink); }
.fx-lead { margin:0 auto 28px; max-width:560px; color:var(--muted); text-align:center; line-height:1.6; }
.fx-tabs { display:flex; justify-content:center; flex-wrap:wrap; gap:8px 0; margin:0 0 28px; padding:0; list-style:none; }
#fx .fx-tabs button { background:none; border:0; border-bottom:1px solid transparent; padding:10px 18px; font-size:13px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; cursor:pointer; color:#1A1A1A; }
#fx .fx-tabs button.is-on { border-bottom-color:#1A1A1A; }
.fx-panel { display:none; }
.fx-panel.is-on { display:block; }
.fx-grid { display:grid; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:22px; max-width:920px; margin:0 auto; }
.fx-card { min-width:0; }
.fx-card__media { display:flex; align-items:center; justify-content:center; aspect-ratio:1 / 1.05; background:#fff; overflow:hidden; }
#fx .fx-card__media img { width:auto; height:auto; max-width:100%; max-height:100%; object-fit:contain; object-position:center; display:block; background:#fff; }
.fx-card__cart { margin-top:12px; }
#fx .fx-card__cart button { width:100%; min-width:0; height:42px; padding:0 12px; border:0; background:#1A1A1A; color:#fff; font-size:12px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; cursor:pointer; }
#fx .fx-card__cart button:disabled { background:#b9b9b9; cursor:default; }
.fx-card h3 { margin:12px 0 4px; font-size:15px; font-weight:500; line-height:1.35; }
.fx-card h3 a { text-decoration:none; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
.fx-card .price { font-size:15px; font-weight:600; }
.fx-dark { background:var(--dark); color:#fff; padding:72px 28px 36px; }
.fx-dark .fx-kicker, .fx-dark .fx-lead { color:rgba(255,255,255,.72); }
.fx-dark h2 { color:#fff; }
.fx-dark .fx-kicker { color:#F4C7A4; }
.fx-flow { position:relative; margin:36px -28px 8px; }
.fx-flow__viewport { overflow:hidden; }
.fx-flow__track { display:flex; gap:16px; width:max-content; }
.fx-flow__card { flex:none; width:260px; display:flex; flex-direction:column; background:#fff; color:#1A1A1A; text-decoration:none; }
.fx-flow__media { display:flex; align-items:center; justify-content:center; height:220px; background:#fff; }
.fx-flow__media img { display:block; max-width:86%; max-height:86%; width:auto; height:auto; object-fit:contain; }
.fx-flow__body { display:block; padding:14px 14px 16px; }
.fx-flow__body em { display:block; color:#8A6230; font-style:normal; font-size:11px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; }
.fx-flow__body strong { display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; min-height:2.7em; margin-top:6px; font-size:15px; font-weight:500; line-height:1.35; }
.fx-flow__body b { display:block; margin-top:8px; font-size:15px; }
#fx .fx-flow__btn { position:absolute; top:96px; z-index:2; width:40px; height:40px; border-radius:50%; background:#fff; color:#1A1A1A; box-shadow:0 2px 10px rgba(0,0,0,.18); cursor:pointer; font-size:22px; line-height:1; }
.fx-flow__btn--prev { left:12px; }
.fx-flow__btn--next { right:12px; }
@media (prefers-reduced-motion: reduce) {
  .fx-flow__viewport { overflow-x:auto; }
}
.fx-split { display:grid; grid-template-columns:1fr 1fr; gap:48px; align-items:center; max-width:1440px; margin:0 auto; padding:72px 28px; }
.fx-split h2, .fx-split .fx-kicker { text-align:left; }
.fx-split__photo { overflow:hidden; background:#f3f0ea; }
.fx-split__photo img { display:block; width:100%; height:auto; object-fit:cover; object-position:center; }
.fx-lines { margin:24px 0 0; padding:0; list-style:none; }
.fx-lines a { display:grid; grid-template-columns:42px 1fr auto; gap:12px; align-items:center; padding:16px 0; border-top:1px solid var(--line); text-decoration:none; }
.fx-lines li:last-child a { border-bottom:1px solid var(--line); }
.fx-lines b { font-family:"Instrument Serif", Georgia, serif; font-size:22px; font-weight:400; }
.fx-lines strong { display:block; }
.fx-lines span { color:var(--muted); font-size:13px; }
.fx-perks { display:grid; grid-template-columns:repeat(4, 1fr); gap:18px; max-width:1440px; margin:0 auto; padding:28px 28px 56px; }
.fx-perk { display:flex; gap:14px; align-items:flex-start; padding:8px; }
.fx-perk i { flex:none; width:42px; height:42px; border:1px solid var(--line); border-radius:50%; display:flex; align-items:center; justify-content:center; font-style:normal; }
.fx-perk strong { display:block; font-size:16px; font-weight:600; }
.fx-perk span { display:block; color:var(--muted); font-size:13px; line-height:1.4; }
@media (max-width: 980px) {
  .fx-split, .fx-perks { grid-template-columns:1fr 1fr; }
}
@media (max-width: 680px) {
  body.home { padding-bottom:64px; }
  .fx-top { font-size:11px; line-height:1.4; padding:8px 12px; }
  .fx-head__row { grid-template-columns:auto 1fr auto; align-items:center; gap:4px; padding:6px 12px 0; }
  .fx-logo { grid-column:2; grid-row:1; }
  .fx-logo img, body.home img[src*="logo-trasaghis.png"] { width:52px !important; height:auto !important; }
  .fx-head__row > div:first-child { grid-column:1; grid-row:1; }
  .fx-icons { grid-column:3; grid-row:1; gap:0; }
  .fx-iconbtn, .fx-icons a { width:34px; height:34px; }
  .fx-nav { justify-content:flex-start; flex-wrap:nowrap; overflow-x:auto; scrollbar-width:none; gap:16px; padding:2px 12px 8px; }
  .fx-nav::-webkit-scrollbar { display:none; }
  .fx-nav a { white-space:nowrap; font-size:12px; padding:8px 0; }
  .fx-section { padding:40px 16px; }
  .fx-grid { gap:12px; }
  .fx-card h3 { font-size:13px; }
  #fx .fx-card__cart button { height:36px; font-size:10px; letter-spacing:.04em; }
  .fx-dark { padding:40px 16px 28px; }
  .fx-flow { margin:28px -16px 4px; }
  #fx .fx-flow__btn { width:32px; height:32px; top:78px; font-size:18px; }
  .fx-split, .fx-perks { grid-template-columns:1fr; }
  .fx-split { gap:24px; padding:40px 16px; }
  .fx-hero { min-height:70vh; }
  .fx-hero__inner { padding:48px 24px; }
  .fx-flow__card { width:220px; }
}
</style>

<div id="fx">
    <div class="fx-top">Consegna gratuita in tutta l’Italia · Legna, bricchetti, pellet e stufe a pellet · Assistenza telefonica e via e-mail</div>
    <header class="fx-head">
        <div class="fx-head__row">
            <div>
                <button type="button" class="fx-iconbtn" data-search-open aria-label="Cerca" aria-expanded="false">
                    <svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="1.7" d="M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15zm6.2-1.3L21 21"/></svg>
                </button>
            </div>
            <a class="fx-logo" href="{{ route('home') }}"><img src="{{ asset('images/logo-trasaghis.png') }}" width="1024" height="682" alt="Legna da Ardere Trasaghis"></a>
            <div class="fx-icons">
                <a href="{{ auth()->check() ? route('account') : route('login') }}" aria-label="Il mio account">
                    <svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4zm0 2c-3.3 0-8 1.7-8 5v1h16v-1c0-3.3-4.7-5-8-5z"/></svg>
                </a>
                <a href="{{ route('wishlist') }}" aria-label="Lista desideri">
                    <svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="1.6" d="M12 20s-7-4.4-7-9a4 4 0 0 1 7-2 4 4 0 0 1 7 2c0 4.6-7 9-7 9z"/></svg>
                </a>
                <a href="{{ route('cart') }}" aria-label="Carrello">
                    <svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M7 18a2 2 0 1 0 2 2 2 2 0 0 0-2-2zm10 0a2 2 0 1 0 2 2 2 2 0 0 0-2-2zM7.2 14h9.9a1 1 0 0 0 1-.8l1.6-7.2H6.2L5.7 4H3V2h3.4l.6 2h14.2l-2.2 10H7.2z"/></svg>
                    @if($homeCartCount > 0)<b>{{ $homeCartCount }}</b>@endif
                </a>
            </div>
        </div>
        <form class="fx-search" data-search method="get" action="{{ route('shop') }}">
            <input type="search" name="s" placeholder="Cerca prodotti" aria-label="Cerca prodotti">
            <button type="submit">Cerca</button>
        </form>
        <nav class="fx-nav" aria-label="Menu principale">
            @foreach($homeRails as $rail)
                <a href="{{ route('category', $rail['slug']) }}">{{ $rail['title'] }}</a>
            @endforeach
            <a href="{{ route('shop') }}">Negozio</a>
            <a href="{{ route('contact') }}">Contattaci</a>
            <a href="{{ route('tracking-order') }}">Traccia ordine</a>
        </nav>
    </header>

    <section class="fx-hero" data-hero>
        <img class="fx-hero__img" data-hero-image src="{{ $fashionSlides[0]['image'] }}" width="{{ $fashionSlides[0]['width'] }}" height="{{ $fashionSlides[0]['height'] }}" alt="" fetchpriority="high" decoding="async">
        <div class="fx-hero__shade"></div>
        <div class="fx-hero__inner">
            <p class="fx-hero__tag">{{ $fashionSlides[0]['tag'] }}</p>
            <h1>{{ $fashionSlides[0]['title'] }}</h1>
            <p data-hero-text>{{ $fashionSlides[0]['text'] }}</p>
            <a class="fx-btn fx-btn--light" data-hero-link href="{{ $fashionSlides[0]['href'] }}">{{ $fashionSlides[0]['label'] }}</a>
        </div>
        <div class="fx-dots" role="tablist" aria-label="Immagini in evidenza">
            @foreach($fashionSlides as $index => $slide)
                <button type="button" class="{{ $index === 0 ? 'is-on' : '' }}" data-hero-dot="{{ $index }}" aria-label="Immagine {{ $index + 1 }}"></button>
            @endforeach
        </div>
    </section>

    <section class="fx-section" aria-label="Collezione">
        <p class="fx-kicker">La nostra collezione</p>
        <h2>Prodotti in evidenza</h2>
        <p class="fx-lead">Legna, bricchetti, pellet e stufe a pellet per il riscaldamento di casa.</p>
        <ul class="fx-tabs" role="tablist">
            @foreach($panels as $index => $panel)
                <li><button type="button" class="{{ $index === 0 ? 'is-on' : '' }}" data-tab="{{ $panel['key'] }}">{{ $panel['title'] }}</button></li>
            @endforeach
        </ul>
        @foreach($panels as $index => $panel)
            <div class="fx-panel {{ $index === 0 ? 'is-on' : '' }}" data-panel="{{ $panel['key'] }}">
                <div class="fx-grid">
                    @foreach($panel['products'] as $product)
                        <article class="fx-card">
                            <a class="fx-card__media" href="{{ route('product', $product->slug) }}">
                                <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" decoding="async">
                            </a>
                            <h3><a href="{{ route('product', $product->slug) }}">{{ $product->name }}</a></h3>
                            <div class="price"><span class="woocommerce-Price-currencySymbol">&euro;</span>{{ number_format($product->price, 2) }}</div>
                            <div class="fx-card__cart">
                                @if($product->in_stock)
                                    <form action="{{ route('cart.add', $product) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit">Aggiungi al carrello</button>
                                    </form>
                                @else
                                    <button type="button" disabled>Esaurito</button>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endforeach
    </section>

    <section class="fx-dark">
        <p class="fx-kicker">Quattro categorie</p>
        <h2>Il calore, scelto bene</h2>
        <p class="fx-lead">Dalla legna da ardere alle stufe a pellet, ogni prodotto è consegnato in Italia.</p>
        <div style="text-align:center;"><a class="fx-btn fx-btn--light" href="{{ route('shop') }}">Tutti i prodotti</a></div>
        <div class="fx-flow" data-flow>
            <button type="button" class="fx-flow__btn fx-flow__btn--prev" data-flow-prev aria-label="Prodotti precedenti">‹</button>
            <div class="fx-flow__viewport">
                <div class="fx-flow__track" data-flow-track>
                    @foreach([false, true] as $flowCopy)
                        @foreach($flowProducts as $item)
                            <a class="fx-flow__card" href="{{ route('product', $item['product']->slug) }}" @if($flowCopy) aria-hidden="true" tabindex="-1" @endif>
                                <span class="fx-flow__media"><img src="{{ $item['product']->imageUrl() }}" alt="{{ $flowCopy ? '' : $item['product']->name }}" decoding="async"></span>
                                <span class="fx-flow__body">
                                    <em>{{ $item['category'] }}</em>
                                    <strong>{{ $item['product']->name }}</strong>
                                    <b>&euro;{{ number_format($item['product']->price, 2) }}</b>
                                </span>
                            </a>
                        @endforeach
                    @endforeach
                </div>
            </div>
            <button type="button" class="fx-flow__btn fx-flow__btn--next" data-flow-next aria-label="Prodotti successivi">›</button>
        </div>
    </section>

    <section class="fx-split">
        <div class="fx-split__photo"><img src="{{ asset('images/home/scegliere-legna.jpg') }}" width="1024" height="768" alt="Magazzino Legna da Ardere Trasaghis" decoding="async"></div>
        <div>
            <p class="fx-kicker">Come scegliere</p>
            <h2>Un prodotto per ogni stufa</h2>
            <p class="fx-lead" style="margin-left:0;text-align:left;">Legna per il camino, bricchetti per una combustione lunga, pellet su pallet e stufe a pellet.</p>
            <ul class="fx-lines">
                @foreach($homeRails as $index => $rail)
                    <li>
                        <a href="{{ route('category', $rail['slug']) }}">
                            <b>{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</b>
                            <span><strong style="color:#1d2128;font-size:16px;">{{ $rail['title'] }}</strong>Vedi la categoria</span>
                            <span>Vedi</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="fx-perks" aria-label="Servizi">
        <div class="fx-perk"><i>→</i><div><strong>Spedizione gratuita</strong><span>Consegna in tutta l’Italia in 2–4 giorni lavorativi</span></div></div>
        <div class="fx-perk"><i>14</i><div><strong>Reso entro 14 giorni</strong><span>Il reso è a carico del cliente</span></div></div>
        <div class="fx-perk"><i>@</i><div><strong>Assistenza</strong><span>contatto@legnatrasaghis.it · +39 347 156 6134</span></div></div>
        <div class="fx-perk"><i>€</i><div><strong>Bonifico anticipato</strong><span>L’ordine parte dopo la ricezione del pagamento</span></div></div>
    </section>

</div>
<script>
const slides = @json($fashionSlides);
const hero = document.querySelector('[data-hero]');
const dots = [...document.querySelectorAll('[data-hero-dot]')];
function showSlide(index) {
    const slide = slides[index];
    const image = hero.querySelector('[data-hero-image]');
    image.src = slide.image;
    hero.querySelector('.fx-hero__tag').textContent = slide.tag;
    hero.querySelector('h1').textContent = slide.title;
    hero.querySelector('[data-hero-text]').textContent = slide.text;
    const link = hero.querySelector('[data-hero-link]');
    link.href = slide.href;
    link.textContent = slide.label;
    dots.forEach((dot, dotIndex) => dot.classList.toggle('is-on', dotIndex === index));
}
dots.forEach((dot) => dot.addEventListener('click', () => showSlide(Number(dot.dataset.heroDot))));
const searchForm = document.querySelector('[data-search]');
const searchOpen = document.querySelector('[data-search-open]');
searchOpen.addEventListener('click', () => {
    const open = searchForm.classList.toggle('is-on');
    searchOpen.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (open) {
        searchForm.querySelector('input').focus();
    }
});
const flow = document.querySelector('[data-flow]');
if (flow) {
    const track = flow.querySelector('[data-flow-track]');
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let offset = 0;
    let paused = false;
    let resumeTimer = 0;
    const halfWidth = () => track.scrollWidth / 2;
    const nudge = (direction) => {
        paused = true;
        window.clearTimeout(resumeTimer);
        offset += direction * 276;
        const half = halfWidth();
        if (offset > 0) {
            offset -= half;
        }
        if (-offset >= half) {
            offset += half;
        }
        track.style.transform = 'translate3d(' + offset + 'px,0,0)';
        resumeTimer = window.setTimeout(() => { paused = false; }, 1400);
    };
    flow.querySelector('[data-flow-prev]').addEventListener('click', () => nudge(1));
    flow.querySelector('[data-flow-next]').addEventListener('click', () => nudge(-1));
    flow.addEventListener('mouseenter', () => { paused = true; });
    flow.addEventListener('mouseleave', () => { paused = false; });
    flow.addEventListener('focusin', () => { paused = true; });
    flow.addEventListener('focusout', () => { paused = false; });
    const tick = () => {
        if (!paused && !reduced) {
            offset -= 0.55;
            if (-offset >= halfWidth()) {
                offset += halfWidth();
            }
            track.style.transform = 'translate3d(' + offset + 'px,0,0)';
        }
        requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
}
document.querySelectorAll('[data-tab]').forEach((tab) => {
    tab.addEventListener('click', () => {
        document.querySelectorAll('[data-tab]').forEach((item) => item.classList.toggle('is-on', item === tab));
        document.querySelectorAll('[data-panel]').forEach((panel) => panel.classList.toggle('is-on', panel.dataset.panel === tab.dataset.tab));
    });
});
</script>
</div>
@endsection
