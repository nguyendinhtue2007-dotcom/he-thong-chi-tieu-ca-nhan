@extends('layouts.guest', ['title' => 'Đăng ký tài khoản'])

@push('styles')
<style>
    .auth-head { margin-bottom: 20px; }
    .auth-head h2 { font-size: 18px; font-weight: 700; color: var(--ink); }
    .auth-head p { font-size: 13px; color: var(--ink-muted); margin-top: 4px; }
    .auth-foot { margin-top: 22px; text-align: center; font-size: 13.5px; color: var(--ink-soft); }
</style>
@endpush

@section('content')
    <div class="auth-head">
        <h2>Tạo tài khoản mới</h2>
        <p>Bắt đầu kiểm soát chi tiêu và xây dựng kế hoạch tài chính.</p>
    </div>

    <form method="POST" action="{{ route('register.store') }}" class="form-stack">
        @csrf

        <div class="form-group">
            <label for="name" class="form-label">Họ và tên</label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name') }}"
                required
                autofocus
                placeholder="Nguyễn Văn A"
                class="form-control"
            >
            @error('name')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="email" class="form-label">Địa chỉ Email</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                placeholder="ban@example.com"
                class="form-control"
            >
            @error('email')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Mật khẩu</label>
            <input
                id="password"
                name="password"
                type="password"
                required
                placeholder="Tối thiểu 6 ký tự"
                class="form-control"
            >
            @error('password')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation" class="form-label">Xác nhận mật khẩu</label>
            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                required
                placeholder="Nhập lại mật khẩu"
                class="form-control"
            >
        </div>

        <button type="submit" class="btn btn-primary btn-block">Đăng ký &amp; Khởi tạo danh mục</button>
    </form>

    <p class="auth-foot">
        Đã có tài khoản?
        <a href="{{ route('login') }}" class="link-primary">Đăng nhập</a>
    </p>
@endsection
