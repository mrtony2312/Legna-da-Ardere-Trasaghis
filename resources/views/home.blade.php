@extends('layouts.app')

@section('title', 'Pagina iniziale - Legna da Ardere Trasaghis')
@section('meta_description', 'Legna da ardere, pellet e combustibili domestici. Legna da Ardere Trasaghis, Trasaghis (UD), con consegna in Italia.')
@section('body_class', 'home wp-singular page-template-default page wp-embed-responsive wp-theme-motta wp-child-theme-motta-child theme-motta woocommerce-no-js product-card-layout-4 product-card-mobile-show-atc no-sidebar motta-shape--round site-content-no-top-spacing site-content-no-bottom-spacing motta-navigation-bar-show elementor-default elementor-kit-8')

@section('content')

@php
    $homeCartCount = (int) ($cartCount ?? collect(session('cart', []))->sum());
    $fashionSlides = [
        ['image' => asset('images/hero-legna.jpg'), 'tag' => 'Legna da Ardere Trasaghis', 'title' => 'Calore per la tua casa', 'text' => 'Legna da ardere, bricchetti, pellet e stufe a pellet. Consegna gratuita in tutta l’Italia, in 2–4 giorni lavorativi.', 'href' => route('category', 'legna-da-ardere'), 'label' => 'Scopri la legna'],
        ['image' => asset('wp-content/uploads/2026/08/slider-934274-43347-44704.jpg'), 'tag' => 'Pellet di legno', 'title' => 'Pellet su pallet', 'text' => 'Pellet per stufe e caldaie, consegnati su pallet in tutta l’Italia.', 'href' => route('category', 'pellet-di-legno'), 'label' => 'Vedi i pellet'],
        ['image' => asset('wp-content/uploads/2026/05/ID_191098_orig.jpg'), 'tag' => 'Stufe a pellet', 'title' => 'Stufe a pellet', 'text' => 'Stufe compatte e canalizzabili, con consegna in Italia.', 'href' => route('category', 'stufe-a-pellet'), 'label' => 'Vedi le stufe'],
    ];
    $allProducts = collect($homeRails)->flatMap(fn (array $rail) => $rail['products']->take(2));
    $panels = array_merge(
        [['key' => 'tutti', 'title' => 'Tutti', 'products' => $allProducts]],
        collect($homeRails)->map(fn (array $rail) => [
            'key' => $rail['slug'],
            'title' => $rail['title'],
            'products' => $rail['products'],
        ])->all()
    );
@endphp

<div id="site-content" class="site-content">
<style>
body.home #site-header, body.home #site-footer, body.home .motta-mobile-navigation { display:none !important; }
body.home { background:#fff; overflow-x:hidden; color:#1d2128; }
body.home #site-content { margin:0; padding:0; }
#fx { --ink:#1d2128; --muted:#6d7178; --line:#e6e6e6; font-family:Arial, Helvetica, sans-serif; }
#fx a { color:inherit; }
#fx button { font-family:inherit; }
.fx-top { background:#111; color:#fff; text-align:center; font-size:12px; letter-spacing:.04em; padding:10px 16px; }
.fx-head { background:#fff; border-bottom:1px solid var(--line); }
.fx-head__row { display:grid; grid-template-columns:1fr auto 1fr; align-items:center; gap:16px; max-width:1440px; margin:0 auto; padding:18px 28px 8px; }
.fx-logo img { display:block; width:150px; height:auto; margin:0 auto; }
.fx-icons { display:flex; justify-content:flex-end; align-items:center; gap:18px; }
.fx-icons a { position:relative; display:inline-flex; color:#1d2128; text-decoration:none; }
.fx-icons b { position:absolute; top:-7px; right:-9px; min-width:16px; height:16px; padding:0 4px; border-radius:99px; background:#111; color:#fff; font-size:10px; line-height:16px; text-align:center; }
.fx-nav { display:flex; justify-content:center; gap:28px; max-width:1440px; margin:0 auto; padding:8px 20px 16px; }
.fx-nav a, .fx-drop > span { color:#1d2128; text-decoration:none; font-size:14px; font-weight:500; }
.fx-drop { position:relative; }
.fx-drop__menu { display:none; position:absolute; top:100%; left:0; z-index:5; min-width:220px; padding:8px; background:#fff; border:1px solid var(--line); }
.fx-drop:hover .fx-drop__menu, .fx-drop:focus-within .fx-drop__menu { display:grid; }
.fx-drop__menu a { padding:8px 10px; }
.fx-hero { position:relative; min-height:78vh; display:flex; align-items:center; background:#111 center/cover no-repeat; }
.fx-hero__shade { position:absolute; inset:0; background:linear-gradient(90deg, rgba(0,0,0,.55), rgba(0,0,0,.12) 70%); }
.fx-hero__inner { position:relative; z-index:1; max-width:640px; padding:72px 8vw; color:#fff; }
.fx-hero__tag { margin:0 0 14px; font-size:13px; font-weight:700; letter-spacing:.16em; text-transform:uppercase; }
.fx-hero h1 { margin:0 0 16px; font-family:Georgia, "Times New Roman", serif; font-size:clamp(42px, 6vw, 76px); font-weight:500; line-height:1.02; color:#fff; }
.fx-hero p { margin:0 0 28px; max-width:480px; font-size:16px; line-height:1.6; }
.fx-btn { display:inline-flex; align-items:center; justify-content:center; min-height:48px; padding:0 26px; background:#111; color:#fff !important; text-decoration:none; font-size:13px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; border:0; cursor:pointer; }
.fx-btn--light { background:#fff; color:#111 !important; }
.fx-dots { position:absolute; left:8vw; bottom:28px; z-index:1; display:flex; gap:8px; }
.fx-dots button { width:28px; height:3px; padding:0; border:0; background:rgba(255,255,255,.45); cursor:pointer; }
.fx-dots button.is-on { background:#fff; }
.fx-section { max-width:1440px; margin:0 auto; padding:72px 28px; }
.fx-kicker { margin:0 0 10px; color:#8a8f98; font-size:12px; font-weight:700; letter-spacing:.16em; text-transform:uppercase; text-align:center; }
.fx-section h2, .fx-dark h2, .fx-split h2 { margin:0 0 12px; font-family:Georgia, "Times New Roman", serif; font-size:clamp(32px, 4vw, 48px); font-weight:500; text-align:center; }
.fx-lead { margin:0 auto 28px; max-width:560px; color:var(--muted); text-align:center; line-height:1.6; }
.fx-tabs { display:flex; justify-content:center; flex-wrap:wrap; gap:8px 0; margin:0 0 28px; padding:0; list-style:none; }
.fx-tabs button { background:none; border:0; border-bottom:1px solid transparent; padding:10px 18px; font-size:13px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; cursor:pointer; color:#1d2128; }
.fx-tabs button.is-on { border-bottom-color:#111; }
.fx-tabs span { margin-left:6px; color:#8a8f98; font-weight:500; }
.fx-panel { display:none; }
.fx-panel.is-on { display:block; }
.fx-grid { display:grid; grid-template-columns:repeat(4, minmax(0, 1fr)); gap:16px; }
.fx-card { min-width:0; }
.fx-card__media { position:relative; aspect-ratio:1 / 1.15; background:#f6f6f6; overflow:hidden; }
.fx-card__media > a { display:block; height:100%; }
#fx .fx-card__media img { width:100%; height:100%; object-fit:cover; display:block; }
.fx-card__cart { position:absolute; left:12px; right:12px; bottom:12px; }
#fx .fx-card__cart button { width:100%; min-width:0; height:42px; padding:0 12px; border:0; background:#111; color:#fff; font-size:12px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; cursor:pointer; }
#fx .fx-card__cart button:disabled { background:#b9b9b9; cursor:default; }
.fx-card h3 { margin:12px 0 4px; font-size:15px; font-weight:500; line-height:1.35; }
.fx-card h3 a { text-decoration:none; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
.fx-card .price { font-size:15px; font-weight:600; }
.fx-dark { background:#161616; color:#fff; padding:72px 28px 36px; }
.fx-dark .fx-kicker, .fx-dark .fx-lead { color:rgba(255,255,255,.72); }
.fx-dark h2 { color:#fff; }
.fx-mosaic { max-width:1100px; margin:36px auto 0; display:grid; grid-template-columns:repeat(4, 1fr); gap:18px; align-items:end; }
.fx-mosaic a { display:block; overflow:hidden; background:#222; }
.fx-mosaic img { display:block; width:100%; height:280px; object-fit:cover; }
.fx-mosaic a:nth-child(2) { transform:translateY(-28px); }
.fx-mosaic a:nth-child(3) { transform:translateY(18px); }
.fx-split { display:grid; grid-template-columns:1fr 1fr; gap:48px; align-items:center; max-width:1440px; margin:0 auto; padding:72px 28px; }
.fx-split h2, .fx-split .fx-kicker { text-align:left; }
.fx-split__photo { min-height:520px; background:#eee center/cover no-repeat; }
.fx-lines { margin:24px 0 0; padding:0; list-style:none; }
.fx-lines a { display:grid; grid-template-columns:42px 1fr auto; gap:12px; align-items:center; padding:16px 0; border-top:1px solid var(--line); text-decoration:none; }
.fx-lines li:last-child a { border-bottom:1px solid var(--line); }
.fx-lines b { font-family:Georgia, serif; font-size:20px; font-weight:500; }
.fx-lines strong { display:block; }
.fx-lines span { color:var(--muted); font-size:13px; }
.fx-perks { display:grid; grid-template-columns:repeat(4, 1fr); gap:18px; max-width:1440px; margin:0 auto; padding:28px; }
.fx-perk { display:flex; gap:14px; align-items:flex-start; padding:8px; }
.fx-perk i { flex:none; width:42px; height:42px; border:1px solid var(--line); border-radius:50%; display:flex; align-items:center; justify-content:center; font-style:normal; }
.fx-perk strong { display:block; font-size:16px; font-weight:600; }
.fx-perk span { display:block; color:var(--muted); font-size:13px; line-height:1.4; }
.fx-foot { border-top:1px solid var(--line); padding:40px 28px 24px; }
.fx-foot__grid { max-width:1440px; margin:0 auto; display:grid; grid-template-columns:1.4fr 1fr 1fr; gap:28px; }
.fx-foot h2 { margin:0 0 10px; font-family:Georgia, serif; font-size:28px; font-weight:500; text-align:left; }
.fx-foot p, .fx-foot a { color:#1d2128; text-decoration:none; line-height:1.55; }
.fx-foot ul { margin:0; padding:0; list-style:none; }
.fx-foot li { margin:0 0 6px; }
.fx-foot__bar { max-width:1440px; margin:24px auto 0; padding-top:16px; border-top:1px solid var(--line); font-size:13px; color:var(--muted); }
@media (max-width: 980px) {
  .fx-grid { grid-template-columns:repeat(2, minmax(0, 1fr)); }
  .fx-split, .fx-mosaic, .fx-perks, .fx-foot__grid { grid-template-columns:1fr; }
  .fx-mosaic a, .fx-mosaic a:nth-child(2), .fx-mosaic a:nth-child(3) { transform:none; }
  .fx-split__photo { min-height:320px; }
}
@media (max-width: 680px) {
  .fx-head__row { grid-template-columns:auto 1fr; }
  .fx-logo { grid-column:1 / -1; }
  .fx-nav { justify-content:flex-start; overflow:auto; gap:18px; }
  .fx-hero { min-height:70vh; }
  .fx-grid { grid-template-columns:1fr 1fr; gap:10px; }
}
</style>

<div id="fx">
    <div class="fx-top">Consegna gratuita in tutta l’Italia · Legna, bricchetti, pellet e stufe a pellet · Assistenza telefonica e via e-mail</div>
    <header class="fx-head">
        <div class="fx-head__row">
            <form class="fx-search" method="get" action="{{ route('shop') }}" style="display:flex;gap:8px;align-items:center;">
                <input type="search" name="s" placeholder="Cerca" aria-label="Cerca prodotti" style="height:36px;border:0;border-bottom:1px solid #e6e6e6;outline:0;width:min(220px, 40vw);">
            </form>
            <a class="fx-logo" href="{{ route('home') }}"><img src="{{ asset('images/logo-trasaghis.png') }}" alt="Legna da Ardere Trasaghis"></a>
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
        <nav class="fx-nav" aria-label="Menu principale">
            <a href="{{ route('home') }}">Pagina iniziale</a>
            <a href="{{ route('shop') }}">Tutti i prodotti</a>
            <div class="fx-drop">
                <span>Categorie</span>
                <div class="fx-drop__menu">
                    @foreach($homeRails as $rail)
                        <a href="{{ route('category', $rail['slug']) }}">{{ $rail['title'] }}</a>
                    @endforeach
                </div>
            </div>
            <a href="{{ route('contact') }}">Contattaci</a>
            <a href="{{ route('tracking-order') }}">Traccia ordine</a>
        </nav>
    </header>

    <section class="fx-hero" data-hero style="background-image:url('{{ $fashionSlides[0]['image'] }}')">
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
                <li><button type="button" class="{{ $index === 0 ? 'is-on' : '' }}" data-tab="{{ $panel['key'] }}">{{ $panel['title'] }} <span>{{ $panel['products']->count() }}</span></button></li>
            @endforeach
        </ul>
        @foreach($panels as $index => $panel)
            <div class="fx-panel {{ $index === 0 ? 'is-on' : '' }}" data-panel="{{ $panel['key'] }}">
                <div class="fx-grid">
                    @foreach($panel['products'] as $product)
                        <article class="fx-card">
                            <div class="fx-card__media">
                                <a href="{{ route('product', $product->slug) }}">
                                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">
                                </a>
                                <span class="fx-card__cart">
                                    @if($product->in_stock)
                                        <form action="{{ route('cart.add', $product) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit">Aggiungi al carrello</button>
                                        </form>
                                    @else
                                        <button type="button" disabled>Esaurito</button>
                                    @endif
                                </span>
                            </div>
                            <h3><a href="{{ route('product', $product->slug) }}">{{ $product->name }}</a></h3>
                            <div class="price">{{ number_format($product->price, 2, ',', '.') }} €</div>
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
        <div class="fx-mosaic">
            <a href="{{ route('category', 'legna-da-ardere') }}"><img src="{{ asset('wp-content/uploads/2026/05/pr-kaminholz-birke.jpg') }}" alt="Legna da ardere"></a>
            <a href="{{ route('category', 'bricchetti-di-legno') }}"><img src="{{ asset('wp-content/uploads/2026/06/BNA10-Nestro-XL-Red-Hartholz-3erBrikett-schraeg.webp') }}" alt="Bricchetti di legno"></a>
            <a href="{{ route('category', 'pellet-di-legno') }}"><img src="{{ asset('wp-content/uploads/2026/08/slider-934274-43347-44704.jpg') }}" alt="Pellet di legno"></a>
            <a href="{{ route('category', 'stufe-a-pellet') }}"><img src="{{ asset('wp-content/uploads/2026/05/ID_191098_orig.jpg') }}" alt="Stufe a pellet"></a>
        </div>
    </section>

    <section class="fx-split">
        <div class="fx-split__photo" style="background-image:url('{{ asset('images/hero-legna.jpg') }}')"></div>
        <div>
            <p class="fx-kicker">Come scegliere</p>
            <h2>Un prodotto per ogni stufa</h2>
            <p class="fx-lead" style="margin-left:0;text-align:left;">Legna per il camino, bricchetti per una combustione lunga, pellet su pallet e stufe a pellet.</p>
            <ul class="fx-lines">
                @foreach($homeRails as $index => $rail)
                    <li>
                        <a href="{{ route('category', $rail['slug']) }}">
                            <b>{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</b>
                            <span><strong style="color:#1d2128;font-size:16px;">{{ $rail['title'] }}</strong>{{ $rail['products']->count() }} prodotti in evidenza</span>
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

    <footer class="fx-foot">
        <div class="fx-foot__grid">
            <div>
                <h2>Legna da Ardere Trasaghis</h2>
                <p>LEGNA DA ARDERE TRASAGHIS DI FORGIARINI ALEX E MICHELE SNC<br>Via Armando Diaz, SNC, 33010 Trasaghis (UD)<br>P.IVA e C.F. 03162980308</p>
            </div>
            <div>
                <ul>
                    <li><a href="{{ route('shop') }}">Tutti i prodotti</a></li>
                    <li><a href="{{ route('contact') }}">Contattaci</a></li>
                    <li><a href="{{ route('tracking-order') }}">Traccia ordine</a></li>
                    <li><a href="{{ auth()->check() ? route('account') : route('login') }}">Il mio account</a></li>
                </ul>
            </div>
            <div>
                <ul>
                    <li><a href="{{ url('/termini-e-condizioni') }}">Termini e condizioni</a></li>
                    <li><a href="{{ url('/spedizione-e-consegna') }}">Spedizione e consegna</a></li>
                    <li><a href="{{ url('/resi-e-rimborsi') }}">Resi e rimborsi</a></li>
                    <li><a href="{{ url('/privacy') }}">Privacy</a></li>
                    <li><a href="{{ url('/note-legali') }}">Note legali</a></li>
                </ul>
            </div>
        </div>
        <div class="fx-foot__bar">© {{ date('Y') }} Legna da Ardere Trasaghis</div>
    </footer>
</div>
<script>
const slides = @json($fashionSlides);
const hero = document.querySelector('[data-hero]');
const dots = [...document.querySelectorAll('[data-hero-dot]')];
function showSlide(index) {
    const slide = slides[index];
    hero.style.backgroundImage = "url('" + slide.image + "')";
    hero.querySelector('.fx-hero__tag').textContent = slide.tag;
    hero.querySelector('h1').textContent = slide.title;
    hero.querySelector('[data-hero-text]').textContent = slide.text;
    const link = hero.querySelector('[data-hero-link]');
    link.href = slide.href;
    link.textContent = slide.label;
    dots.forEach((dot, dotIndex) => dot.classList.toggle('is-on', dotIndex === index));
}
dots.forEach((dot) => dot.addEventListener('click', () => showSlide(Number(dot.dataset.heroDot))));
document.querySelectorAll('[data-tab]').forEach((tab) => {
    tab.addEventListener('click', () => {
        document.querySelectorAll('[data-tab]').forEach((item) => item.classList.toggle('is-on', item === tab));
        document.querySelectorAll('[data-panel]').forEach((panel) => panel.classList.toggle('is-on', panel.dataset.panel === tab.dataset.tab));
    });
});
</script>
</div>
@endsection
