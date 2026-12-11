@extends('layouts.guest', ['title' => 'Đăng nhập'])

@section('content')
    <div class="mb-6">
        <h2 class="text-lg font-semibold text-slate-900">Đăng nhập hệ thống</h2>
        <p class="text-sm text-slate-500 mt-0.5">Chào mừng bạn quay trở lại quản lý tài chính cá nhân.</p>
    </div>

    <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-4" id="loginForm">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Địa chỉ Email</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                autofocus
                placeholder="ban@example.com"
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
            >
            @error('email')
                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Mật khẩu</label>
            <input
                id="password"
                name="password"
                type="password"
                required
                placeholder="••••••••"
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
            >
            @error('password')
                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between">
            <label class="inline-flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                <span>Ghi nhớ đăng nhập</span>
            </label>
        </div>

        <button
            type="submit"
            class="w-full rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition cursor-pointer"
        >
            Đăng nhập
        </button>
    </form>

    <div class="mt-5 pt-5 border-t border-slate-100">
        <div class="rounded-xl bg-indigo-50/70 border border-indigo-100 p-3.5 flex items-center justify-between gap-3">
            <div class="text-xs text-slate-700">
                <p class="font-semibold text-indigo-900">Tài khoản Demo có sẵn dữ liệu:</p>
                <p class="mt-0.5"><span class="font-mono">demo@chitieu.vn</span> / <span class="font-mono">password</span></p>
            </div>
            <button
                type="button"
                onclick="document.getElementById('email').value='demo@chitieu.vn'; document.getElementById('password').value='password';"
                class="shrink-0 rounded-lg bg-white px-3 py-1.5 text-xs font-semibold text-indigo-600 border border-indigo-200 hover:bg-indigo-50 transition cursor-pointer"
            >
                Điền nhanh
            </button>
        </div>
    </div>

    <p class="mt-6 text-center text-sm text-slate-600">
        Chưa có tài khoản?
        <a href="{{ route('register') }}" class="font-semibold text-indigo-600 hover:text-indigo-500">Đăng ký ngay</a>
    </p>
@endsection
