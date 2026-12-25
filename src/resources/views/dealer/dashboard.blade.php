@extends('layouts.app')
@section('title','Khu vực đại lý – Avuza')
@section('content')
<section class="account-page dealer-page">
    <div class="account-sidebar"><span>KHU VỰC ĐẠI LÝ</span><h1>{{ auth()->user()->name }}</h1><p>{{ auth()->user()->email }}</p><form method="POST" action="{{ route('logout') }}">@csrf<button>Đăng xuất</button></form></div>
    <div class="account-content">
        <h2>Bảng điều khiển đại lý</h2>
        <div class="dealer-notice">Tài khoản đại lý đang hoạt động trong môi trường demo. Giá sỉ và quy trình duyệt thực tế cần kết nối API/backend.</div>
        <div class="account-grid"><article><b>Giá sỉ</b><strong>Demo</strong><p>Chức năng xem giá đại lý.</p></article><article><b>Đơn đại lý</b><strong>{{ $orders->count() }}</strong><p>Đơn hàng đã tạo.</p></article><article><b>Giỏ hàng</b><strong id="dealer-cart-count">0</strong><p>Sản phẩm trong giỏ hiện tại.</p></article></div>
        <h2 class="mt-8">Đơn hàng đại lý</h2>
        @forelse($orders as $order)<a class="account-order account-order-link" href="{{ route('account.orders.show', $order) }}"><div><strong>{{ $order->number }}</strong><span>{{ $order->created_at->format('d/m/Y H:i') }}</span></div><div><b>{{ number_format($order->total, 0, ',', '.') }} Kč</b><span>{{ $order->status }}</span></div></a>@empty<p class="text-sm text-slate-500">Chưa có đơn hàng nào.</p>@endforelse
    </div>
</section>
<script>document.addEventListener('DOMContentLoaded',()=>{const count=JSON.parse(localStorage.getItem('avuza-cart')||'[]').reduce((s,i)=>s+Number(i.quantity||0),0);document.getElementById('dealer-cart-count').textContent=count;});</script>
@endsection
