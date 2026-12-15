<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title . ' — ' : '' }}{{ config('app.name', 'Quản Lý Chi Tiêu') }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>
<body class="guest-body">
    <div class="guest-header">
        <div class="guest-logo">₫</div>
        <h1 class="guest-title">Quản Lý Chi Tiêu Cá Nhân</h1>
        <p class="guest-sub">Theo dõi thu chi, lập ngân sách &amp; phân tích tài chính thông minh</p>
    </div>

    <div class="guest-card">
        @yield('content')
    </div>
</body>
</html>
