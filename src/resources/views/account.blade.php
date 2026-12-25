@extends('layouts.app')
@section('title',__('pages.account').' – Avuza')
@section('content')
<section class="account-page">
    <aside class="account-sidebar">
        <div class="account-identity"><span>{{ strtoupper(__('pages.account')) }}</span><h1>{{ auth()->user()->name }}</h1><p>{{ auth()->user()->email }}</p></div>
        <nav class="account-nav" aria-label="{{ __('pages.account') }}">
            <a class="active" href="{{ route('account') }}"><span>⌂</span>{{ __('pages.overview') }}</a>
            <a href="#account-orders"><span>▤</span>{{ __('pages.my_orders') }}</a>
            <a href="{{ route('favorites.index') }}"><span>♡</span>{{ __('pages.favorites') }}</a>
        </nav>
        <form method="POST" action="{{ route('logout') }}">@csrf<button>{{ __('common.logout') }}</button></form>
    </aside>
    <div class="account-content">
        <h2>{{ __('pages.overview') }}</h2>
        <div class="account-grid"><article><b>{{ __('pages.orders') }}</b><strong>{{ $orders->count() }}</strong></article><article><b>{{ __('pages.cart_count') }}</b><strong id="account-cart-count">0</strong></article><article><a href="{{ route('favorites.index') }}"><b>{{ __('pages.favorites') }}</b><strong>{{ auth()->user()->favorites()->count() }}</strong></a></article></div>
        <section class="profile-section" id="profile">
            <div class="profile-heading">
                <div><span>{{ __('pages.profile') }}</span><h2>{{ __('pages.profile') }}</h2><p>{{ __('pages.profile_hint') }}</p></div>
            </div>
            @if(session('profile_updated'))<div class="profile-success">{{ session('profile_updated') }}</div>@endif
            @if($errors->any())<div class="profile-errors">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
            <form method="POST" action="{{ route('account.profile.update') }}" class="profile-form">
                @csrf @method('PUT')
                <label><span>Họ và tên</span><input name="name" value="{{ old('name', auth()->user()->name) }}" required></label>
                <label><span>Email</span><input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required></label>
                <label><span>Số điện thoại</span><input name="phone" value="{{ old('phone', auth()->user()->phone) }}" placeholder="+420..."></label>
                <label><span>Mã số thuế / IČO</span><input name="tax_id" value="{{ old('tax_id', auth()->user()->tax_id) }}"></label>
                <label class="profile-full"><span>Tên công ty / cửa hàng</span><input name="company_name" value="{{ old('company_name', auth()->user()->company_name) }}"></label>
                <label class="profile-full"><span>Địa chỉ giao hàng</span><textarea name="address" rows="3" placeholder="Số nhà, đường, thành phố">{{ old('address', auth()->user()->address) }}</textarea></label>
                <div class="profile-actions profile-full"><span>Thông tin sẽ được dùng để điền trước ở trang thanh toán.</span><button type="submit">Lưu thông tin</button></div>
            </form>
        </section>
        <section class="orders-section" id="account-orders">
            <div class="orders-heading"><div><span>LỊCH SỬ MUA HÀNG</span><h2>Đơn hàng của tôi</h2></div><b>{{ $orders->count() }} đơn</b></div>
            @forelse($orders as $order)
                <a class="account-order account-order-link" href="{{ route('account.orders.show', $order) }}">
                    <div class="order-primary"><span class="order-icon">↗</span><div><strong>{{ $order->number }}</strong><small>{{ $order->created_at->format('d/m/Y H:i') }}</small></div></div>
                    <div class="order-secondary"><strong>{{ number_format($order->total, 0, ',', '.') }} Kč</strong><span class="order-status-pill {{ $order->status }}">{{ $order->status }}</span></div>
                </a>
            @empty
                <div class="orders-empty"><strong>Bạn chưa có đơn hàng nào</strong><p>Các đơn đã đặt sẽ xuất hiện tại đây.</p></div>
            @endforelse
        </section>
    </div>
    <aside class="account-rail">
        <section class="rail-card rail-profile">
            <span>HỒ SƠ</span>
            <strong>{{ auth()->user()->company_name ?: 'Chưa cập nhật công ty' }}</strong>
            <p>{{ auth()->user()->phone ?: 'Chưa có số điện thoại' }}</p>
            <a href="#profile">Cập nhật hồ sơ →</a>
        </section>
        <section class="rail-card rail-support">
            <div class="rail-support-icon">?</div>
            <strong>Cần hỗ trợ?</strong>
            <p>Đội ngũ Avuza sẵn sàng hỗ trợ đơn hàng và tài khoản.</p>
            <a href="tel:+420720651868">+420 720 651 868</a>
            <a href="mailto:lucihanyu.vu@gmail.com">Gửi email</a>
        </section>
    </aside>
</section>
<script>document.addEventListener('DOMContentLoaded',()=>{const count=JSON.parse(localStorage.getItem('avuza-cart')||'[]').reduce((s,i)=>s+Number(i.quantity||0),0);document.getElementById('account-cart-count').textContent=count;});</script>
@endsection
