@extends('layouts.app')

@section('title', 'Pagina iniziale - Legna da Ardere Trasaghis')
@section('meta_description', 'Legna da ardere, pellet e combustibili domestici. Legna da Ardere Trasaghis, Trasaghis (UD), con consegna in Italia.')
@section('body_class', 'home wp-singular page-template-default page wp-embed-responsive wp-theme-motta wp-child-theme-motta-child theme-motta woocommerce-no-js product-card-layout-4 product-card-mobile-show-atc no-sidebar motta-shape--round site-content-no-top-spacing site-content-no-bottom-spacing motta-navigation-bar-show elementor-default elementor-kit-8')

@section('content')

<div id="site-content" class="site-content">
@php($homeCartCount = (int) ($cartCount ?? collect(session('cart', []))->sum()))
<style>
body.home #site-header, body.home #site-footer { display:none !important; }
body.home { background:#fff; overflow-x:hidden; }
.sbh-chrome { --sbh-green:#6FA33F; --sbh-bar:#3E5C2E; --sbh-orange:#e87722; background:#fff; color:#241C16; }
.sbh-topbar { display:flex; align-items:center; justify-content:space-between; gap:16px; min-height:38px; padding:6px 28px; background:var(--sbh-bar); color:#fff; font-size:13px; }
.sbh-topbar p { margin:0; text-align:center; flex:1; }
.sbh-topbar span { opacity:.7; margin:0 8px; }
.sbh-topbar nav { display:flex; gap:16px; white-space:nowrap; }
.sbh-topbar a { color:#fff; text-decoration:none; }
.sbh-bar { display:flex; flex-wrap:wrap; align-items:center; gap:18px; max-width:1280px; margin:0 auto; padding:16px 20px 8px; }
.sbh-logo img { display:block; width:150px; height:auto; }
.sbh-search { display:flex; align-items:center; flex:1 1 320px; height:48px; border:1px solid #d9d3c8; border-radius:999px; overflow:hidden; background:#fff; }
.sbh-search input { flex:1; border:0; outline:0; padding:0 18px; font-size:15px; background:transparent; }
.sbh-search button { flex:0 0 42px; width:42px; min-width:42px; height:42px; margin-right:3px; padding:0; border:0; border-radius:50%; background:var(--sbh-green); color:#fff; cursor:pointer; }
.sbh-account, .sbh-cart { display:inline-flex; align-items:center; gap:8px; height:46px; padding:0 18px; border-radius:999px; text-decoration:none; font-weight:700; white-space:nowrap; }
.sbh-account { border:1px solid #d7d1c6; color:#1c1c1c; background:#fff; }
.sbh-cart { background:var(--sbh-green); color:#fff; }
.sbh-cart b { display:inline-flex; min-width:20px; height:20px; padding:0 6px; border-radius:999px; background:#fff; color:var(--sbh-green); align-items:center; justify-content:center; font-size:12px; }
.sbh-nav { display:flex; align-items:center; justify-content:center; gap:28px; max-width:1280px; margin:0 auto; padding:6px 20px 16px; position:relative; }
.sbh-nav nav { display:flex; align-items:center; gap:26px; }
.sbh-nav a, .sbh-drop > span { color:#1c1c1c; text-decoration:none; font-weight:600; font-size:15px; }
.sbh-drop { position:relative; }
.sbh-drop > span { cursor:default; }
.sbh-drop__menu { display:none; position:absolute; top:100%; left:0; z-index:20; min-width:220px; padding:8px; border:1px solid #eee; border-radius:12px; background:#fff; box-shadow:0 10px 30px rgba(0,0,0,.08); }
.sbh-drop:hover .sbh-drop__menu, .sbh-drop:focus-within .sbh-drop__menu { display:grid; }
.sbh-drop__menu a { padding:8px 10px; border-radius:8px; }
.sbh-drop__menu a:hover { background:#f6f1e7; }
.sbh-track { margin-left:auto; display:inline-flex; align-items:center; height:40px; padding:0 16px; border-radius:999px; background:var(--sbh-orange); color:#fff !important; font-weight:700; text-decoration:none; }
.sbh-burger { display:none; }
.sbh-home { --sbh-green:#6FA33F; --sbh-green-dark:#3E5C2E; --sbh-cream:#FBF7F1; --sbh-ink:#241C16; margin:0 auto 48px; max-width:1280px; padding:0 16px; }
.sbh-more { display:flex; justify-content:center; margin:-8px 0 28px; }
.sbh-more a { display:inline-flex; align-items:center; height:44px; padding:0 18px; border:1px solid #E4D6C5; border-radius:999px; color:#241C16; text-decoration:none; font-weight:700; }
.sbh-rails { width:100vw; margin:8px calc(50% - 50vw) 28px; padding:36px max(16px, calc(50vw - 640px)) 8px; background:#FBF7F1; box-sizing:border-box; }
.sbh-block { margin:0 0 36px; }
.sbh-block__head { display:flex; justify-content:space-between; align-items:flex-end; gap:16px; margin:0 0 18px; }
.sbh-block__head p { margin:0 0 6px; color:#7A4423; font-size:12.5px; letter-spacing:.8px; text-transform:uppercase; font-weight:700; }
.sbh-block__head h2 { margin:0; font-family:Georgia, "Times New Roman", serif; font-size:30px; font-weight:500; line-height:1.2; }
.sbh-block__tools { display:flex; align-items:center; gap:16px; flex:none; }
.sbh-block__tools a { color:#7A4423; font-size:14.5px; font-weight:700; text-decoration:none; white-space:nowrap; }
#sbh-home button.sbh-arrow { width:40px !important; min-width:40px !important; max-width:40px !important; height:40px !important; padding:0 !important; border:1px solid #D9C8B2 !important; border-radius:50% !important; background:#fff !important; color:#7A4423 !important; display:inline-flex !important; align-items:center; justify-content:center; cursor:pointer; line-height:0; }
#sbh-home button.sbh-arrow svg { width:18px; height:18px; display:block; }
.sbh-rail { display:flex; gap:18px; overflow-x:auto; scroll-snap-type:x mandatory; scrollbar-width:none; padding-bottom:4px; }
.sbh-rail::-webkit-scrollbar { display:none; }
.sbh-card { flex:0 0 calc((100% - 54px) / 4); scroll-snap-align:start; display:flex; flex-direction:column; min-width:0; border:1px solid #E4D6C5; border-radius:14px; background:#fff; overflow:hidden; }
.sbh-card__media { display:block; aspect-ratio:1 / 1; background:#FBF7F1; overflow:hidden; }
#sbh-home .sbh-card__media img { display:block; width:100% !important; height:100% !important; max-width:none; object-fit:cover; }
.sbh-card__body { display:flex; flex-direction:column; flex:1 1 auto; padding:14px 16px 16px; }
#sbh-home .sbh-card h3 { margin:0 0 10px; min-height:0; font-size:16px; line-height:1.3; font-weight:650; }
#sbh-home .sbh-card h3 a { color:#241C16; text-decoration:none; display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden; }
.sbh-card .price { margin:0 0 8px; color:#3E5C2E; font-weight:700; font-size:19px; }
.sbh-card .ship { display:flex; align-items:flex-start; gap:7px; margin:0 0 14px; color:#4E463D; font-size:12.5px; line-height:1.4; }
.sbh-card .ship svg { flex:none; width:16px; height:16px; margin-top:1px; color:#7A4423; }
.sbh-card form, .sbh-card .sbh-sold { margin-top:auto; }
#sbh-home .sbh-card button { width:100% !important; min-width:0 !important; height:auto !important; padding:12px 14px !important; border:0 !important; border-radius:999px !important; background:#6FA33F !important; color:#fff !important; font-size:14.5px; font-weight:700; cursor:pointer; }
#sbh-home .sbh-card button:disabled { background:#cfc8be !important; cursor:default; }
.sbh-advice { display:grid; grid-template-columns:1.3fr .7fr; gap:22px; align-items:center; margin:10px 0 28px; padding:28px; border-radius:18px; background:#FBF7F1; }
.sbh-advice p { margin:8px 0 16px; color:#4E463D; }
.sbh-advice h2 { margin:6px 0 0; font-family:Georgia, "Times New Roman", serif; font-size:32px; font-weight:500; }
.sbh-advice ul { margin:0; padding:0; list-style:none; }
.sbh-advice li { margin:0 0 12px; }
.sbh-advice li strong { display:block; }
.sbh-advice li span { color:#4E463D; font-size:14px; }
.sbh-foot { background:#3E5C2E; color:#FBF7F1; }
.sbh-foot__inner { max-width:1280px; margin:0 auto; padding:36px 20px 18px; display:grid; grid-template-columns:1.3fr 1fr 1fr; gap:28px; }
.sbh-foot h2, .sbh-foot h3 { margin:0 0 10px; font-family:Georgia, "Times New Roman", serif; font-weight:500; color:#fff; }
.sbh-foot a { color:#fff; text-decoration:none; }
.sbh-foot li { margin:0 0 6px; }
.sbh-foot ul { margin:0; padding:0; list-style:none; }
.sbh-foot p { margin:0 0 8px; line-height:1.45; }
.sbh-foot__bar { max-width:1280px; margin:0 auto; padding:12px 20px 18px; border-top:1px solid rgba(255,255,255,.2); font-size:13px; }
.sbh-frame { border:3px solid var(--sbh-green); background:#fff; }
.sbh-hero { position:relative; min-height:620px; display:flex; align-items:center; background:#1c140e center/cover no-repeat; }
.sbh-hero__shade { position:absolute; inset:0; background:linear-gradient(90deg, rgba(18,14,8,.72) 0%, rgba(18,14,8,.38) 55%, rgba(18,14,8,.18) 100%); }
.sbh-hero__inner { position:relative; z-index:1; max-width:640px; padding:64px 48px; color:#fff; }
.sbh-hero__eyebrow { display:inline-block; margin:0 0 16px; padding:6px 12px; border-radius:999px; background:rgba(255,255,255,.16); font-size:12px; letter-spacing:.12em; text-transform:uppercase; }
.sbh-hero h1 { margin:0 0 14px; font-family:Georgia, "Times New Roman", serif; font-size:58px; line-height:1.05; font-weight:500; color:#fff; }
.sbh-hero p { margin:0 0 26px; font-size:18px; line-height:1.45; color:#f4f1ea; }
.sbh-hero__actions { display:flex; flex-wrap:wrap; gap:12px; }
.sbh-btn { display:inline-flex; align-items:center; justify-content:center; min-height:46px; padding:0 22px; border-radius:999px; font-weight:700; text-decoration:none; }
.sbh-btn--solid { background:var(--sbh-green); color:#fff; }
.sbh-btn--ghost { border:1px solid #fff; color:#fff; background:transparent; }
.sbh-cats { display:grid; grid-template-columns:repeat(4, 1fr); gap:8px; padding:8px; background:#fff; }
.sbh-cat { position:relative; display:block; min-height:340px; overflow:hidden; color:#fff; text-decoration:none; background:#243024 center/cover no-repeat; }
.sbh-cat::after { content:""; position:absolute; inset:0; background:linear-gradient(180deg, rgba(0,0,0,.05) 20%, rgba(0,0,0,.72) 100%); }
.sbh-cat__body { position:absolute; z-index:1; left:0; right:0; bottom:0; padding:22px 16px 20px; text-align:center; }
.sbh-cat h2 { margin:0 0 6px; color:#fff; font-family:Georgia, "Times New Roman", serif; font-size:28px; font-weight:500; }
.sbh-cat p { margin:0 0 14px; color:#f3f3f3; font-size:14px; }
.sbh-cat .sbh-btn { background:var(--sbh-green); color:#fff; font-size:14px; }
.sbh-showcase { display:grid; grid-template-columns:repeat(4, 1fr); gap:16px; margin:8px 0 42px; }
.sbh-showcase a { display:block; overflow:hidden; border:1px solid #eee; border-radius:18px; background:#fff; color:#1c1c1c; text-decoration:none; }
.sbh-showcase img { display:block; width:100%; height:180px; object-fit:cover; }
.sbh-showcase div { padding:14px 16px 16px; }
.sbh-showcase strong { display:block; margin-bottom:4px; font-size:18px; }
.sbh-showcase span { display:block; color:#6b6560; font-size:14px; }
.sbh-showcase em { display:inline-block; margin-top:10px; color:#8a5a24; font-style:normal; font-weight:700; }
.sbh-values { display:grid; grid-template-columns:repeat(3, 1fr); gap:18px; margin:28px 0 10px; }
.sbh-values article { padding:22px; border-radius:18px; background:var(--sbh-cream); }
.sbh-values h3 { margin:0 0 8px; font-family:Georgia, "Times New Roman", serif; font-size:24px; font-weight:500; }
.sbh-values p { margin:0; color:#5c584f; line-height:1.45; }
.sbh-perks { display:grid; grid-template-columns:repeat(4, 1fr); gap:12px; margin:18px 0 36px; padding:16px; background:var(--sbh-cream); }
.sbh-perk { display:flex; gap:12px; align-items:flex-start; padding:14px 12px; border-radius:16px; background:#fff; }
.sbh-perk strong { display:block; color:var(--sbh-ink); font-size:15px; }
.sbh-perk span { display:block; color:#5c584f; font-size:13px; line-height:1.35; }
.sbh-perk i { flex:0 0 36px; width:36px; height:36px; border-radius:50%; background:#eef6ee; color:var(--sbh-green-dark); display:flex; align-items:center; justify-content:center; font-style:normal; font-weight:700; }
.sbh-intro { text-align:center; margin:10px 0 28px; }
.sbh-intro__kicker { margin:0; color:var(--sbh-green); font-size:12px; letter-spacing:.16em; text-transform:uppercase; font-weight:700; }
.sbh-intro h2 { margin:8px 0; font-family:Georgia, "Times New Roman", serif; font-size:40px; font-weight:500; color:var(--sbh-ink); }
.sbh-intro p { margin:0; color:#5c584f; }
.sbh-home .motta-heading { font-family:Georgia, "Times New Roman", serif; font-size:32px; font-weight:500; }
@media (max-width: 900px) {
  .sbh-topbar p { display:none; }
  .sbh-search { flex-basis:100%; order:4; }
  .sbh-nav { justify-content:flex-start; overflow:auto; }
  .sbh-hero { min-height:460px; }
  .sbh-hero__inner { padding:40px 22px; }
  .sbh-hero h1 { font-size:40px; }
  .sbh-cats, .sbh-showcase { grid-template-columns:1fr 1fr; }
  .sbh-card { flex-basis:calc((100% - 36px) / 3); }
  .sbh-perks, .sbh-values, .sbh-advice, .sbh-foot__inner { grid-template-columns:1fr; }
}
@media (max-width: 640px) {
  .sbh-account span { display:none; }
  .sbh-cats, .sbh-perks, .sbh-showcase, .sbh-values { grid-template-columns:1fr; }
  .sbh-rails { padding-left:14px; padding-right:14px; }
  .sbh-card { flex-basis:78%; }
  .sbh-block__tools a { display:none; }
  .sbh-cat { min-height:260px; }
}
</style>
<header class="sbh-chrome">
    <div class="sbh-topbar">
        <p>Consegna gratuita in tutta l’Italia <span>|</span> Legna, pellet, bricchetti e stufe a pellet <span>|</span> Assistenza telefonica e via e-mail</p>
        <nav>
            <a href="{{ route('contact') }}">Contattaci</a>
            <a href="{{ auth()->check() ? route('account') : route('login') }}">Il mio account</a>
        </nav>
    </div>
    <div class="sbh-bar">
        <a class="sbh-logo" href="{{ route('home') }}"><img src="{{ asset('images/logo-trasaghis.png') }}" alt="Legna da Ardere Trasaghis"></a>
        <form class="sbh-search" method="get" action="{{ route('shop') }}">
            <input type="search" name="s" placeholder="Cerca legna, pellet, bricchetti e stufe…" aria-label="Cerca prodotti">
            <button type="submit" aria-label="Cerca">
                <svg width="18" height="18" viewBox="0 0 32 32" aria-hidden="true"><path fill="currentColor" d="M28.8 26.544l-5.44-5.44c1.392-1.872 2.24-4.192 2.24-6.704 0-6.176-5.024-11.2-11.2-11.2s-11.2 5.024-11.2 11.2 5.024 11.2 11.2 11.2c2.512 0 4.832-0.848 6.688-2.24l5.44 5.44 2.272-2.256zM6.4 14.4c0-4.416 3.584-8 8-8s8 3.584 8 8-3.584 8-8 8-8-3.584-8-8z"></path></svg>
            </button>
        </form>
        <a class="sbh-account" href="{{ auth()->check() ? route('account') : route('login') }}">
            <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4zm0 2c-3.3 0-8 1.7-8 5v1h16v-1c0-3.3-4.7-5-8-5z"></path></svg>
            <span>Il mio account</span>
        </a>
        <a class="sbh-cart" href="{{ route('cart') }}">
            <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M7 18a2 2 0 1 0 2 2 2 2 0 0 0-2-2zm10 0a2 2 0 1 0 2 2 2 2 0 0 0-2-2zM7.2 14h9.9a1 1 0 0 0 1-.8l1.6-7.2H6.2L5.7 4H3V2h3.4l.6 2h14.2l-2.2 10H7.2z"></path></svg>
            Carrello
            @if($homeCartCount > 0)<b>{{ $homeCartCount }}</b>@endif
        </a>
    </div>
    <div class="sbh-nav">
        <nav aria-label="Menu principale">
            <a href="{{ route('home') }}">Pagina iniziale</a>
            <a href="{{ route('shop') }}">Tutti i prodotti</a>
            <div class="sbh-drop">
                <span>Categorie ▾</span>
                <div class="sbh-drop__menu">
                    <a href="{{ route('category', 'legna-da-ardere') }}">Legna da ardere</a>
                    <a href="{{ route('category', 'bricchetti-di-legno') }}">Bricchetti di legno</a>
                    <a href="{{ route('category', 'pellet-di-legno') }}">Pellet di legno</a>
                    <a href="{{ route('category', 'stufe-a-pellet') }}">Stufe a pellet</a>
                </div>
            </div>
            <div class="sbh-drop">
                <span>Condizioni ▾</span>
                <div class="sbh-drop__menu">
                    <a href="{{ url('/termini-e-condizioni') }}">Termini e condizioni</a>
                    <a href="{{ url('/spedizione-e-consegna') }}">Spedizione e consegna</a>
                    <a href="{{ url('/resi-e-rimborsi') }}">Resi e rimborsi</a>
                    <a href="{{ url('/metodi-di-pagamento') }}">Metodi di pagamento</a>
                    <a href="{{ url('/privacy') }}">Privacy</a>
                    <a href="{{ url('/note-legali') }}">Note legali</a>
                </div>
            </div>
            <a href="{{ route('contact') }}">Contattaci</a>
        </nav>
        <a class="sbh-track" href="{{ route('tracking-order') }}">Traccia ordine</a>
    </div>
</header>
<div class="sbh-home" id="sbh-home">
    <div class="sbh-frame">
        <section class="sbh-hero" style="background-image:url('{{ asset('images/hero-legna.jpg') }}')">
            <div class="sbh-hero__shade"></div>
            <div class="sbh-hero__inner">
                <p class="sbh-hero__eyebrow">Legna da Ardere Trasaghis</p>
                <h1>Calore per la tua casa</h1>
                <p>Legna da ardere, pellet, bricchetti e stufe a pellet. Consegna gratuita in tutta l’Italia, in 2–4 giorni lavorativi.</p>
                <div class="sbh-hero__actions">
                    <a class="sbh-btn sbh-btn--solid" href="{{ route('category', 'legna-da-ardere') }}">Scopri i combustibili</a>
                    <a class="sbh-btn sbh-btn--ghost" href="{{ route('shop') }}">Tutti i prodotti</a>
                </div>
            </div>
        </section>
        <section class="sbh-cats" aria-label="Categorie">
            <a class="sbh-cat" href="{{ route('category', 'legna-da-ardere') }}" style="background-image:url('{{ asset('wp-content/uploads/2026/05/pr-kaminholz-birke.jpg') }}')">
                <span class="sbh-cat__body">
                    <h2>Legna da ardere</h2>
                    <p>Legna selezionata per stufe e camini</p>
                    <span class="sbh-btn">Scopri →</span>
                </span>
            </a>
            <a class="sbh-cat" href="{{ route('category', 'bricchetti-di-legno') }}" style="background-image:url('{{ asset('wp-content/uploads/2026/06/BNA10-Nestro-XL-Red-Hartholz-3erBrikett-schraeg.webp') }}')">
                <span class="sbh-cat__body">
                    <h2>Bricchetti di legno</h2>
                    <p>Calore regolare e combustione lunga</p>
                    <span class="sbh-btn">Scopri →</span>
                </span>
            </a>
            <a class="sbh-cat" href="{{ route('category', 'pellet-di-legno') }}" style="background-image:url('{{ asset('wp-content/uploads/2026/08/slider-934274-43347-44704.jpg') }}')">
                <span class="sbh-cat__body">
                    <h2>Pellet di legno</h2>
                    <p>Su pallet, per un riscaldamento pratico</p>
                    <span class="sbh-btn">Scopri →</span>
                </span>
            </a>
            <a class="sbh-cat" href="{{ route('category', 'stufe-a-pellet') }}" style="background-image:url('{{ asset('wp-content/uploads/2026/05/ID_191098_orig.jpg') }}')">
                <span class="sbh-cat__body">
                    <h2>Stufe a pellet</h2>
                    <p>Calore costante per la casa</p>
                    <span class="sbh-btn">Scopri →</span>
                </span>
            </a>
        </section>
    </div>
    <section class="sbh-perks" aria-label="Vantaggi">
        <div class="sbh-perk"><i>€</i><div><strong>Bonifico anticipato</strong><span>L’ordine parte dopo la ricezione del pagamento</span></div></div>
        <div class="sbh-perk"><i>→</i><div><strong>Spedizione gratuita in tutta l’Italia</strong><span>Consegna in 2–4 giorni lavorativi</span></div></div>
        <div class="sbh-perk"><i>14</i><div><strong>Reso entro 14 giorni</strong><span>Il reso è a carico del cliente</span></div></div>
        <div class="sbh-perk"><i>@</i><div><strong>Assistenza telefonica e via e-mail</strong><span>contatto@legnatrasaghis.it</span></div></div>
    </section>
    <div class="sbh-intro">
        <p class="sbh-intro__kicker">Le nostre categorie</p>
        <h2>Combustibili e stufe a pellet</h2>
        <p>Scegli il prodotto adatto per il riscaldamento di casa.</p>
    </div>
    <section class="sbh-showcase" aria-label="Le nostre categorie">
        <a href="{{ route('category', 'legna-da-ardere') }}">
            <img src="{{ asset('wp-content/uploads/2026/05/pr-kaminholz-birke.jpg') }}" alt="Legna da ardere">
            <div><strong>Legna da ardere</strong><span>Legna selezionata per stufe e camini</span><em>Vedi →</em></div>
        </a>
        <a href="{{ route('category', 'bricchetti-di-legno') }}">
            <img src="{{ asset('wp-content/uploads/2026/06/BNA10-Nestro-XL-Red-Hartholz-3erBrikett-schraeg.webp') }}" alt="Bricchetti di legno">
            <div><strong>Bricchetti di legno</strong><span>Calore regolare e combustione lunga</span><em>Vedi →</em></div>
        </a>
        <a href="{{ route('category', 'pellet-di-legno') }}">
            <img src="{{ asset('wp-content/uploads/2026/08/slider-934274-43347-44704.jpg') }}" alt="Pellet di legno">
            <div><strong>Pellet di legno</strong><span>Su pallet, per un riscaldamento pratico</span><em>Vedi →</em></div>
        </a>
        <a href="{{ route('category', 'stufe-a-pellet') }}">
            <img src="{{ asset('wp-content/uploads/2026/05/ID_191098_orig.jpg') }}" alt="Stufe a pellet">
            <div><strong>Stufe a pellet</strong><span>Calore costante per la casa</span><em>Vedi →</em></div>
        </a>
    </section>
<div class="sbh-more"><a href="{{ route('shop') }}">Tutti i prodotti</a></div>
<div class="sbh-rails">
@foreach($homeRails as $rail)
<section class="sbh-block" data-rail aria-label="{{ $rail['title'] }}">
    <div class="sbh-block__head">
        <div>
            <p>Calore per la tua casa</p>
            <h2>{{ $rail['title'] }}</h2>
        </div>
        <div class="sbh-block__tools">
            <a href="{{ route('category', $rail['slug']) }}">Vedi tutto →</a>
            <button class="sbh-arrow" type="button" data-rail-dir="-1" aria-label="Prodotti precedenti"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
            <button class="sbh-arrow" type="button" data-rail-dir="1" aria-label="Prodotti successivi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
        </div>
    </div>
    <div class="sbh-rail">
        @foreach($rail['products'] as $product)
        <article class="sbh-card">
            <a class="sbh-card__media" href="{{ route('product', $product->slug) }}"><img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}"></a>
            <div class="sbh-card__body">
                <h3><a href="{{ route('product', $product->slug) }}">{{ $product->name }}</a></h3>
                <div class="price">{{ number_format($product->price, 2, ',', '.') }} €</div>
                <p class="ship"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1" y="7" width="13" height="9"/><path d="M14 10h4l3 3v3h-7z"/><circle cx="6" cy="18" r="1.6"/><circle cx="17.5" cy="18" r="1.6"/></svg><span>Spedizione gratuita · consegna in 2–4 giorni</span></p>
                @if($product->in_stock)
                <form action="{{ route('cart.add', $product) }}" method="POST">
                    @csrf
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit">Aggiungi al carrello</button>
                </form>
                @else
                <button class="sbh-sold" type="button" disabled>Esaurito</button>
                @endif
            </div>
        </article>
        @endforeach
    </div>
</section>
@endforeach
</div>
<script>
document.querySelectorAll('[data-rail]').forEach((block) => {
    const rail = block.querySelector('.sbh-rail');
    block.querySelectorAll('[data-rail-dir]').forEach((button) => {
        button.addEventListener('click', () => {
            const card = rail.querySelector('.sbh-card');
            const step = card ? card.getBoundingClientRect().width + 18 : 280;
            rail.scrollBy({ left: Number(button.dataset.railDir) * step, behavior: 'smooth' });
        });
    });
});
</script>
<section class="sbh-advice" aria-label="Consulenza">
    <div>
        <p class="sbh-intro__kicker">Consulenza</p>
        <h2>Non sai quale prodotto fa per te?</h2>
        <p>Chiamaci o scrivi a contatto@legnatrasaghis.it: ti aiutiamo a scegliere la legna, i bricchetti, il pellet o la stufa.</p>
        <a class="sbh-btn sbh-btn--solid" href="{{ route('contact') }}">Scrivici</a>
    </div>
    <ul>
        <li><strong>Consegna in Italia</strong><span>Spedizione gratuita in tutta l’Italia, in 2–4 giorni lavorativi.</span></li>
        <li><strong>Ampia scelta</strong><span>Legna da ardere, bricchetti, pellet e stufe a pellet.</span></li>
        <li><strong>Pagamento chiaro</strong><span>Bonifico anticipato, con informazioni trasparenti prima dell’invio.</span></li>
    </ul>
</section>
</div>
</div>
<footer class="sbh-foot">
    <div class="sbh-foot__inner">
        <div>
            <h2>Legna da Ardere Trasaghis</h2>
            <p>LEGNA DA ARDERE TRASAGHIS DI FORGIARINI ALEX E MICHELE SNC<br>Via Armando Diaz, SNC, 33010 Trasaghis (UD)<br>P.IVA e C.F. 03162980308</p>
            <p><a href="tel:+393471566134">+39 347 156 6134</a><br><a href="tel:+393332320916">+39 333 232 0916</a><br><a href="mailto:contatto@legnatrasaghis.it">contatto@legnatrasaghis.it</a></p>
        </div>
        <div>
            <h3>Informazioni</h3>
            <ul>
                <li><a href="{{ url('/chi-siamo') }}">Chi siamo</a></li>
                <li><a href="{{ route('shop') }}">Tutti i prodotti</a></li>
                <li><a href="{{ route('contact') }}">Contattaci</a></li>
                <li><a href="{{ route('tracking-order') }}">Traccia ordine</a></li>
                <li><a href="{{ auth()->check() ? route('account') : route('login') }}">Il mio account</a></li>
            </ul>
        </div>
        <div>
            <h3>Condizioni</h3>
            <ul>
                <li><a href="{{ url('/termini-e-condizioni') }}">Termini e condizioni</a></li>
                <li><a href="{{ url('/spedizione-e-consegna') }}">Spedizione e consegna</a></li>
                <li><a href="{{ url('/resi-e-rimborsi') }}">Resi e rimborsi</a></li>
                <li><a href="{{ url('/metodi-di-pagamento') }}">Metodi di pagamento</a></li>
                <li><a href="{{ url('/privacy') }}">Privacy</a></li>
                <li><a href="{{ url('/note-legali') }}">Note legali</a></li>
            </ul>
        </div>
    </div>
    <div class="sbh-foot__bar">© {{ date('Y') }} Legna da Ardere Trasaghis</div>
</footer>
</div><!-- #content -->

@endsection
