@extends('layouts.app')
@section('title',$product['name'].' – Avuza')
@section('meta_description', mb_substr(strip_tags($product['description'] ?: $product['name'].' - sản phẩm chính hãng tại Avuza'), 0, 160))
@section('og_type','product')
@section('json_ld')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => $product['name'],
    'description' => $product['description'] ?: null,
    'image' => [$product['image']],
    'sku' => $product['sku'] ?? null,
    'gtin13' => $product['ean'] ?? null,
    'brand' => ['@type' => 'Brand', 'name' => $product['brand'] ?? 'Avuza'],
    'offers' => [
        '@type' => 'Offer',
        'url' => url()->current(),
        'priceCurrency' => 'CZK',
        'price' => (float) $product['price'],
        'availability' => 'https://schema.org/InStock',
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>
@endsection
@section('content')
<div class="mx-auto max-w-7xl px-5 py-10">
    <div class="mb-6 text-sm text-slate-400"><a href="/" class="hover:text-brand-600">{{ __('pages.product_detail') }}</a> / <a href="{{ route('products.index') }}">{{ __('pages.product') }}</a> / <span class="text-slate-700">{{ $product['name'] }}</span></div>
    <div class="grid gap-10 rounded-3xl border border-slate-200 bg-white p-5 md:grid-cols-2 md:p-9">
        <div class="rounded-2xl bg-[#f5f8f6] p-8"><img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="h-[380px] w-full object-contain"></div>
        <div class="py-3">
            <div class="text-xs font-bold uppercase tracking-widest text-brand-600">{{ $product['category'] }}</div>
            <h1 class="mt-3 text-3xl font-extrabold">{{ $product['name'] }}</h1>
            <p class="mt-4 max-w-xl text-sm leading-7 text-slate-500">{{ $product['description'] ?: 'Sản phẩm phù hợp cho cửa hàng, nhà hàng và đại lý. Liên hệ Avuza để được tư vấn nguồn hàng và điều kiện bán buôn.' }}</p>
            <div class="mt-8 border-y border-slate-100 py-6"><div class="text-3xl font-extrabold">{{ number_format((float)$product['price'],2,',','.') }} Kč</div><div class="mt-1 text-xs text-slate-400">{{ __('pages.display_price') }} / {{ $product['unit'] }} • {{ __('pages.wholesale_may_require') }}</div></div>
            <div class="mt-6 flex gap-3" x-data="{qty:1}">
                <div class="flex items-center rounded-xl border"><button type="button" class="px-4" @click="qty=Math.max(1,qty-1)">−</button><span x-text="qty" class="min-w-8 text-center"></span><button type="button" class="px-4" @click="qty++">+</button></div>
                <button type="button" class="flex-1 rounded-xl bg-brand-600 px-5 py-3 font-bold text-white" data-slug="{{ $product['slug'] }}" data-name="{{ $product['name'] }}" data-price="{{ $product['price'] }}" data-unit="{{ $product['unit'] }}" data-image="{{ $product['image'] }}" @click="window.AvuzaCart.addFromButton($el,qty)">{{ __('pages.add_cart') }}</button>
            </div>
            <div class="mt-5 text-xs text-emerald-700">✓ {{ __('pages.supports_dealer') }}</div>
        </div>
    </div>
    <section class="mt-8 grid gap-6 rounded-3xl border border-slate-200 bg-white p-6 md:grid-cols-[1fr_380px] md:p-9">
        <div>
            <h2 class="text-xl font-extrabold">{{ __('pages.product_description') }}</h2>
            <p class="mt-4 text-sm leading-7 text-slate-600">{{ $product['description'] ?: 'Sản phẩm được Avuza tuyển chọn dành cho kênh bán lẻ và bán buôn.' }}</p>
            <h3 class="mt-7 text-base font-extrabold">{{ __('pages.ingredients') }} & {{ __('pages.storage') }}</h3>
            <dl class="mt-3 grid gap-3 text-sm">
                <div class="rounded-xl bg-slate-50 p-4"><dt class="font-bold text-slate-700">{{ __('pages.ingredients') }}</dt><dd class="mt-1 leading-6 text-slate-500">{{ $product['ingredients'] ?: __('pages.ingredients_notice') }}</dd></div>
                <div class="rounded-xl bg-slate-50 p-4"><dt class="font-bold text-slate-700">{{ __('pages.allergens') }}</dt><dd class="mt-1 leading-6 text-slate-500">{{ $product['allergens'] ?: __('pages.allergens_notice') }}</dd></div>
                <div class="rounded-xl bg-slate-50 p-4"><dt class="font-bold text-slate-700">{{ __('pages.storage') }}</dt><dd class="mt-1 leading-6 text-slate-500">{{ $product['storage'] ?: __('pages.according_package') }}</dd></div>
            </dl>
        </div>
        <aside class="rounded-2xl bg-[#eff6f3] p-5">
            <h3 class="font-extrabold">{{ __('pages.product_info') }}</h3>
            <p class="mt-2 text-[11px] leading-5 text-slate-500">{{ __('pages.demo_notice') }}</p>
            <dl class="mt-4 divide-y divide-brand-100/70 text-sm">
                @foreach([
                    __('pages.category') => $product['category'] ?? '—',
                    __('pages.ean') => $product['ean'] ?? __('pages.updating'),
                    __('pages.sku') => $product['sku'] ?? __('pages.updating'),
                    __('pages.brand') => $product['brand'] ?? __('pages.updating'),
                    __('pages.origin') => $product['origin'] ?? __('pages.updating'),
                    __('pages.weight') => $product['weight'] ?? __('pages.updating'),
                    __('pages.pack') => $product['pack_size'] ?? __('pages.updating'),
                    __('pages.unit') => $product['unit'] ?? '—',
                    __('pages.min_order') => $product['min_order'] ?? __('pages.contact'),
                    __('pages.shelf_life') => $product['shelf_life'] ?? __('pages.according_package'),
                    __('pages.status') => __('pages.in_stock_demo'),
                ] as $label => $value)
                    <div class="grid grid-cols-[1fr_1fr] gap-3 py-3"><dt class="text-slate-500">{{ $label }}</dt><dd class="text-right font-bold text-slate-800">{{ $value }}</dd></div>
                @endforeach
            </dl>
        </aside>
    </section>
</div>
@endsection
