@extends('layouts.app')
@section('title','Đặt hàng thành công – Avuza')
@section('content')
<section class="success-page">
    <div class="success-icon">✓</div>
    <span>THANH TOÁN GIẢ LẬP THÀNH CÔNG</span>
    <h1>Đơn hàng demo đã được ghi nhận</h1>
    <p>Đây chỉ là luồng minh họa phía frontend. Không có giao dịch thật hoặc dữ liệu thanh toán được gửi đi.</p>
    <div class="success-order" id="success-order"></div>
    <a class="button button-primary" href="{{ route('products.index') }}">Tiếp tục mua sắm</a>
</section>
<script>
document.addEventListener('DOMContentLoaded', () => {
    let order = null;
    try { order = JSON.parse(localStorage.getItem('avuza-last-order') || 'null'); } catch (_) {}
    document.getElementById('success-order').innerHTML = order
        ? `<b>Mã đơn: ${order.number}</b><span>Tổng: ${AvuzaCart.format(order.total)} • Phương thức: ${order.payment}</span>`
        : '<span>Đơn hàng demo vừa hoàn tất.</span>';
});
</script>
@endsection
