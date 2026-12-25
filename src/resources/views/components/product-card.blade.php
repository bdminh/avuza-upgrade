@props(['product'])
<article class="product-card group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white transition duration-300 hover:-translate-y-1 hover:shadow-soft" data-product-slug="{{ $product['slug'] }}">
    <a href="{{ route('products.show', $product['slug']) }}" class="relative block aspect-[4/3] overflow-hidden bg-[#f4f7f5] p-5">
        @if(!empty($product['badge']))<span class="absolute left-3 top-3 z-10 rounded-full bg-brand-50 px-2.5 py-1 text-[10px] font-bold text-brand-700">{{ $product['badge'] }}</span>@endif
        <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" loading="lazy" class="h-full w-full object-contain transition duration-500 group-hover:scale-105" onerror="this.src='https://placehold.co/600x450/f4f7f5/287b68?text=Avuza'">
    </a>
    @auth
        <button type="button" class="favorite-button absolute right-3 top-3 z-20 grid h-9 w-9 place-items-center rounded-full bg-white text-xl text-slate-500 shadow-sm transition hover:text-red-600" data-slug="{{ $product['slug'] }}" data-url="{{ route('favorites.toggle', ['slug' => $product['slug']]) }}" aria-label="Yêu thích" aria-pressed="false">♡</button>
    @else
        <a href="{{ route('login', ['role' => 'user']) }}" class="absolute right-3 top-3 z-20 grid h-9 w-9 place-items-center rounded-full bg-white text-xl text-slate-500 shadow-sm" aria-label="Đăng nhập để yêu thích">♡</a>
    @endauth
    <div class="p-4">
        <div class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">{{ $product['category'] }}</div>
        <a href="{{ route('products.show', $product['slug']) }}" class="mt-1 block min-h-11 text-sm font-bold leading-5 text-slate-800 hover:text-brand-700">{{ $product['name'] }}</a>
        <div class="mt-3 flex items-end justify-between"><div><div class="text-lg font-extrabold tracking-tight">{{ number_format((float)$product['price'], 2, ',', '.') }} Kč</div><div class="text-[11px] text-slate-400">/ {{ $product['unit'] }}</div></div><span class="text-[10px] font-semibold text-emerald-600">● {{ __('pages.in_stock') }}</span></div>
        <div class="mt-4 flex gap-2" x-data="{qty:1}">
            <div class="product-qty flex shrink-0 items-center rounded-lg border border-slate-200">
                <button type="button" class="px-2.5 py-2 text-slate-500" @click="qty=Math.max(1,qty-1)">−</button>
                <span class="min-w-5 text-center text-xs font-bold" x-text="qty"></span>
                <button type="button" class="px-2.5 py-2 text-slate-500" @click="qty++">+</button>
            </div>
            <button type="button" class="add-to-cart flex items-center justify-center gap-1.5 rounded-lg bg-brand-600 px-3 py-2.5 text-xs font-bold text-white transition hover:bg-brand-700" data-slug="{{ $product['slug'] }}" data-name="{{ $product['name'] }}" data-price="{{ $product['price'] }}" data-unit="{{ $product['unit'] }}" data-image="{{ $product['image'] }}" @click="window.AvuzaCart.addFromButton($el,qty)"><span aria-hidden="true">＋</span><span class="add-to-cart-label">{{ __('pages.add_cart') }}</span></button>
        </div>
    </div>
</article>
