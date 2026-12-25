@extends('layouts.app')
@section('title','Đăng ký – Avuza')
@section('content')
<section class="auth-page">
    <div class="auth-card">
        <div class="auth-tabs">
            <a class="{{ $role === 'user' ? 'active' : '' }}" href="{{ route('register', ['role' => 'user']) }}">Người dùng</a>
            <a class="{{ $role === 'dealer' ? 'active' : '' }}" href="{{ route('register', ['role' => 'dealer']) }}">Đại lý</a>
        </div>
        <span class="auth-kicker">TẠO TÀI KHOẢN {{ strtoupper($role === 'dealer' ? 'ĐẠI LÝ' : 'NGƯỜI DÙNG') }}</span>
        <h1>Đăng ký {{ $role === 'dealer' ? 'đại lý' : '' }}</h1>
        @if ($errors->any())<div class="auth-errors">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
        <form method="POST" action="{{ route('register.submit') }}" class="auth-form">
            @csrf
            <input type="hidden" name="role" value="{{ $role }}">
            <label>Họ và tên<input name="name" value="{{ old('name') }}" required></label>
            <label>Email<input type="email" name="email" value="{{ old('email') }}" required></label>
            <label>Mật khẩu<input type="password" name="password" required minlength="8"></label>
            <label>Xác nhận mật khẩu<input type="password" name="password_confirmation" required minlength="8"></label>
            <button type="submit">Tạo tài khoản</button>
        </form>
        <div class="auth-switch">Đã có tài khoản? <a href="{{ route('login', ['role' => $role]) }}">Đăng nhập</a></div>
    </div>
</section>
@endsection
