<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title . ' — ' : '' }}{{ config('app.name', 'Quản Lý Chi Tiêu Cá Nhân') }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>
<body>
    @php
        $navItems = [
            ['route' => 'dashboard', 'pattern' => 'dashboard', 'label' => 'Tổng quan', 'icon' => '📊'],
            ['route' => 'transactions.index', 'pattern' => 'transactions.*', 'label' => 'Thu & Chi', 'icon' => '💸'],
            ['route' => 'budgets.index', 'pattern' => 'budgets.*', 'label' => 'Ngân sách', 'icon' => '🎯'],
            ['route' => 'categories.index', 'pattern' => 'categories.*', 'label' => 'Danh mục', 'icon' => '🗂️'],
            ['route' => 'reports.index', 'pattern' => 'reports.*', 'label' => 'Báo cáo & Xuất file', 'icon' => '📑'],
        ];
    @endphp

    <div class="app-shell">
        <!-- Sidebar Desktop -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <div class="brand-logo">₫</div>
                <div>
                    <p class="brand-title">FinTrack MVC</p>
                    <p class="brand-sub">Quản lý chi tiêu cá nhân</p>
                </div>
            </div>

            <nav class="sidebar-nav">
                @foreach ($navItems as $item)
                    @php $active = request()->routeIs($item['pattern']); @endphp
                    <a href="{{ route($item['route']) }}" class="nav-link {{ $active ? 'active' : '' }}">
                        <span>{{ $item['icon'] }}</span>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="sidebar-footer">
                <div class="user-box">
                    <div class="user-avatar">
                        {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="user-info">
                        <p class="user-name">{{ auth()->user()->name }}</p>
                        <p class="user-email">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout">Đăng xuất</button>
                </form>
            </div>
        </aside>

        <!-- Mobile Header -->
        <header class="mobile-header">
            <div class="mobile-bar">
                <a href="{{ route('dashboard') }}" class="mobile-brand">
                    <span class="brand-logo">₫</span>
                    <span>Quản Lý Chi Tiêu</span>
                </a>
                <div class="mobile-actions">
                    <a href="{{ route('transactions.create') }}" class="btn btn-primary btn-sm">+ Ghi thu/chi</a>
                    <button
                        type="button"
                        class="mobile-menu-btn"
                        aria-label="Mở menu"
                        onclick="document.getElementById('mobileMenu').classList.toggle('is-hidden')"
                    >
                        ☰
                    </button>
                </div>
            </div>

            <nav id="mobileMenu" class="mobile-nav is-hidden">
                @foreach ($navItems as $item)
                    @php $active = request()->routeIs($item['pattern']); @endphp
                    <a href="{{ route($item['route']) }}" class="nav-link {{ $active ? 'active' : '' }}">
                        <span>{{ $item['icon'] }}</span>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
                <form method="POST" action="{{ route('logout') }}" style="margin-top:8px; padding-top:8px; border-top:1px solid #1e293b;">
                    @csrf
                    <button type="submit" class="btn-logout">Đăng xuất ({{ auth()->user()->name }})</button>
                </form>
            </nav>
        </header>

        <!-- Main Area -->
        <div class="main-wrapper">
            <header class="topbar">
                <h1 class="topbar-title">{{ $header ?? $title ?? 'Tổng quan tài chính' }}</h1>
                <div class="topbar-actions">
                    <a href="{{ route('transactions.create', ['type' => 'income']) }}" class="btn btn-soft-green btn-sm">
                        + Khoản thu
                    </a>
                    <a href="{{ route('transactions.create', ['type' => 'expense']) }}" class="btn btn-primary btn-sm">
                        + Ghi khoản chi
                    </a>
                </div>
            </header>

            <main class="main-content">
                @if (session('success'))
                    <div class="flash flash-success">
                        <span>✅</span>
                        <p>{{ session('success') }}</p>
                    </div>
                @endif

                @if (session('error'))
                    <div class="flash flash-error">
                        <span>⛔</span>
                        <p>{{ session('error') }}</p>
                    </div>
                @endif

                @if (session('budget_alerts'))
                    <div class="flash-budget">
                        <div class="flash-budget-title">
                            <span>⚠️</span>
                            <span>Cảnh báo hạn mức ngân sách</span>
                        </div>
                        <ul class="flash-budget-list">
                            @foreach (session('budget_alerts') as $alertMsg)
                                <li>{{ $alertMsg }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
