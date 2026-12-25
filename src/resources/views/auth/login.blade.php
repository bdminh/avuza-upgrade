@extends('layouts.app')
@section('title','Đăng nhập – Avuza')
@section('content')
<section class="auth-page">
    <div class="auth-card">
        <div class="auth-tabs">
            <a class="{{ $role === 'user' ? 'active' : '' }}" href="{{ route('login', ['role' => 'user']) }}">{{ __('common.user') }}</a>
            <a class="{{ $role === 'dealer' ? 'active' : '' }}" href="{{ route('login', ['role' => 'dealer']) }}">{{ __('common.dealer') }}</a>
        </div>
        <span class="auth-kicker">{{ $role === 'dealer' ? 'KHU VỰC ĐẠI LÝ' : 'TÀI KHOẢN NGƯỜI DÙNG' }}</span>
        <h1>{{ $role === 'dealer' ? 'Đăng nhập đại lý' : 'Đăng nhập' }}</h1>
        <p>{{ $role === 'dealer' ? 'Truy cập khu vực giá sỉ và quản lý đơn hàng đại lý.' : 'Đăng nhập để theo dõi đơn hàng và quản lý tài khoản.' }}</p>
        @if ($errors->any())
            <div class="auth-errors">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
        @endif
        <form method="POST" action="{{ route('login.submit') }}" class="auth-form">
            @csrf
            <input type="hidden" name="role" value="{{ $role }}">
            <label>Email<input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
            <label>{{ __('pages.password') }}<input type="password" name="password" required></label>
            <label class="auth-check"><input type="checkbox" name="remember" value="1"> {{ __('pages.remember') }}</label>
            <button type="submit">{{ __('pages.login') }}</button>
        </form>
        <div class="auth-switch">Chưa có tài khoản? <a href="{{ route('register', ['role' => $role]) }}">Đăng ký {{ $role === 'dealer' ? 'đại lý' : 'người dùng' }}</a></div>
    </div>
</section>
@endsection
