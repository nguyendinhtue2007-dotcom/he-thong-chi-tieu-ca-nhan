@extends('layouts.guest', ['title' => 'Đăng ký tài khoản'])

@section('content')
    <div class="mb-6">
        <h2 class="text-lg font-semibold text-slate-900">Tạo tài khoản mới</h2>
        <p class="text-sm text-slate-500 mt-0.5">Bắt đầu kiểm soát chi tiêu và xây dựng kế hoạch tài chính.</p>
    </div>

    <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Họ và tên</label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name') }}"
                required
                autofocus
                placeholder="Nguyễn Văn A"
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
            >
            @error('name')
                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Địa chỉ Email</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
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
                placeholder="Tối thiểu 6 ký tự"
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
            >
            @error('password')
                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Xác nhận mật khẩu</label>
            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                required
                placeholder="Nhập lại mật khẩu"
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
            >
        </div>

        <button
            type="submit"
            class="w-full rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition cursor-pointer"
        >
            Đăng ký &amp; Khởi tạo danh mục
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        Đã có tài khoản?
        <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:text-indigo-500">Đăng nhập</a>
    </p>
@endsection
