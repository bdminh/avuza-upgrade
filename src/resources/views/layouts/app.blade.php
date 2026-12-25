<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Avuza – Nhà cung cấp hàng tiêu dùng châu Á')</title>
    <meta name="description" content="@yield('meta_description', 'Avuza - nhà cung cấp thực phẩm châu Á và hàng tiêu dùng bán buôn cho cửa hàng, nhà hàng và đại lý tại Prague.')">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="Avuza">
    <meta property="og:title" content="@yield('title', 'Avuza')">
    <meta property="og:description" content="@yield('meta_description', 'Nguồn hàng thực phẩm châu Á và hàng tiêu dùng dành cho cửa hàng và đại lý.')">
    <meta property="og:url" content="{{ url()->current() }}">
    @if(config('services.google_search_console'))
        <meta name="google-site-verification" content="{{ config('services.google_search_console') }}">
    @endif
    @hasSection('head') @yield('head') @endif
    @hasSection('json_ld') @yield('json_ld') @endif
    @if(config('services.google_analytics_id'))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ config('services.google_analytics_id') }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ config('services.google_analytics_id') }}');
        </script>
    @endif
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config={theme:{extend:{colors:{brand:{50:'#edf8f4',100:'#d7efe6',500:'#287b68',600:'#206b5b',700:'#185849'},ink:'#172522'},boxShadow:{soft:'0 18px 50px rgba(20,45,38,.10)'}}}}
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/avuza.css') }}">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script defer src="{{ asset('js/avuza.js') }}"></script>
</head>
<body class="bg-[#f5f7f6] text-ink antialiased" x-data="{menu:false}">
    <div class="topbar">
        <div class="mx-auto flex max-w-[1280px] items-center justify-between px-5 py-2 text-xs">
            <span class="hidden sm:inline">Nguồn hàng châu Á & hàng tiêu dùng cho cửa hàng</span>
            <span class="sm:hidden">Avuza Wholesale</span>
            <div class="flex items-center gap-5">
                <span>{{ __('common.opening_hours') }}</span>
                <a class="hidden md:inline" href="tel:+420720651868">+420 720 651 868</a>
                <form method="POST" action="{{ route('locale.set') }}" class="language-switch">
                    @csrf
                    <label class="sr-only" for="locale">{{ __('common.language') }}</label>
                    <select id="locale" name="locale" aria-label="{{ __('common.language') }}" onchange="this.form.submit()">
                        <option value="vi" @selected(app()->getLocale() === 'vi')>VI</option>
                        <option value="en" @selected(app()->getLocale() === 'en')>EN</option>
                        <option value="cs" @selected(app()->getLocale() === 'cs')>CS</option>
                    </select>
                </form>
            </div>
        </div>
    </div>
    <header class="site-header">
        <div class="mx-auto flex max-w-[1280px] items-center gap-8 px-5">
            <a href="/" class="brand" aria-label="Avuza trang chủ"><span>A</span>vuza</a>
            <nav class="main-nav hidden lg:flex">
                <a href="/">{{ __('common.home') }}</a>
                <a href="{{ route('products.index') }}">{{ __('common.products') }}</a>
                <a href="{{ route('products.index', ['category'=>'do-uong']) }}">{{ __('common.drinks') }}</a>
                <a href="{{ route('products.index', ['category'=>'thuc-pham']) }}">{{ __('common.food') }}</a>
                <a href="{{ route('products.index', ['category'=>'hoa-my-pham']) }}">{{ __('common.cosmetics') }}</a>
            </nav>
            <form action="{{ route('products.index') }}" class="header-search ml-auto hidden xl:flex">
                <span aria-hidden="true">⌕</span>
                <input name="q" value="{{ request('q') }}" placeholder="{{ __('common.search_placeholder') }}">
                <button>{{ __('common.search') }}</button>
            </form>
            <a href="{{ route('cart') }}" class="cart-button" aria-label="{{ __('common.cart') }}">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="9" cy="20" r="1"></circle>
                    <circle cx="19" cy="20" r="1"></circle>
                    <path d="M3 4h2l2.4 10.2a2 2 0 0 0 2 1.6h7.8a2 2 0 0 0 2-1.6L20.5 7H6"></path>
                </svg>
                <b id="cart-count">0</b>
            </a>
            @auth
                <a href="{{ auth()->user()->role === 'dealer' ? route('dealer.dashboard') : route('account') }}" class="auth-user-link">{{ auth()->user()->name }}</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">@csrf<button type="submit" class="logout-link">{{ __('common.logout') }}</button></form>
            @else
                <a href="{{ route('login', ['role' => 'user']) }}" class="login-link hidden md:inline-flex">{{ __('common.login') }}</a>
                <a href="{{ route('register', ['role' => 'dealer']) }}" class="dealer-button hidden md:inline-flex">{{ __('common.register_dealer') }}</a>
            @endauth
            <button class="menu-button lg:hidden" @click="menu=!menu" aria-label="Mở menu">☰</button>
        </div>
        <div x-show="menu" x-transition class="mobile-menu lg:hidden">
            <a href="/">{{ __('common.home') }}</a><a href="{{ route('products.index') }}">{{ __('common.products') }}</a><a href="#categories">{{ __('common.categories') }}</a>
            @auth
                <a href="{{ auth()->user()->role === 'dealer' ? route('dealer.dashboard') : route('account') }}">{{ __('common.account') }}</a>
            @else
                <a href="{{ route('login', ['role' => 'user']) }}">{{ __('common.login') }}</a><a href="{{ route('register', ['role' => 'dealer']) }}">{{ __('common.register_dealer') }}</a>
            @endauth
            <form action="{{ route('products.index') }}"><input name="q" placeholder="{{ __('common.search_placeholder') }}"><button>{{ __('common.search') }}</button></form>
        </div>
    </header>
    <main>@yield('content')</main>
    <footer class="footer">
        <div id="dealer" class="dealer-banner">
            <div><p>{{ __('pages.partner_tag') }}</p><h2>{{ __('pages.partner_banner') }}</h2></div>
            <div class="dealer-actions"><a class="button button-light" href="mailto:lucihanyu.vu@gmail.com">{{ __('common.register_dealer') }}</a><a class="button button-outline" href="tel:+420720651868">{{ __('pages.consult') }}</a></div>
        </div>
        <div class="footer-grid">
            <div class="footer-brand"><a class="brand brand-light" href="/"><span>A</span>vuza</a><p>{{ __('common.footer_about') }}</p></div>
            <div><h3>{{ __('common.explore') }}</h3><a href="{{ route('products.index') }}">{{ __('common.products') }}</a><a href="#categories">{{ __('common.categories') }}</a><a href="#how-it-works">{{ __('common.how_to_order') }}</a></div>
            <div><h3>{{ __('common.contact') }}</h3><p>Na Blansku 689/26, Praha</p><a href="tel:+420720651868">+420 720 651 868</a><a href="mailto:lucihanyu.vu@gmail.com">lucihanyu.vu@gmail.com</a></div>
            <div><h3>{{ __('common.working_hours') }}</h3><p>{{ __('common.opening_hours') }}</p></div>
        </div>
        <div class="footer-bottom">© {{ date('Y') }} Avuza. All rights reserved.</div>
    </footer>
</body>
</html>
