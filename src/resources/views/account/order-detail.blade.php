@extends('layouts.app')
@section('title','Đơn '.$order->number.' – Avuza')
@section('content')
<section class="order-detail-page">
    <a class="order-back" href="{{ route('account') }}">← Quay lại tài khoản</a>
    <div class="order-detail-heading">
        <div><span>CHI TIẾT ĐƠN HÀNG</span><h1>{{ $order->number }}</h1><p>Đặt ngày {{ $order->created_at->format('d/m/Y H:i') }}</p></div>
        <div class="order-status {{ $order->status }}">{{ $order->status }}</div>
    </div>

    <div class="order-detail-layout">
        <section class="order-items-panel">
            <h2>Sản phẩm đã đặt</h2>
            @foreach($order->items as $item)
                <article class="order-detail-item">
                    <div class="order-item-main"><strong>{{ $item->name }}</strong><span>{{ $item->product_slug }} • {{ $item->unit }}</span></div>
                    <div class="order-item-quantity">{{ $item->quantity }} × {{ number_format($item->price, 0, ',', '.') }} Kč</div>
                    <strong>{{ number_format($item->subtotal, 0, ',', '.') }} Kč</strong>
                </article>
            @endforeach
            <div class="order-detail-total"><span>Tổng cộng</span><strong>{{ number_format($order->total, 0, ',', '.') }} Kč</strong></div>
        </section>
        <aside class="order-detail-info">
            <section><h2>Thông tin giao hàng</h2><dl><div><dt>Người nhận</dt><dd>{{ $order->customer_name }}</dd></div><div><dt>Email</dt><dd>{{ $order->email }}</dd></div><div><dt>Điện thoại</dt><dd>{{ $order->phone }}</dd></div><div><dt>Địa chỉ</dt><dd>{{ $order->address }}</dd></div></dl></section>
            <section><h2>Thanh toán</h2><dl><div><dt>Phương thức</dt><dd>{{ match($order->payment_method) {'cod' => 'Thanh toán khi nhận hàng', 'card' => 'Thẻ (demo)', 'transfer' => 'Chuyển khoản (demo)', default => $order->payment_method} }}</dd></div><div><dt>Trạng thái</dt><dd>{{ $order->status }}</dd></div></dl></section>
            @if($order->note)<section><h2>Ghi chú</h2><p>{{ $order->note }}</p></section>@endif
        </aside>
    </div>
</section>
@endsection
