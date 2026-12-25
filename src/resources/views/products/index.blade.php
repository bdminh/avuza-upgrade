@extends('layouts.app')
@section('title',__('pages.products_title').' – Avuza')
@section('content')
<div class="mx-auto max-w-7xl px-5 py-10">
    <div class="mb-8">
        <div class="text-xs font-bold uppercase tracking-[.2em] text-brand-600">{{ __('pages.product_catalog') }}</div>
        <h1 class="mt-2 font-display text-3xl font-extrabold">{{ __('pages.explore_products') }}</h1>
        <p class="mt-2 text-sm text-slate-500">{{ __('pages.search_hint') }}.</p>
    </div>
    <div class="grid gap-8 lg:grid-cols-[230px_1fr]">
        <aside class="h-fit rounded-2xl border border-slate-200 bg-white p-5">
            <form method="GET" action="{{ route('products.index') }}">
                <input type="hidden" name="q" value="{{ request('q') }}">
                <h2 class="font-extrabold">{{ __('common.categories') }}</h2>
                <div class="mt-4 grid gap-3 text-sm">
                    @foreach($categories as $category)
                        <a class="{{ $selectedCategory===($category['slug'])?'font-bold text-brand-700':'text-slate-500 hover:text-brand-700' }}" href="{{ route('products.index',['category'=>$category['slug'],'q'=>request('q'),'brand'=>$selectedBrand,'sort'=>$selectedSort]) }}">{{ $category['name'] }} <span class="float-right">→</span></a>
                    @endforeach
                </div>
                <label class="mt-6 block text-xs font-bold uppercase tracking-wide text-slate-500">{{ __('common.brand') }}
                    <select name="brand" class="mt-2 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm normal-case" onchange="this.form.submit()">
                        <option value="">{{ __('pages.all_brands') }}</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand }}" @selected($selectedBrand === $brand)>{{ $brand }}</option>
                        @endforeach
                    </select>
                </label>
                <input type="hidden" name="category" value="{{ $selectedCategory }}">
                <input type="hidden" name="sort" value="{{ $selectedSort }}">
                <a class="mt-5 block border-t pt-3 text-sm font-semibold text-slate-500" href="{{ route('products.index') }}">{{ __('pages.clear_filters') }}</a>
            </form>
        </aside>
        <section>
            <form method="GET" action="{{ route('products.index') }}" class="mb-5 flex flex-wrap items-end justify-between gap-3">
                <input type="hidden" name="category" value="{{ $selectedCategory }}">
                <input type="hidden" name="brand" value="{{ $selectedBrand }}">
                <div>
                    <label class="block text-xs font-bold text-slate-500" for="product-search">{{ __('pages.search_hint') }}</label>
                    <input id="product-search" name="q" value="{{ request('q') }}" class="mt-2 w-72 max-w-full rounded-lg border border-slate-200 px-3 py-2 text-sm" placeholder="EAN / SKU">
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-sm text-slate-500">{{ count($products) }} {{ __('common.products') }}</span>
                    <select name="sort" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm" onchange="this.form.submit()">
                        <option value="">{{ __('pages.sort_popular') }}</option>
                        <option value="price_asc" @selected($selectedSort === 'price_asc')>{{ __('pages.price_low') }}</option>
                        <option value="price_desc" @selected($selectedSort === 'price_desc')>{{ __('pages.price_high') }}</option>
                        <option value="name" @selected($selectedSort === 'name')>{{ __('pages.name_az') }}</option>
                    </select>
                    <button class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-bold text-white">{{ __('common.search') }}</button>
                </div>
            </form>
            <div class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-4">
                @forelse($products as $product)
                    <x-product-card :product="$product"/>
                @empty
                    <div class="col-span-full rounded-2xl bg-white p-10 text-center text-slate-500">{{ __('pages.no_products') }}</div>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection
