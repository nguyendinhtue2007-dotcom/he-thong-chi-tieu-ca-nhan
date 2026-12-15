@extends('layouts.guest', ['title' => 'Đăng nhập'])

@push('styles')
<style>
    .auth-head { margin-bottom: 20px; }
    .auth-head h2 { font-size: 18px; font-weight: 700; color: var(--ink); }
    .auth-head p { font-size: 13px; color: var(--ink-muted); margin-top: 4px; }

    .remember-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: var(--ink-soft);
        cursor: pointer;
    }

    .demo-box {
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid var(--bg-muted);
    }

    .demo-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 13px 14px;
        border-radius: 12px;
        background: var(--primary-soft);
        border: 1px solid var(--primary-border);
        font-size: 12px;
        color: var(--ink-soft);
    }

    .demo-card strong { color: #312e81; display: block; margin-bottom: 2px; }
    .demo-code { font-family: Consolas, monospace; color: var(--ink); }

    .auth-foot {
        margin-top: 22px;
        text-align: center;
        font-size: 13.5px;
        color: var(--ink-soft);
    }
</style>
@endpush

@section('content')
    <div class="auth-head">
        <h2>Đăng nhập hệ thống</h2>
        <p>Chào mừng bạn quay trở lại quản lý tài chính cá nhân.</p>
    </div>

    <form method="POST" action="{{ route('login.store') }}" class="form-stack" id="loginForm">
        @csrf

        <div class="form-group">
            <label for="email" class="form-label">Địa chỉ Email</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                autofocus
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
                placeholder="••••••••"
                class="form-control"
            >
            @error('password')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="remember-label">
                <input type="checkbox" name="remember" value="1">
                <span>Ghi nhớ đăng nhập</span>
            </label>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Đăng nhập</button>
    </form>

    <div class="demo-box">
        <div class="demo-card">
            <div>
                <strong>Tài khoản Demo có sẵn dữ liệu:</strong>
                <span class="demo-code">demo@chitieu.vn</span> / <span class="demo-code">password</span>
            </div>
            <button
                type="button"
                class="btn btn-outline btn-sm"
                onclick="document.getElementById('email').value='demo@chitieu.vn'; document.getElementById('password').value='password';"
            >
                Điền nhanh
            </button>
        </div>
    </div>

    <p class="auth-foot">
        Chưa có tài khoản?
        <a href="{{ route('register') }}" class="link-primary">Đăng ký ngay</a>
    </p>
@endsection
