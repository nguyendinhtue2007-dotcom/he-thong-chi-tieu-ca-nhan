<!DOCTYPE html>
<html lang="vi" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title . ' — ' : '' }}{{ config('app.name', 'Quản Lý Chi Tiêu Cá Nhân') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans antialiased text-slate-900 bg-slate-50">
    @php
        $navItems = [
            ['route' => 'dashboard', 'pattern' => 'dashboard', 'label' => 'Tổng quan', 'icon' => '📊'],
            ['route' => 'transactions.index', 'pattern' => 'transactions.*', 'label' => 'Thu & Chi', 'icon' => '💸'],
            ['route' => 'budgets.index', 'pattern' => 'budgets.*', 'label' => 'Ngân sách', 'icon' => '🎯'],
            ['route' => 'categories.index', 'pattern' => 'categories.*', 'label' => 'Danh mục', 'icon' => '🗂️'],
            ['route' => 'reports.index', 'pattern' => 'reports.*', 'label' => 'Báo cáo & Xuất file', 'icon' => '📑'],
        ];
    @endphp

    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Sidebar Desktop -->
        <aside class="hidden lg:flex lg:w-64 lg:flex-col lg:fixed lg:inset-y-0 bg-slate-900 text-white">
            <div class="flex items-center gap-3 px-6 h-16 border-b border-slate-800">
                <div class="h-9 w-9 rounded-xl bg-indigo-500 text-white flex items-center justify-center font-bold text-lg shadow-md shadow-indigo-500/30">
                    ₫
                </div>
                <div>
                    <p class="text-sm font-bold tracking-tight leading-tight">FinTrack MVC</p>
                    <p class="text-[11px] text-slate-400">Quản lý chi tiêu cá nhân</p>
                </div>
            </div>

            <nav class="flex-1 px-3 py-5 flex flex-col gap-1.5 overflow-y-auto">
                @foreach ($navItems as $item)
                    @php $active = request()->routeIs($item['pattern']); @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ $active ? 'bg-indigo-600 text-white shadow-sm shadow-indigo-600/30' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                    >
                        <span class="text-base">{{ $item['icon'] }}</span>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="p-4 border-t border-slate-800">
                <div class="flex items-center gap-3 mb-3 px-2">
                    <div class="h-9 w-9 rounded-full bg-indigo-500/20 border border-indigo-400/30 text-indigo-300 flex items-center justify-center font-semibold text-sm shrink-0">
                        {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-400 truncate">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="w-full rounded-xl bg-slate-800 hover:bg-slate-700 px-3 py-2 text-xs font-medium text-slate-300 hover:text-white transition cursor-pointer"
                    >
                        Đăng xuất
                    </button>
                </form>
            </div>
        </aside>

        <!-- Mobile Topbar -->
        <header class="lg:hidden bg-slate-900 text-white sticky top-0 z-30">
            <div class="flex items-center justify-between px-4 h-14">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                    <span class="h-8 w-8 rounded-lg bg-indigo-500 flex items-center justify-center font-bold">₫</span>
                    <span class="font-bold text-sm">Quản Lý Chi Tiêu</span>
                </a>
                <div class="flex items-center gap-2">
                    <a
                        href="{{ route('transactions.create') }}"
                        class="rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white"
                    >
                        + Ghi thu/chi
                    </a>
                    <button
                        type="button"
                        onclick="document.getElementById('mobileMenu').classList.toggle('hidden')"
                        class="rounded-lg bg-slate-800 p-2 text-slate-300 hover:text-white cursor-pointer"
                        aria-label="Mở menu"
                    >
                        ☰
                    </button>
                </div>
            </div>

            <nav id="mobileMenu" class="hidden border-t border-slate-800 px-3 py-3 flex flex-col gap-1">
                @foreach ($navItems as $item)
                    @php $active = request()->routeIs($item['pattern']); @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium {{ $active ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}"
                    >
                        <span>{{ $item['icon'] }}</span>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
                <form method="POST" action="{{ route('logout') }}" class="mt-2 pt-2 border-t border-slate-800">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 text-sm text-rose-300 hover:bg-slate-800 rounded-lg cursor-pointer">
                        Đăng xuất ({{ auth()->user()->name }})
                    </button>
                </form>
            </nav>
        </header>

        <!-- Main Content Area -->
        <div class="lg:pl-64 flex-1 flex flex-col min-w-0">
            <!-- Top Header Bar -->
            <header class="hidden lg:flex h-16 bg-white border-b border-slate-200 px-8 items-center justify-between sticky top-0 z-20">
                <div>
                    <h1 class="text-lg font-bold text-slate-900">{{ $header ?? $title ?? 'Tổng quan tài chính' }}</h1>
                </div>
                <div class="flex items-center gap-3">
                    <a
                        href="{{ route('transactions.create', ['type' => 'income']) }}"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 px-3.5 py-2 text-xs font-semibold hover:bg-emerald-100 transition"
                    >
                        <span>+ Khoản thu</span>
                    </a>
                    <a
                        href="{{ route('transactions.create', ['type' => 'expense']) }}"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 text-white px-4 py-2 text-xs font-semibold shadow-sm hover:bg-indigo-700 transition"
                    >
                        <span>+ Ghi khoản chi</span>
                    </a>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto flex flex-col gap-6">
                @if (session('success'))
                    <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3.5 flex items-start gap-3 text-sm text-emerald-900 shadow-xs">
                        <span class="text-base shrink-0">✅</span>
                        <p class="font-medium">{{ session('success') }}</p>
                    </div>
                @endif

                @if (session('error'))
                    <div class="rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3.5 flex items-start gap-3 text-sm text-rose-900 shadow-xs">
                        <span class="text-base shrink-0">⛔</span>
                        <p class="font-medium">{{ session('error') }}</p>
                    </div>
                @endif

                @if (session('budget_alerts'))
                    <div class="rounded-2xl bg-amber-50 border-2 border-amber-300 px-5 py-4 shadow-sm">
                        <div class="flex items-center gap-2 text-amber-950 font-bold text-sm mb-1.5">
                            <span>⚠️</span>
                            <span>Cảnh báo hạn mức ngân sách</span>
                        </div>
                        <ul class="flex flex-col gap-1 text-sm text-amber-900 list-disc list-inside">
                            @foreach (session('budget_alerts') as $alertMsg)
                                <li class="font-medium">{{ $alertMsg }}</li>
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
