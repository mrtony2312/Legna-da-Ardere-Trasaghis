<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Legna da Ardere Trasaghis')</title>
    <meta name="description" content="@yield('meta_description', 'Legna da ardere, bricchetti, pellet e stufe a pellet. Consegna in Italia.')">
    <link rel="canonical" href="{{ url()->current() }}">
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "Organization",
        "name": "{{ config('company.trade_name') }}",
        "legalName": "{{ config('company.legal_name') }}",
        "url": "{{ url('/') }}",
        "telephone": "+39 377 396 6936",
        "email": "{{ config('company.email') }}",
        "vatID": "{{ config('company.vat_eu') }}",
        "taxID": "{{ config('company.vat') }}",
        "address": {
            "@@type": "PostalAddress",
            "streetAddress": "{{ config('company.street') }}",
            "postalCode": "{{ config('company.postal_code') }}",
            "addressLocality": "{{ config('company.city') }}",
            "addressRegion": "{{ config('company.province') }}",
            "addressCountry": "IT"
        }
    }
    </script>
    <link rel="stylesheet" href="{{ asset('omniva/assets/fonts/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('omniva/assets/icon/icomoon/style.css') }}">
    <link rel="stylesheet" href="{{ asset('omniva/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('omniva/assets/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('omniva/assets/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('omniva/assets/css/styles.css') }}">
    <style>
        .card-product_wrapper img.img-product { object-fit: contain; background: #fff; padding: 8%; }
        .product-action_bot form { width: 100%; }
        .product-action_bot button.btn-action_choose { border: 0; cursor: pointer; }
        .category-v02.style-2 .cate-image img { width: 78%; height: 78%; object-fit: contain; }
        .tf-topbar .tf-btn-swiper-main { display: flex; align-items: center; width: 100%; min-width: 0; }
        .tf-topbar .swiper-topbar { flex: 1; min-width: 0; width: auto; overflow: hidden; }
        .tf-topbar .swiper-slide { width: 100% !important; }
        .tf-topbar .text-adver { white-space: normal; text-align: center; line-height: 1.35; }
        .tf-header .logo-site,
        .tf-footer .logo-site {
            display: flex;
            align-items: center;
            max-width: none !important;
            width: auto !important;
            height: auto !important;
            aspect-ratio: auto !important;
        }
        .tf-header .logo-site img {
            width: auto !important;
            max-width: none !important;
            height: 96px;
            object-fit: contain;
        }
        .tf-footer .logo-site img {
            width: auto !important;
            max-width: none !important;
            height: 128px;
            object-fit: contain;
        }
        @media (max-width: 1199px) {
            .tf-header .logo-site img { height: 72px; }
        }
        .ph-whatsapp-button { position: fixed; right: 18px; bottom: 18px; z-index: 40; width: 56px; height: 56px; border-radius: 50%; background: #25d366; color: #fff; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 20px rgba(0,0,0,.18); }
        .ph-whatsapp-button svg { width: 30px; height: 30px; }
        .hidden { display: none !important; }
        @keyframes cart-badge-flash {
            0%, 100% { background-color: #BA1717; transform: scale(1); box-shadow: 0 0 0 0 rgba(186, 23, 23, 0.55); }
            50% { background-color: #ff3b3b; transform: scale(1.3); box-shadow: 0 0 0 8px rgba(186, 23, 23, 0); }
        }
        @keyframes cart-icon-color-flash {
            0%, 100% { color: inherit; }
            50% { color: #BA1717; }
        }
        .toolbar-count.cart-counter--flash,
        .number-order.cart-counter--flash { animation: cart-badge-flash 0.35s ease-in-out 3; }
        [data-cart-flash].cart-counter--flash { animation: cart-icon-color-flash 0.35s ease-in-out 3; }
        @media (max-width: 1199px) {
            body { padding-bottom: 72px; }
            .ph-whatsapp-button { bottom: 88px; }
        }
    </style>
    @stack('head')
</head>
<body>
    @yield('content')
    @include('partials.home-bottom-cart')
    @include('partials.whatsapp-button')
    <div id="toast-container" style="position:fixed;top:16px;right:16px;z-index:9999;display:flex;flex-direction:column;gap:8px;pointer-events:none;"></div>
    <script>
        window.isAuthenticated = @json(auth()->check());
        window.checkoutUrl = @json(route('checkout'));
    </script>
    <script src="{{ asset('js/site.js') }}?ver=10"></script>
    <script src="{{ asset('omniva/assets/js/plugin/jquery.min.js') }}"></script>
    <script src="{{ asset('omniva/assets/js/plugin/bootstrap.min.js') }}"></script>
    <script src="{{ asset('omniva/assets/js/plugin/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('omniva/assets/js/plugin/bootstrap-select.min.js') }}"></script>
    <script src="{{ asset('omniva/assets/js/plugin/count-down.js') }}"></script>
    <script src="{{ asset('omniva/assets/js/plugin/infinityslide.js') }}"></script>
    <script src="{{ asset('omniva/assets/js/plugin/wow.min.js') }}"></script>
    <script src="{{ asset('omniva/assets/js/carousel.js') }}"></script>
    <script src="{{ asset('omniva/assets/js/main.js') }}"></script>
</body>
</html>
