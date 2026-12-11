<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Báo cáo chi tiêu {{ $startFormatted }} - {{ $endFormatted }}</title>
    @vite(['resources/css/app.css'])
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-900 font-sans antialiased py-8 px-4">
    <div class="max-w-4xl mx-auto bg-white p-8 sm:p-10 rounded-2xl shadow-sm print:shadow-none print:p-0">
        <!-- Print Toolbar -->
        <div class="no-print flex items-center justify-between pb-6 mb-6 border-b border-slate-200">
            <a href="{{ route('reports.index', request()->query()) }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">
                ← Quay lại trang báo cáo
            </a>
            <button
                type="button"
                onclick="window.print()"
                class="rounded-xl bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700 cursor-pointer"
            >
                🖨️ In ngay / Lưu thành PDF
            </button>
        </div>

        <!-- Report Header -->
        <div class="flex items-start justify-between border-b-2 border-slate-900 pb-5 mb-6">
            <div>
                <h1 class="text-2xl font-bold uppercase tracking-tight text-slate-900">Báo Cáo Thu Chi Cá Nhân</h1>
                <p class="text-sm text-slate-600 mt-1">
                    Kỳ báo cáo: <strong>{{ $startFormatted }}</strong> đến <strong>{{ $endFormatted }}</strong> ({{ $daysCount }} ngày)
                </p>
            </div>
            <div class="text-right text-xs text-slate-600">
                <p class="font-bold text-slate-900 text-sm">{{ auth()->user()->name }}</p>
                <p>{{ auth()->user()->email }}</p>
                <p class="mt-1">Xuất lúc: {{ now()->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        <!-- Overview Metrics -->
        <div class="grid grid-cols-3 gap-4 mb-8">
            <div class="rounded-xl border border-slate-300 p-4">
                <p class="text-xs font-semibold uppercase text-slate-500">Tổng thu nhập</p>
                <p class="mt-1 text-lg font-bold text-emerald-700">+{{ number_format($totalIncome, 0, ',', '.') }} ₫</p>
            </div>
            <div class="rounded-xl border border-slate-300 p-4">
                <p class="text-xs font-semibold uppercase text-slate-500">Tổng chi tiêu</p>
                <p class="mt-1 text-lg font-bold text-rose-700">-{{ number_format($totalExpense, 0, ',', '.') }} ₫</p>
            </div>
            <div class="rounded-xl border border-slate-300 p-4">
                <p class="text-xs font-semibold uppercase text-slate-500">Số dư ròng</p>
                <p class="mt-1 text-lg font-bold text-slate-900">{{ $netBalance >= 0 ? '+' : '' }}{{ number_format($netBalance, 0, ',', '.') }} ₫</p>
            </div>
        </div>

        <!-- Expense Breakdown Table -->
        @if ($expenseByCategory !== [])
            <div class="mb-8">
                <h2 class="text-sm font-bold uppercase text-slate-800 mb-3">1. Tổng hợp chi tiêu theo danh mục</h2>
                <table class="min-w-full border border-slate-300 text-sm">
                    <thead class="bg-slate-100 text-xs uppercase font-semibold text-slate-700">
                        <tr>
                            <th class="border border-slate-300 px-3 py-2 text-left">Danh mục</th>
                            <th class="border border-slate-300 px-3 py-2 text-center">Số giao dịch</th>
                            <th class="border border-slate-300 px-3 py-2 text-right">Tổng tiền (VNĐ)</th>
                            <th class="border border-slate-300 px-3 py-2 text-right">Tỷ trọng</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($expenseByCategory as $cat)
                            <tr>
                                <td class="border border-slate-300 px-3 py-2 font-medium">{{ $cat['icon'] }} {{ $cat['name'] }}</td>
                                <td class="border border-slate-300 px-3 py-2 text-center">{{ $cat['count'] }}</td>
                                <td class="border border-slate-300 px-3 py-2 text-right font-semibold">{{ number_format($cat['total'], 0, ',', '.') }} ₫</td>
                                <td class="border border-slate-300 px-3 py-2 text-right">{{ $cat['percentage'] }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <!-- Detailed Transactions -->
        <div>
            <h2 class="text-sm font-bold uppercase text-slate-800 mb-3">2. Nhật ký giao dịch chi tiết ({{ $transactions->count() }} giao dịch)</h2>
            <table class="min-w-full border border-slate-300 text-xs">
                <thead class="bg-slate-100 uppercase font-semibold text-slate-700">
                    <tr>
                        <th class="border border-slate-300 px-2.5 py-2 text-left">STT</th>
                        <th class="border border-slate-300 px-2.5 py-2 text-left">Ngày</th>
                        <th class="border border-slate-300 px-2.5 py-2 text-left">Loại</th>
                        <th class="border border-slate-300 px-2.5 py-2 text-left">Danh mục</th>
                        <th class="border border-slate-300 px-2.5 py-2 text-left">Nội dung</th>
                        <th class="border border-slate-300 px-2.5 py-2 text-right">Số tiền (VNĐ)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $idx => $tx)
                        <tr>
                            <td class="border border-slate-300 px-2.5 py-1.5">{{ $idx + 1 }}</td>
                            <td class="border border-slate-300 px-2.5 py-1.5 whitespace-nowrap">{{ $tx->transaction_date->format('d/m/Y') }}</td>
                            <td class="border border-slate-300 px-2.5 py-1.5">{{ $tx->type->label() }}</td>
                            <td class="border border-slate-300 px-2.5 py-1.5">{{ $tx->category?->name }}</td>
                            <td class="border border-slate-300 px-2.5 py-1.5">{{ $tx->title }}</td>
                            <td class="border border-slate-300 px-2.5 py-1.5 text-right font-semibold">
                                {{ $tx->type->value === 'income' ? '+' : '-' }}{{ number_format((float) $tx->amount, 0, ',', '.') }} ₫
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="border border-slate-300 px-3 py-4 text-center text-slate-500">Không có giao dịch nào trong kỳ.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
