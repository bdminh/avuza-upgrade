@extends('layouts.app')
@section('title','Sản phẩm yêu thích – Avuza')
@section('content')
<section class="favorites-page">
    <div class="section-heading"><div><span>SẢN PHẨM ĐÃ LƯU</span><h1>Yêu thích</h1></div><a href="{{ route('products.index') }}">Xem sản phẩm →</a></div>
    @if($products->isEmpty())
        <div class="empty-cart"><div>♡</div><h2>Chưa có sản phẩm yêu thích</h2><p>Bấm biểu tượng trái tim trên sản phẩm để lưu tại đây.</p><a href="{{ route('products.index') }}">Khám phá sản phẩm</a></div>
    @else
        <div class="product-grid">@foreach($products as $product)<x-product-card :product="$product"/>@endforeach</div>
    @endif
</section>
@endsection
