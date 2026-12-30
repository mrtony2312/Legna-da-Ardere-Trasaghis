@extends('layouts.baby')

@section('title', 'Pagina iniziale - Legna da Ardere Trasaghis')
@section('meta_description', 'Legna da ardere, pellet e combustibili domestici. Legna da Ardere Trasaghis, Trasaghis (UD), con consegna in Italia.')

@section('content')
@php
    $homeCartCount = (int) ($cartCount ?? collect(session('cart', []))->sum());
    $navCategories = collect($homeRails ?? []);
    $featureCards = [
        ['image' => asset('images/home/cat-legna.webp'), 'badge' => 'st-1', 'kicker' => 'Legna da ardere', 'title' => 'Per camino e stufa', 'text' => 'Legna pronta da bruciare, consegnata in Italia.', 'href' => route('category', 'legna-da-ardere')],
        ['image' => asset('wp-content/uploads/2026/08/slider-934274-43347-44704.jpg'), 'badge' => 'st-2', 'kicker' => 'Pellet di legno', 'title' => 'Pellet su pallet', 'text' => 'Per stufe e caldaie a pellet.', 'href' => route('category', 'pellet-di-legno')],
        ['image' => asset('wp-content/uploads/2026/06/BNA10-Nestro-XL-Red-Hartholz-3erBrikett-schraeg.webp'), 'badge' => 'st-3', 'kicker' => 'Bricchetti', 'title' => 'Combustione lunga', 'text' => 'Bricchetti di legno pressato.', 'href' => route('category', 'bricchetti-di-legno')],
    ];
    $circleCategories = [
        ['slug' => 'legna-da-ardere', 'title' => 'Legna da ardere', 'image' => asset('images/home/cat-legna.webp')],
        ['slug' => 'bricchetti-di-legno', 'title' => 'Bricchetti', 'image' => asset('wp-content/uploads/2026/06/BNA10-Nestro-XL-Red-Hartholz-3erBrikett-schraeg.webp')],
        ['slug' => 'pellet-di-legno', 'title' => 'Pellet', 'image' => asset('wp-content/uploads/2026/08/slider-934274-43347-44704.jpg')],
        ['slug' => 'stufe-a-pellet', 'title' => 'Stufe a pellet', 'image' => asset('wp-content/uploads/2026/05/ID_191098_orig.jpg')],
    ];
    $pairs = collect($homeRails)->flatMap(fn (array $rail) => $rail['products']->take(2))->take(8)->chunk(2);
    $dealProducts = collect($homeRails)->flatMap(fn (array $rail) => $rail['products']->slice(2, 1))->take(4);
    $marquee = ['Consegna gratuita in Italia', 'Legna, bricchetti e pellet', 'Reso entro 14 giorni', 'Bonifico anticipato'];
@endphp

<main id="wrapper">
    <div class="tf-topbar bg-main-23">
        <div class="container-full">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="tf-btn-swiper-main">
                        <div class="text-white fs-18 nav-prev-swiper"><i class="icon icon-ArrowCaretLeft"></i></div>
                        <div dir="ltr" class="swiper tf-swiper swiper-topbar" data-preview="1" data-tablet="1" data-mobile="1" data-space="0" data-touch="false" data-auto="true" data-loop="false" data-speed="800">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="text-adver text-white text-caption">Consegna gratuita in tutta l’Italia, in 2–4 giorni lavorativi</div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="text-adver text-white text-caption">Pagamento con bonifico anticipato · contatto@legnatrasaghis.it</div>
                                </div>
                            </div>
                        </div>
                        <div class="text-white fs-18 nav-next-swiper"><i class="icon icon-ArrowCaretRight"></i></div>
                    </div>
                </div>
                <div class="col-lg-4 d-none d-lg-block">
                    <div class="tf-list justify-content-end">
                        <a href="{{ route('page', 'chi-siamo') }}" class="text-caption text-white link-underline">Chi siamo</a>
                        <a href="{{ route('contact') }}" class="text-caption text-white link-underline">Contattaci</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <header class="tf-header">
        <span class="br-line fake-class bottom-0"></span>
        <div class="header-inner">
            <div class="container-full">
                <div class="header-inner_wrap">
                    <div class="header-left d-flex">
                        <div class="box-btn-open-menu d-flex d-xl-none">
                            <a href="#mobileMenu" data-bs-toggle="offcanvas">
                                <i class="icon icon-OpenMenu fs-24"></i>
                            </a>
                        </div>
                        <a href="{{ route('home') }}" class="logo-site xl-d-none">
                            <img width="1024" height="682" src="{{ asset('images/logo-trasaghis-header.png') }}" alt="Legna da Ardere Trasaghis">
                        </a>
                    </div>
                    <div class="header-center">
                        <a href="{{ route('home') }}" class="logo-site d-xl-none">
                            <img width="1024" height="682" src="{{ asset('images/logo-trasaghis-header.png') }}" alt="Legna da Ardere Trasaghis">
                        </a>
                        <nav class="box-navigation d-none d-xl-block">
                            <ul class="box-nav-menu">
                                @foreach($navCategories as $rail)
                                    <li class="menu-item">
                                        <a href="{{ route('category', $rail['slug']) }}" class="item-link"><span class="text">{{ $rail['title'] }}</span></a>
                                    </li>
                                @endforeach
                                <li class="menu-item"><a href="{{ route('shop') }}" class="item-link"><span class="text">Negozio</span></a></li>
                                <li class="menu-item"><a href="{{ route('contact') }}" class="item-link"><span class="text">Contattaci</span></a></li>
                            </ul>
                        </nav>
                    </div>
                    <div class="header-right">
                        <ul class="nav-icon-list tf-list justify-content-end">
                            <li class="d-none d-xl-flex flex-1 justify-content-end">
                                <form action="{{ route('shop') }}" method="get" class="form-search-header">
                                    <button class="btn-action_submit link" type="submit"><i class="icon icon-Search1"></i></button>
                                    <input type="search" name="s" class="text-extra-small" placeholder="Cerca prodotti" aria-label="Cerca prodotti">
                                </form>
                            </li>
                            <li>
                                <a href="{{ auth()->check() ? route('account') : route('login') }}" class="nav-icon-item link" aria-label="Il mio account"><i class="icon icon-User"></i></a>
                            </li>
                            <li class="d-none d-sm-block">
                                <a href="{{ route('wishlist') }}" class="nav-icon-item link" aria-label="Lista desideri"><i class="icon icon-HearchStroke"></i></a>
                            </li>
                            <li>
                                <a href="{{ route('cart') }}" class="nav-icon-item link {{ $homeCartCount > 0 ? 'has-number' : '' }}" data-cart-link data-cart-flash aria-label="Carrello">
                                    <i class="icon icon-ShoppingBag"></i>
                                    <span class="number-order {{ $homeCartCount > 0 ? '' : 'hidden' }}" data-cart-counter>{{ $homeCartCount }}</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="pt-40">
        <div class="container-full-2">
            <div class="collection-v09 style-v7 mb-15 hover-img">
                <div class="cls-image img-style">
                    <img width="1840" height="631" src="{{ asset('images/home/cat-legna.webp') }}" alt="Pallet di legna da ardere">
                </div>
                <div class="cls-content pst-bot">
                    <div class="content_head">
                        <p class="mini-title text-caption text-white">Legna da Ardere Trasaghis</p>
                        <h1 class="title text-white">Calore per la tua casa</h1>
                        <p class="desc text-white">Legna da ardere, bricchetti, pellet e stufe a pellet. Consegna gratuita in tutta l’Italia, in 2–4 giorni lavorativi.</p>
                    </div>
                    <a href="{{ route('category', 'legna-da-ardere') }}" class="tf-btn btn-green size5 px-large">Scopri la legna</a>
                </div>
            </div>
            <div dir="ltr" class="swiper tf-swiper" data-preview="3" data-tablet="2" data-mobile-sm="1" data-mobile="1" data-space="14" data-pagination="1" data-pagination-sm="1" data-pagination-md="2" data-pagination-lg="3">
                <div class="swiper-wrapper">
                    @foreach($featureCards as $card)
                        <div class="swiper-slide">
                            <div class="collection-v09 style-v8 hover-img">
                                <div class="cls-image img-style">
                                    <img width="604" height="342" src="{{ $card['image'] }}" alt="{{ $card['title'] }}">
                                </div>
                                <div class="cls-content y-center">
                                    <div class="content_head">
                                        <p class="badge-cls {{ $card['badge'] }} text-caption fw-medium text-white">{{ $card['kicker'] }}</p>
                                        <h3 class="title text-white">{{ $card['title'] }}</h3>
                                        <p class="desc text-white">{{ $card['text'] }}</p>
                                    </div>
                                    <a href="{{ $card['href'] }}" class="tf-btn btn-white size2 px-large">Vedi la categoria <i class="icon icon-ArrowRightUp fs-12"></i></a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="sw-dot-default tf-sw-pagination"></div>
            </div>
        </div>
    </div>

    <div class="flat-spacing">
        <div class="container">
            <div class="sect-heading center spacing-bottom-2">
                <h3 class="s-title mb-24">Acquista per categoria</h3>
                <p class="s-desc">Legna, bricchetti, pellet e stufe a pellet per il riscaldamento di casa.</p>
            </div>
            <div dir="ltr" class="swiper tf-swiper" data-preview="4" data-tablet="4" data-mobile-sm="3" data-mobile="2" data-space="16" data-pagination="2" data-pagination-sm="3" data-pagination-md="4" data-pagination-lg="4">
                <div class="swiper-wrapper">
                    @foreach($circleCategories as $category)
                        <div class="swiper-slide">
                            <a href="{{ route('category', $category['slug']) }}" class="category-v02 style-2 hover-img">
                                <div class="cate-image img-style">
                                    <img loading="lazy" width="180" height="180" src="{{ $category['image'] }}" alt="{{ $category['title'] }}">
                                </div>
                                <div class="cate-content">
                                    <p class="cate-name cl-text-main h6 link-underline">{{ $category['title'] }}</p>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
                <div class="sw-line-default tf-sw-pagination"></div>
            </div>
        </div>
    </div>

    <div class="flat-spacing pt-0">
        <div class="container">
            <div class="sect-heading style-2 spacing-bottom-2 align-items-center">
                <h3>Prodotti in evidenza</h3>
                <div class="col-right">
                    <a href="{{ route('shop') }}" class="tf-btn btn-green">Tutti i prodotti</a>
                </div>
            </div>
            <div dir="ltr" class="swiper tf-swiper wrap-sw-over" data-preview="4" data-tablet="3" data-mobile-sm="2" data-mobile="2" data-space="15" data-pagination="2" data-pagination-sm="2" data-pagination-md="3" data-pagination-lg="4">
                <div class="swiper-wrapper">
                    @foreach($pairs as $pair)
                        <div class="swiper-slide">
                            <div class="tf-list vertical gap-xl-48">
                                @foreach($pair as $product)
                                    @include('partials.home-product-card', ['product' => $product])
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="sw-dot-default tf-sw-pagination d-xl-none"></div>
            </div>
        </div>
    </div>

    <div class="themesFlat">
        <div class="container-full-2">
            <div class="banner-v09">
                <div class="bn-image">
                    <img class="w-100" width="1840" height="499" src="{{ asset('images/home/scegliere-legna.jpg') }}" alt="Deposito Legna da Ardere Trasaghis">
                </div>
                <div class="bn-content">
                    <div class="container">
                        <div class="wrap text-center">
                            <div class="d-grid gap-10 mb-20 mb-xl-40">
                                <p class="mini-title text-caption cl-text-main">Trasaghis (UD)</p>
                                <div class="title h2">Preparato in deposito, consegnato in Italia</div>
                                <p class="desc">La preparazione avviene a Trasaghis. La spedizione è gratuita e il tempo indicato è di 2–4 giorni lavorativi.</p>
                            </div>
                            <a href="{{ route('shop') }}" class="tf-btn btn-green size5 px-large-5">Vai al negozio</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="infiniteSlide-text style-5 st5-v2 bg-main-24">
                <div class="infiniteSlide infiniteSlide-wrapper" data-clone="2" data-speed="100">
                    @foreach($marquee as $line)
                        <div class="infiniteSlide-item"><p class="text h5">{{ $line }}</p></div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="flat-spacing">
        <div class="container">
            <div class="sect-heading center spacing-bottom-2">
                <h3 class="s-title mb-24">Dal catalogo</h3>
                <p class="s-desc">Gli stessi prezzi del negozio, IVA inclusa.</p>
            </div>
            <div class="row r5 gy-30">
                <div class="col-lg-6">
                    <div class="banner-countdown-v04 hover-img">
                        <div class="bn-image img-style">
                            <img loading="lazy" width="678" height="950" src="{{ asset('images/home/cat-legna.webp') }}" alt="Pallet di legna da ardere">
                        </div>
                        <div class="bn-content">
                            <div class="head">
                                <p class="mini-title text-caption fw-medium cl-text-main">Consegna gratuita</p>
                                <div class="h1">In tutta l’Italia</div>
                            </div>
                            <a href="{{ route('category', 'legna-da-ardere') }}" class="tf-btn btn-green px-large">Scopri la legna <i class="icon icon-ArrowUpRight"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="grid-layout_product tf-grid-layout tf-col-2">
                        @foreach($dealProducts as $product)
                            @include('partials.home-product-card', ['product' => $product])
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="flat-spacing-2 position-relative">
        <span class="br-line fake-class top-0"></span>
        <div class="container-2">
            <div class="row g-4 text-center">
                <div class="col-6 col-lg-3">
                    <div class="box-icon_V01">
                        <span class="icon"><i class="icon-Package"></i></span>
                        <div class="content">
                            <p class="title h5">Spedizione gratuita</p>
                            <p class="text text-caption cl-text-main">Consegna in tutta l’Italia in 2–4 giorni lavorativi.</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="box-icon_V01">
                        <span class="icon"><i class="icon-Return"></i></span>
                        <div class="content">
                            <p class="title h5">Reso entro 14 giorni</p>
                            <p class="text text-caption cl-text-main">Il reso è a carico del cliente, salvo prodotto danneggiato o difettoso.</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="box-icon_V01">
                        <span class="icon"><i class="icon-Chating"></i></span>
                        <div class="content">
                            <p class="title h5">Assistenza</p>
                            <p class="text text-caption cl-text-main">contatto@legnatrasaghis.it · +39 377 396 6936</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="box-icon_V01">
                        <span class="icon"><i class="icon-Credit"></i></span>
                        <div class="content">
                            <p class="title h5">Bonifico anticipato</p>
                            <p class="text text-caption cl-text-main">L’ordine parte dopo la ricezione del pagamento.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="flat-spacing-2">
        <div class="container">
            <h2 class="h4">Venditore</h2>
            @include('partials.company-identity')
            <p class="text-caption"><a href="{{ route('contact') }}" class="link-underline link-black">Contattaci</a></p>
        </div>
    </div>

    <footer class="tf-footer">
        <span class="br-line fake-class top-0"></span>
        <div class="footer-inner">
            <div class="container">
                <div class="footer-inner_wrap">
                    <div class="ft-infor">
                        <a href="{{ route('home') }}" class="logo-site">
                            <img loading="lazy" width="1024" height="682" src="{{ asset('images/logo-trasaghis-header.png') }}" alt="Legna da Ardere Trasaghis">
                        </a>
                        @include('partials.company-identity')
                    </div>
                    <div class="footer-col-block foot-col-link-1 ms-auto">
                        <p class="footer-heading footer-heading-mobile">Negozio</p>
                        <div class="tf-collapse-content">
                            <ul class="footer-menu-list">
                                <li><a href="{{ route('shop') }}" class="text-caption fw-medium link-black link-underline">Negozio</a></li>
                                @foreach($navCategories as $rail)
                                    <li><a href="{{ route('category', $rail['slug']) }}" class="text-caption fw-medium link-black link-underline">{{ $rail['title'] }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="footer-col-block foot-col-link-2">
                        <p class="footer-heading footer-heading-mobile">Informazioni</p>
                        <div class="tf-collapse-content">
                            <ul class="footer-menu-list">
                                <li><a href="{{ route('page', 'chi-siamo') }}" class="text-caption fw-medium link-black link-underline">Chi siamo</a></li>
                                <li><a href="{{ route('page', 'spedizione-e-consegna') }}" class="text-caption fw-medium link-black link-underline">Spedizione e consegna</a></li>
                                <li><a href="{{ route('page', 'resi-e-rimborsi') }}" class="text-caption fw-medium link-black link-underline">Resi e rimborsi</a></li>
                                <li><a href="{{ route('page', 'metodi-di-pagamento') }}" class="text-caption fw-medium link-black link-underline">Metodi di pagamento</a></li>
                                <li><a href="{{ route('page', 'termini-e-condizioni') }}" class="text-caption fw-medium link-black link-underline">Termini e condizioni</a></li>
                                <li><a href="{{ route('page', 'privacy') }}" class="text-caption fw-medium link-black link-underline">Privacy</a></li>
                                <li><a href="{{ route('page', 'note-legali') }}" class="text-caption fw-medium link-black link-underline">Note legali</a></li>
                                <li><a href="{{ route('contact') }}" class="text-caption fw-medium link-black link-underline">Contattaci</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</main>

<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileMenu" aria-labelledby="mobileMenuLabel">
    <div class="offcanvas-header">
        <h2 class="offcanvas-title h5" id="mobileMenuLabel">Menu</h2>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Chiudi"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="list-unstyled d-grid gap-3">
            @foreach($navCategories as $rail)
                <li><a href="{{ route('category', $rail['slug']) }}">{{ $rail['title'] }}</a></li>
            @endforeach
            <li><a href="{{ route('shop') }}">Negozio</a></li>
            <li><a href="{{ route('contact') }}">Contattaci</a></li>
            <li><a href="{{ route('tracking-order') }}">Traccia ordine</a></li>
        </ul>
    </div>
</div>
@endsection
