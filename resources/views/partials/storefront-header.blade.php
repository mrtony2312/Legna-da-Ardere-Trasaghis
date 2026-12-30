@php
    $navCategories = collect($homeRails ?? [
        ['title' => 'Legna da ardere', 'slug' => 'legna-da-ardere'],
        ['title' => 'Bricchetti di legno', 'slug' => 'bricchetti-di-legno'],
        ['title' => 'Pellet di legno', 'slug' => 'pellet-di-legno'],
        ['title' => 'Stufe a pellet', 'slug' => 'stufe-a-pellet'],
    ]);
    $navCartCount = (int) ($homeCartCount ?? $cartCount ?? collect(session('cart', []))->sum());
    $currentCategory = isset($product) && $product->category ? $product->category->slug : null;
@endphp
<style>
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..700&display=swap');
body.storefront-nav #site-header, body.storefront-nav .motta-mobile-navigation { display:none !important; }
.fx-bar { --line:#EBEBEB; font-family:"DM Sans", Arial, sans-serif; color:#1A1A1A; background:#fff; }
.fx-bar a { color:inherit; text-decoration:none; }
.fx-bar button { font-family:inherit; min-width:0 !important; width:auto; padding:0; background:transparent; border:0; color:inherit; box-shadow:none; }
.fx-top { background:#000; color:#fff; text-align:center; font-size:12px; letter-spacing:.04em; padding:10px 16px; }
.fx-head { background:#fff; border-bottom:1px solid var(--line); position:relative; z-index:20; }
.fx-head__row { position:relative; display:flex; align-items:center; justify-content:space-between; gap:12px; min-height:72px; max-width:1440px; margin:0 auto; padding:8px 28px; }
.fx-logo { position:absolute; left:50%; top:50%; transform:translate(-50%, -50%); z-index:2; }
.fx-logo img { display:block; width:84px; height:auto; }
.fx-iconbtn, .fx-icons a { position:relative; display:inline-flex; align-items:center; justify-content:center; width:40px; height:40px; color:#1A1A1A; text-decoration:none; cursor:pointer; }
.fx-icons { display:flex; justify-content:flex-end; align-items:center; gap:4px; }
.fx-icons b { position:absolute; top:2px; right:0; min-width:16px; height:16px; padding:0 4px; border-radius:99px; background:#000; color:#fff; font-size:10px; line-height:16px; text-align:center; }
.fx-search { display:none; align-items:center; gap:8px; max-width:720px; margin:0 auto 14px; padding:0 28px; }
.fx-search.is-on { display:flex; }
.fx-search input { flex:1; height:44px; border:1px solid var(--line); padding:0 14px; font:inherit; font-size:14px; }
.fx-bar .fx-search button { height:44px; padding:0 18px; background:#1A1A1A; color:#fff; font-size:13px; font-weight:700; letter-spacing:.06em; text-transform:uppercase; cursor:pointer; }
.fx-nav { display:flex; justify-content:center; align-items:center; flex-wrap:wrap; gap:4px 22px; max-width:1440px; margin:0 auto; padding:2px 20px 10px; }
.fx-nav a { color:#1A1A1A; text-decoration:none; font-size:13px; font-weight:500; padding:6px 0; border-bottom:1px solid transparent; }
.fx-nav a:hover, .fx-nav a.is-on { border-bottom-color:#1A1A1A; }
@media (max-width: 680px) {
  body.storefront-nav { padding-bottom:64px; }
  .fx-top { font-size:11px; line-height:1.4; padding:8px 12px; }
  .fx-head__row { min-height:64px; gap:0; padding:6px 12px; }
  .fx-head__row > div:first-child,
  .fx-icons { flex:0 0 44px; width:44px; }
  .fx-icons { justify-content:flex-end; }
  .fx-icons a[aria-label="Il mio account"],
  .fx-icons a[aria-label="Lista desideri"] { display:none; }
  .fx-logo { left:50%; top:50%; transform:translate(-50%, -50%); }
  body.storefront-nav img[src*="logo-trasaghis.png"] { width:52px !important; height:auto !important; }
  body.storefront-nav .fx-logo img, body.home .fx-logo img { width:64px !important; height:auto !important; }
  .fx-iconbtn, .fx-icons a { width:34px; height:34px; }
  .fx-nav { justify-content:flex-start; flex-wrap:nowrap; overflow-x:auto; scrollbar-width:none; gap:16px; padding:2px 12px 8px; }
  .fx-nav::-webkit-scrollbar { display:none; }
  .fx-nav a { white-space:nowrap; font-size:12px; padding:8px 0; }
}
</style>
<div class="fx-bar">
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
                    @if($navCartCount > 0)<b>{{ $navCartCount }}</b>@endif
                </a>
            </div>
        </div>
        <form class="fx-search" data-search method="get" action="{{ route('shop') }}">
            <input type="search" name="s" placeholder="Cerca prodotti" aria-label="Cerca prodotti">
            <button type="submit">Cerca</button>
        </form>
        <nav class="fx-nav" aria-label="Menu principale">
            @foreach($navCategories as $rail)
                <a href="{{ route('category', $rail['slug']) }}" @class(['is-on' => $currentCategory === $rail['slug']])>{{ $rail['title'] }}</a>
            @endforeach
            <a href="{{ route('shop') }}" @class(['is-on' => request()->routeIs('shop')])>Negozio</a>
            <a href="{{ route('contact') }}" @class(['is-on' => request()->routeIs('contact')])>Contattaci</a>
            <a href="{{ route('tracking-order') }}" @class(['is-on' => request()->routeIs('tracking-order')])>Traccia ordine</a>
        </nav>
    </header>
</div>
<script>
document.querySelectorAll('[data-search-open]').forEach((searchOpen) => {
    if (searchOpen.dataset.bound === '1') {
        return;
    }
    searchOpen.dataset.bound = '1';
    const searchForm = searchOpen.closest('.fx-bar')?.querySelector('[data-search]');
    if (!searchForm) {
        return;
    }
    searchOpen.addEventListener('click', () => {
        const open = searchForm.classList.toggle('is-on');
        searchOpen.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) {
            searchForm.querySelector('input').focus();
        }
    });
});
</script>
