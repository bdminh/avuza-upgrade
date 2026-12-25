@extends('layouts.app')
@section('title',__('pages.cart').' – Avuza')
@section('content')
<section class="cart-page">
    <div class="cart-heading"><div><span>{{ strtoupper(__('pages.cart')) }}</span><h1>{{ __('pages.cart') }}</h1></div><a href="{{ route('products.index') }}">← {{ __('pages.continue') }}</a></div>
    <div class="cart-layout">
        <div class="cart-items" id="cart-items"></div>
        <aside class="cart-summary">
            <h2>Tóm tắt đơn hàng</h2>
            <div class="summary-row"><span>Tạm tính</span><strong id="cart-subtotal">0 Kč</strong></div>
            <div class="summary-row"><span>Phí giao hàng</span><strong>Được xác nhận sau</strong></div>
            <p>Thanh toán trên website này là mô phỏng FE. Không thu tiền hoặc gửi dữ liệu thanh toán thật.</p>
            <a id="checkout-button" class="summary-checkout" href="{{ route('checkout') }}">Tiến hành thanh toán</a>
            <button type="button" class="clear-cart" onclick="AvuzaCart.clear();renderCart()">Xóa giỏ hàng</button>
        </aside>
    </div>
</section>
<script>
function renderCart() {
    AvuzaCart.init();
    const root = document.getElementById('cart-items');
    if (!AvuzaCart.items.length) {
        root.innerHTML = '<div class="empty-cart"><div>♧</div><h2>Giỏ hàng đang trống</h2><p>Hãy thêm sản phẩm để bắt đầu đơn hàng.</p><a href="{{ route('products.index') }}">Khám phá sản phẩm</a></div>';
        document.getElementById('checkout-button').classList.add('disabled');
        document.getElementById('cart-subtotal').textContent = AvuzaCart.format(0);
        return;
    }
    document.getElementById('checkout-button').classList.remove('disabled');
    root.innerHTML = AvuzaCart.items.map(item => `
        <article class="cart-row">
            <img src="${item.image}" alt="${item.name}">
            <div class="cart-row-info"><a href="/products/${item.slug}">${item.name}</a><span>${item.unit}</span><strong>${AvuzaCart.format(item.price)}</strong></div>
            <div class="cart-row-actions">
                <div class="quantity-control"><button type="button" onclick="AvuzaCart.setQuantity('${item.slug}',${item.quantity-1});renderCart()">−</button><b>${item.quantity}</b><button type="button" onclick="AvuzaCart.setQuantity('${item.slug}',${item.quantity+1});renderCart()">+</button></div>
                <button type="button" class="remove-item" onclick="AvuzaCart.remove('${item.slug}');renderCart()">Xóa</button>
            </div>
        </article>`).join('');
    document.getElementById('cart-subtotal').textContent = AvuzaCart.format(AvuzaCart.total());
}
document.addEventListener('DOMContentLoaded', renderCart);
</script>
@endsection
