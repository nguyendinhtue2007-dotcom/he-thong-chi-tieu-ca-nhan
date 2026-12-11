<!DOCTYPE html>
<html lang="vi" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title . ' — ' : '' }}{{ config('app.name', 'Quản Lý Chi Tiêu') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full font-sans antialiased text-slate-900 flex flex-col justify-center py-10 sm:px-6 lg:px-8 bg-gradient-to-br from-indigo-50 via-white to-emerald-50">
    <div class="sm:mx-auto sm:w-full sm:max-w-md px-4">
        <div class="flex justify-center">
            <div class="h-14 w-14 rounded-2xl bg-indigo-600 text-white flex items-center justify-center text-2xl font-bold shadow-lg shadow-indigo-600/25">
                ₫
            </div>
        </div>
        <h1 class="mt-4 text-center text-2xl font-bold tracking-tight text-slate-900">
            Quản Lý Chi Tiêu Cá Nhân
        </h1>
        <p class="mt-1 text-center text-sm text-slate-600">
            Theo dõi thu chi, lập ngân sách &amp; phân tích tài chính thông minh
        </p>
    </div>

    <div class="mt-6 sm:mx-auto sm:w-full sm:max-w-md px-4">
        <div class="bg-white py-8 px-6 shadow-xl shadow-slate-200/60 rounded-2xl border border-slate-100 sm:px-10">
            @yield('content')
        </div>
    </div>
</body>
</html>
