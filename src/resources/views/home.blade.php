@extends('layouts.app')
@section('title','Avuza – Nhà cung cấp hàng tiêu dùng châu Á')
@section('content')
<section class="hero">
    <div class="hero-grid">
        <div class="hero-copy">
            <div class="eyebrow"><i></i> {{ __('pages.hero_trusted') }}</div>
            <h1>{{ __('pages.hero_title_1') }}<br><em>{{ __('pages.hero_title_2') }}</em> {{ __('pages.hero_title_3') }}</h1>
            <p>{{ __('pages.hero_text') }}</p>
            <div class="hero-actions">
                <a class="button button-primary" href="{{ route('products.index') }}">{{ __('pages.explore_now') }} <span>→</span></a>
                <a class="button button-secondary" href="#how-it-works">{{ __('pages.how_steps') }}</a>
            </div>
            <div class="trust-row"><span><b>✓</b> {{ __('pages.authentic') }}</span><span><b>✓</b> {{ __('pages.transparent_price') }}</span><span><b>✓</b> {{ __('pages.support_2017') }}</span></div>
        </div>
        <div class="hero-visual">
            <div class="hero-image">
                <img src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=1400&q=90" alt="Cửa hàng và nguồn hàng tiêu dùng">
            </div>
            <div class="floating-card"><span>{{ __('pages.diverse_categories') }}</span><strong>30.000+<small> {{ __('pages.products_count') }}</small></strong><p>{{ __('pages.one_destination') }}</p></div>
        </div>
    </div>
</section>

<section class="section" id="categories">
    <div class="section-heading"><div><span>{{ __('common.categories') }}</span><h2>{{ __('pages.categories_title') }}</h2></div><a href="{{ route('products.index') }}">{{ __('pages.view_all') }} →</a></div>
    <div class="category-grid">
        @foreach($categories as $category)
        <a class="category-card" href="{{ route('products.index',['category'=>$category['slug']]) }}">
            <div class="category-image"><img src="{{ $category['image'] }}" alt="{{ $category['name'] }}" loading="lazy"></div>
            <div class="category-name"><strong>{{ $category['name'] }}</strong><i>→</i></div>
        </a>
        @endforeach
    </div>
</section>

<section class="section product-section">
    <div class="section-heading"><div><span>{{ __('pages.featured_title') }}</span><h2>{{ __('pages.featured') }}</h2></div><a href="{{ route('products.index') }}">{{ __('pages.view_all') }} →</a></div>
    <div class="product-grid">
        @foreach(array_slice($featured, 0, 8) as $product)
            <x-product-card :product="$product"/>
        @endforeach
    </div>
</section>

<section class="section benefit-section">
    <div class="benefit-intro">
        <span>{{ __('pages.for_partners') }}</span>
        <h2>{{ __('pages.partner_title') }}</h2>
        <p>{{ __('pages.partner_text') }}</p>
        <a class="button button-light" href="#dealer">{{ __('pages.become_partner') }} →</a>
    </div>
    <div class="benefit-grid">
        <article><b>01</b><h3>{{ __('pages.rich_catalog') }}</h3><p>{{ __('pages.partner_text') }}</p></article>
        <article><b>02</b><h3>{{ __('pages.transparent_wholesale') }}</h3><p>{{ __('pages.partner_text') }}</p></article>
        <article><b>03</b><h3>{{ __('pages.flexible_delivery') }}</h3><p>{{ __('pages.partner_text') }}</p></article>
        <article><b>04</b><h3>{{ __('pages.direct_support') }}</h3><p>{{ __('pages.partner_text') }}</p></article>
    </div>
</section>

<section class="section process" id="how-it-works">
    <div class="process-heading"><span>{{ __('pages.start_easy') }}</span><h2>{{ __('pages.order_4_steps') }}</h2></div>
    <div class="process-grid">
        @foreach([
            ['01', __('pages.step_account'), __('pages.step_account_text')],
            ['02', __('pages.step_approve'), __('pages.step_approve_text')],
            ['03', __('pages.step_choose'), __('pages.step_choose_text')],
            ['04', __('pages.step_receive'), __('pages.step_receive_text')]
        ] as $step)
        <article><i>{{ $step[0] }}</i><h3>{{ $step[1] }}</h3><p>{{ $step[2] }}</p></article>
        @endforeach
    </div>
</section>
@endsection
