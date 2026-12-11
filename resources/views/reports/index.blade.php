@extends('layouts.app', [
    'title' => 'Báo cáo & Xuất dữ liệu chi tiêu',
    'header' => 'Phân tích & Xuất báo cáo chi tiêu theo thời gian',
])

@section('content')
    @php
        $exportQuery = [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'type' => $selectedType,
            'category_id' => $selectedCategoryId,
            'payment_method' => $selectedPaymentMethod,
        ];
    @endphp

    <!-- Filter & Export Toolbar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs flex flex-col gap-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-slate-900">
                    Kỳ báo cáo: {{ $startFormatted }} — {{ $endFormatted }} ({{ $daysCount }} ngày)
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Chọn khoảng thời gian bất kỳ để phân tích cơ cấu thu chi và tải báo cáo</p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a
                    href="{{ route('reports.export_csv', $exportQuery) }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-xs font-semibold text-white shadow-xs hover:bg-emerald-700 transition"
                >
                    <span>📥</span>
                    <span>Xuất báo cáo Excel (CSV)</span>
                </a>
                <a
                    href="{{ route('reports.print', $exportQuery) }}"
                    target="_blank"
                    class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-semibold text-slate-800 hover:bg-slate-50 transition"
                >
                    <span>🖨️</span>
                    <span>Bản in / Xuất PDF</span>
                </a>
            </div>
        </div>

        <form method="GET" action="{{ route('reports.index') }}" id="reportFilterForm" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 pt-3 border-t border-slate-100">
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Từ ngày</label>
                <input
                    id="reportStartDate"
                    type="date"
                    name="start_date"
                    value="{{ $startDate }}"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800"
                >
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Đến ngày</label>
                <input
                    id="reportEndDate"
                    type="date"
                    name="end_date"
                    value="{{ $endDate }}"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-800"
                >
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Loại giao dịch</label>
                <select name="type" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="">Thu &amp; Chi</option>
                    <option value="expense" @selected($selectedType === 'expense')>Chỉ khoản chi</option>
                    <option value="income" @selected($selectedType === 'income')>Chỉ khoản thu</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Danh mục</label>
                <select name="category_id" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="">Tất cả danh mục</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected($selectedCategoryId === $cat->id)>
                            {{ $cat->icon }} {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Thanh toán</label>
                <select name="payment_method" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="">Tất cả phương thức</option>
                    @foreach ($paymentMethods as $pm)
                        <option value="{{ $pm->value }}" @selected($selectedPaymentMethod === $pm->value)>
                            {{ $pm->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end">
                <button
                    type="submit"
                    class="w-full rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 transition cursor-pointer"
                >
                    Phân tích
                </button>
            </div>

            <div class="sm:col-span-2 lg:col-span-6 flex flex-wrap items-center gap-2 pt-1">
                <span class="text-xs text-slate-500 font-medium">Chọn nhanh:</span>
                @php
                    $presets = [
                        ['label' => 'Tháng này', 'start' => now()->startOfMonth()->toDateString(), 'end' => now()->endOfMonth()->toDateString()],
                        ['label' => 'Tháng trước', 'start' => now()->subMonthNoOverflow()->startOfMonth()->toDateString(), 'end' => now()->subMonthNoOverflow()->endOfMonth()->toDateString()],
                        ['label' => '3 tháng gần đây', 'start' => now()->subMonthsNoOverflow(2)->startOfMonth()->toDateString(), 'end' => now()->endOfMonth()->toDateString()],
                        ['label' => '6 tháng gần đây', 'start' => now()->subMonthsNoOverflow(5)->startOfMonth()->toDateString(), 'end' => now()->endOfMonth()->toDateString()],
                        ['label' => 'Năm ' . now()->year, 'start' => now()->startOfYear()->toDateString(), 'end' => now()->endOfYear()->toDateString()],
                    ];
                @endphp
                @foreach ($presets as $preset)
                    <button
                        type="button"
                        onclick="document.getElementById('reportStartDate').value='{{ $preset['start'] }}'; document.getElementById('reportEndDate').value='{{ $preset['end'] }}'; document.getElementById('reportFilterForm').submit();"
                        class="rounded-lg bg-slate-100 hover:bg-indigo-50 hover:text-indigo-700 px-2.5 py-1 text-xs font-medium text-slate-700 transition cursor-pointer"
                    >
                        {{ $preset['label'] }}
                    </button>
                @endforeach
            </div>
        </form>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase text-slate-500">Tổng thu trong kỳ</p>
            <p class="mt-2 text-2xl font-bold text-emerald-600">+{{ number_format($totalIncome, 0, ',', '.') }} ₫</p>
            <p class="mt-1 text-xs text-slate-500">{{ count($incomeByCategory) }} nhóm nguồn thu</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase text-slate-500">Tổng chi trong kỳ</p>
            <p class="mt-2 text-2xl font-bold text-rose-600">-{{ number_format($totalExpense, 0, ',', '.') }} ₫</p>
            <p class="mt-1 text-xs text-slate-500">TB {{ number_format($avgDailyExpense, 0, ',', '.') }} ₫ / ngày</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase text-slate-500">Số dư ròng (Thu - Chi)</p>
            <p class="mt-2 text-2xl font-bold {{ $netBalance >= 0 ? 'text-slate-900' : 'text-rose-600' }}">
                {{ $netBalance >= 0 ? '+' : '' }}{{ number_format($netBalance, 0, ',', '.') }} ₫
            </p>
            <p class="mt-1 text-xs text-slate-500">{{ $transactions->count() }} giao dịch phát sinh</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <p class="text-xs font-semibold uppercase text-slate-500">Khoản chi lớn nhất</p>
            @if ($largestExpense)
                <p class="mt-2 text-xl font-bold text-slate-900">{{ number_format((float) $largestExpense->amount, 0, ',', '.') }} ₫</p>
                <p class="mt-1 text-xs text-slate-500 truncate" title="{{ $largestExpense->title }}">
                    {{ $largestExpense->title }} ({{ $largestExpense->transaction_date->format('d/m') }})
                </p>
            @else
                <p class="mt-2 text-base font-semibold text-slate-400">Chưa có dữ liệu</p>
            @endif
        </div>
    </div>

    <!-- Breakdown Row -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Expense Breakdown by Category -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
            <h3 class="text-base font-bold text-slate-900 mb-4">Thống kê chi tiêu theo danh mục</h3>

            @if ($expenseByCategory === [])
                <p class="text-sm text-slate-500 py-6 text-center">Không có dữ liệu chi tiêu trong khoảng thời gian này.</p>
            @else
                <div class="flex flex-col gap-3.5">
                    @foreach ($expenseByCategory as $row)
                        <div>
                            <div class="flex items-center justify-between text-sm mb-1">
                                <span class="font-semibold text-slate-800">
                                    {{ $row['icon'] }} {{ $row['name'] }}
                                    <span class="text-xs font-normal text-slate-400">({{ $row['count'] }} giao dịch)</span>
                                </span>
                                <span class="font-bold text-slate-900">
                                    {{ number_format($row['total'], 0, ',', '.') }} ₫
                                    <span class="text-xs font-semibold text-slate-500 ml-1">({{ $row['percentage'] }}%)</span>
                                </span>
                            </div>
                            <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full rounded-full" style="width: {{ min(100, $row['percentage']) }}%; background-color: {{ $row['color'] }}"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Income & Payment Method Breakdown -->
        <div class="lg:col-span-5 flex flex-col gap-6">
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
                <h3 class="text-base font-bold text-slate-900 mb-3">Thống kê nguồn thu nhập</h3>
                @if ($incomeByCategory === [])
                    <p class="text-sm text-slate-500 py-4 text-center">Không có khoản thu trong kỳ này.</p>
                @else
                    <div class="flex flex-col gap-2.5">
                        @foreach ($incomeByCategory as $row)
                            <div class="flex items-center justify-between text-sm py-1.5 border-b border-slate-100 last:border-0">
                                <span class="font-medium text-slate-700">{{ $row['icon'] }} {{ $row['name'] }}</span>
                                <span class="font-bold text-emerald-600">+{{ number_format($row['total'], 0, ',', '.') }} ₫ ({{ $row['percentage'] }}%)</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
                <h3 class="text-base font-bold text-slate-900 mb-3">Chi tiêu theo phương thức thanh toán</h3>
                @if ($byPaymentMethod === [])
                    <p class="text-sm text-slate-500 py-4 text-center">Chưa có dữ liệu.</p>
                @else
                    <div class="flex flex-col gap-2.5">
                        @foreach ($byPaymentMethod as $pm)
                            <div class="flex items-center justify-between text-sm py-1.5 border-b border-slate-100 last:border-0">
                                <span class="font-medium text-slate-700">{{ $pm['label'] }} ({{ $pm['count'] }})</span>
                                <span class="font-semibold text-slate-900">{{ number_format($pm['total'], 0, ',', '.') }} ₫ ({{ $pm['percentage'] }}%)</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Detailed Ledger Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900">Chi tiết giao dịch trong kỳ báo cáo ({{ $transactions->count() }})</h3>
        </div>

        @if ($transactions->isEmpty())
            <div class="py-10 text-center text-sm text-slate-500">Không có giao dịch nào trong khoảng thời gian đã chọn.</div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-left">STT</th>
                            <th class="px-5 py-3 text-left">Ngày</th>
                            <th class="px-5 py-3 text-left">Loại</th>
                            <th class="px-5 py-3 text-left">Danh mục</th>
                            <th class="px-5 py-3 text-left">Nội dung</th>
                            <th class="px-5 py-3 text-left">Thanh toán</th>
                            <th class="px-5 py-3 text-right">Số tiền</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($transactions as $idx => $tx)
                            <tr>
                                <td class="px-5 py-3 text-slate-400">{{ $idx + 1 }}</td>
                                <td class="px-5 py-3 whitespace-nowrap text-slate-600">{{ $tx->transaction_date->format('d/m/Y') }}</td>
                                <td class="px-5 py-3 whitespace-nowrap">
                                    @if ($tx->type->value === 'income')
                                        <span class="rounded-md bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-700">Khoản thu</span>
                                    @else
                                        <span class="rounded-md bg-rose-50 px-2 py-0.5 text-xs font-semibold text-rose-700">Khoản chi</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 whitespace-nowrap font-medium text-slate-800">
                                    {{ $tx->category?->icon }} {{ $tx->category?->name }}
                                </td>
                                <td class="px-5 py-3 text-slate-800">{{ $tx->title }}</td>
                                <td class="px-5 py-3 whitespace-nowrap text-xs text-slate-500">{{ $tx->payment_method->label() }}</td>
                                <td class="px-5 py-3 whitespace-nowrap text-right font-bold {{ $tx->type->value === 'income' ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ $tx->type->value === 'income' ? '+' : '-' }}{{ number_format((float) $tx->amount, 0, ',', '.') }} ₫
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
