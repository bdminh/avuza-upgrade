@extends('layouts.app')
@section('title',__('pages.checkout').' – Avuza')
@section('content')
<section class="checkout-page">
    <div class="checkout-heading"><span>{{ strtoupper(__('pages.checkout')) }}</span><h1>{{ __('pages.checkout') }}</h1></div>
    <form class="checkout-layout" id="checkout-form">
        @csrf
        <div class="checkout-fields">
            <section><h2>Thông tin giao hàng</h2><div class="form-grid">
                <label>Họ và tên<input name="name" required value="{{ auth()->user()->name }}" placeholder="Nguyễn Văn A"></label>
                <label>Số điện thoại<input name="phone" required value="{{ auth()->user()->phone }}" placeholder="+420..."></label>
                <label class="full">Email<input type="email" name="email" required value="{{ auth()->user()->email }}" placeholder="email@example.com"></label>
                <label class="full">Địa chỉ<input name="address" required value="{{ auth()->user()->address }}" placeholder="Số nhà, đường, thành phố"></label>
                <label class="full">Ghi chú đơn hàng<textarea name="note" rows="3" placeholder="Thời gian nhận hàng, yêu cầu đặc biệt..."></textarea></label>
            </div></section>
            <section><h2>Phương thức thanh toán (demo)</h2>
                <label class="payment-option"><input type="radio" name="payment" value="cod" checked><div><strong>Thanh toán khi nhận hàng</strong><span>Mô phỏng xác nhận đơn và thanh toán tại chỗ.</span></div></label>
                <label class="payment-option"><input type="radio" name="payment" value="card"><div><strong>Thẻ tín dụng / ghi nợ</strong><span>Không nhập thông tin thẻ thật; form demo chỉ minh họa luồng FE.</span></div></label>
                <label class="payment-option"><input type="radio" name="payment" value="transfer"><div><strong>Chuyển khoản ngân hàng</strong><span>Mô phỏng bước xác nhận chuyển khoản.</span></div></label>
            </section>
        </div>
        <aside class="checkout-summary"><h2>Đơn hàng</h2><div id="checkout-items"></div><div class="summary-total"><span>Tổng cộng</span><strong id="checkout-total">0 Kč</strong></div><button type="submit">Xác nhận thanh toán demo</button></aside>
    </form>
</section>
<script>
document.addEventListener('DOMContentLoaded', () => {
    AvuzaCart.init();
    if (!AvuzaCart.items.length) {
        document.getElementById('checkout-items').innerHTML = '<p class="checkout-empty">Giỏ hàng trống. <a href="{{ route('products.index') }}">Chọn sản phẩm</a></p>';
    } else {
        document.getElementById('checkout-items').innerHTML = AvuzaCart.items.map(item =>
            `<div class="checkout-item"><img src="${item.image}" alt=""><div><strong>${item.name}</strong><span>${item.quantity} × ${AvuzaCart.format(item.price)} / ${item.unit}</span></div></div>`
        ).join('');
    }
    document.getElementById('checkout-total').textContent = AvuzaCart.format(AvuzaCart.total());
    document.getElementById('checkout-form').addEventListener('submit', async event => {
        event.preventDefault();
        if (!AvuzaCart.items.length) { alert('Giỏ hàng đang trống.'); return; }
        const form = new FormData(event.currentTarget);
        const payload = {
            name: form.get('name'),
            phone: form.get('phone'),
            email: form.get('email'),
            address: form.get('address'),
            note: form.get('note'),
            payment: form.get('payment'),
            items: AvuzaCart.items.map(item => ({slug: item.slug, quantity: item.quantity}))
        };
        const submit = event.currentTarget.querySelector('[type="submit"]');
        submit.disabled = true;
        try {
            const response = await fetch('{{ route("orders.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(payload)
            });
            const result = await response.json();
            if (!response.ok) throw new Error(result.message || 'Không thể tạo đơn hàng.');
            localStorage.setItem('avuza-last-order', JSON.stringify({number: result.number, total: result.total, payment: payload.payment}));
            AvuzaCart.clear();
            window.location.href = result.redirect;
        } catch (error) {
            alert(error.message);
            submit.disabled = false;
        }
    });
});
</script>
@endsection
