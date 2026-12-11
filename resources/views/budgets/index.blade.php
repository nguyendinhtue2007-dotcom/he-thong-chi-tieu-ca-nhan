@extends('layouts.app', [
    'title' => 'Lập kế hoạch Ngân sách tháng ' . sprintf('%02d/%d', $month, $year),
    'header' => 'Lập kế hoạch chi tiêu & Hạn mức ngân sách',
])

@section('content')
    <!-- Period Switcher & Copy Previous Month -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 flex flex-wrap items-center justify-between gap-4 shadow-xs">
        <form method="GET" action="{{ route('budgets.index') }}" class="flex flex-wrap items-center gap-2.5">
            <span class="text-sm font-bold text-slate-800 mr-1">Kế hoạch kỳ:</span>
            <select name="month" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-700">
                @for ($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" @selected($m === $month)>Tháng {{ $m }}</option>
                @endfor
            </select>
            <select name="year" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-700">
                @for ($y = now()->year - 2; $y <= now()->year + 2; $y++)
                    <option value="{{ $y }}" @selected($y === $year)>Năm {{ $y }}</option>
                @endfor
            </select>
            <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 cursor-pointer">
                Chuyển kỳ
            </button>
        </form>

        <form method="POST" action="{{ route('budgets.copy_previous') }}">
            @csrf
            <input type="hidden" name="month" value="{{ $month }}">
            <input type="hidden" name="year" value="{{ $year }}">
            <button
                type="submit"
                class="rounded-xl border border-indigo-200 bg-indigo-50 px-4 py-2 text-xs font-semibold text-indigo-700 hover:bg-indigo-100 transition cursor-pointer"
            >
                📋 Sao chép hạn mức từ tháng trước
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Form Set Budget -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
            <h2 class="text-base font-bold text-slate-900 mb-1">Thiết lập hạn mức mới</h2>
            <p class="text-xs text-slate-500 mb-5">Đặt giới hạn chi tiêu cho tháng {{ sprintf('%02d/%d', $month, $year) }} và nhận cảnh báo sớm.</p>

            <form method="POST" action="{{ route('budgets.store') }}" class="flex flex-col gap-4">
                @csrf
                <input type="hidden" name="month" value="{{ $month }}">
                <input type="hidden" name="year" value="{{ $year }}">

                <div>
                    <label for="category_id" class="block text-xs font-semibold text-slate-700 mb-1">Phạm vi áp dụng *</label>
                    <select
                        id="category_id"
                        name="category_id"
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900"
                    >
                        <option value="overall" @disabled($hasOverallBudget)>
                            🎯 Tổng ngân sách toàn tháng {{ $hasOverallBudget ? '(Đã thiết lập)' : '' }}
                        </option>
                        @foreach ($expenseCategories as $cat)
                            @php $alreadySet = in_array($cat->id, $budgetedCategoryIds, true); @endphp
                            <option
                                value="{{ $cat->id }}"
                                @selected((int) old('category_id') === $cat->id)
                                @disabled($alreadySet)
                            >
                                {{ $cat->icon }} {{ $cat->name }} {{ $alreadySet ? '(Đã đặt)' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="amount_limit" class="block text-xs font-semibold text-slate-700 mb-1">Hạn mức tối đa (VNĐ) *</label>
                    <input
                        id="amount_limit"
                        name="amount_limit"
                        type="number"
                        min="1000"
                        step="10000"
                        required
                        value="{{ old('amount_limit') }}"
                        placeholder="Ví dụ: 5000000"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold text-slate-900"
                    >
                    @error('amount_limit')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="alert_threshold" class="block text-xs font-semibold text-slate-700">Ngưỡng cảnh báo sớm (%) *</label>
                        <span id="thresholdVal" class="text-xs font-bold text-indigo-600">{{ old('alert_threshold', 80) }}%</span>
                    </div>
                    <input
                        id="alert_threshold"
                        name="alert_threshold"
                        type="range"
                        min="50"
                        max="100"
                        step="5"
                        value="{{ old('alert_threshold', 80) }}"
                        oninput="document.getElementById('thresholdVal').textContent = this.value + '%'"
                        class="w-full accent-indigo-600 cursor-pointer"
                    >
                    <p class="text-[11px] text-slate-500 mt-0.5">Cảnh báo vàng khi đạt ngưỡng này và cảnh báo đỏ khi vượt 100%.</p>
                    @error('alert_threshold')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="note" class="block text-xs font-semibold text-slate-700 mb-1">Ghi chú mục tiêu</label>
                    <input
                        id="note"
                        name="note"
                        type="text"
                        value="{{ old('note') }}"
                        placeholder="Ví dụ: Tiết kiệm mua sắm không cần thiết..."
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-slate-900"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 transition cursor-pointer"
                >
                    + Lưu hạn mức ngân sách
                </button>
            </form>
        </div>

        <!-- Budget Evaluation Cards -->
        <div class="lg:col-span-8 flex flex-col gap-6">
            <!-- Summary Counters -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-2xl border border-slate-200/80 p-4">
                    <p class="text-xs font-semibold text-slate-500 uppercase">Tổng chi thực tế tháng {{ $month }}</p>
                    <p class="mt-1 text-xl font-bold text-slate-900">{{ number_format($evaluation['total_spent'], 0, ',', '.') }} ₫</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200/80 p-4">
                    <p class="text-xs font-semibold text-slate-500 uppercase">Mục vượt ngân sách</p>
                    <p class="mt-1 text-xl font-bold {{ $evaluation['exceeded_count'] > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                        {{ $evaluation['exceeded_count'] }} mục
                    </p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200/80 p-4">
                    <p class="text-xs font-semibold text-slate-500 uppercase">Mục sắp chạm ngưỡng</p>
                    <p class="mt-1 text-xl font-bold {{ $evaluation['warning_count'] > 0 ? 'text-amber-600' : 'text-slate-900' }}">
                        {{ $evaluation['warning_count'] }} mục
                    </p>
                </div>
            </div>

            <!-- Overall Monthly Budget Card -->
            @if ($evaluation['overall'])
                @php
                    $ov = $evaluation['overall'];
                    $ovBorder = match ($ov['status']) {
                        'exceeded' => 'border-rose-300 bg-rose-50/40',
                        'warning' => 'border-amber-300 bg-amber-50/40',
                        default => 'border-indigo-200 bg-white',
                    };
                    $ovBar = match ($ov['status']) {
                        'exceeded' => 'bg-rose-500',
                        'warning' => 'bg-amber-500',
                        default => 'bg-indigo-600',
                    };
                @endphp
                <div class="rounded-2xl border-2 {{ $ovBorder }} p-6 shadow-xs">
                    <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-xl">🎯</span>
                                <h3 class="text-base font-bold text-slate-900">Tổng ngân sách chi tiêu tháng {{ sprintf('%02d/%d', $month, $year) }}</h3>
                                @if ($ov['status'] === 'exceeded')
                                    <span class="rounded-lg bg-rose-100 px-2.5 py-0.5 text-xs font-bold text-rose-700">🚨 Đã vượt hạn mức</span>
                                @elseif ($ov['status'] === 'warning')
                                    <span class="rounded-lg bg-amber-100 px-2.5 py-0.5 text-xs font-bold text-amber-800">⚠️ Chạm ngưỡng cảnh báo ({{ $ov['threshold'] }}%)</span>
                                @else
                                    <span class="rounded-lg bg-emerald-100 px-2.5 py-0.5 text-xs font-bold text-emerald-700">An toàn</span>
                                @endif
                            </div>
                            @if ($ov['note'])
                                <p class="text-xs text-slate-500 mt-1">{{ $ov['note'] }}</p>
                            @endif
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('budgets.edit', $ov['budget']) }}" class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                Sửa
                            </a>
                            <form method="POST" action="{{ route('budgets.destroy', $ov['budget']) }}" onsubmit="return confirm('Xóa hạn mức tổng tháng này?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-rose-200 bg-white px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 cursor-pointer">
                                    Xóa
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="w-full h-3.5 bg-slate-200 rounded-full overflow-hidden mb-3">
                        <div class="h-full rounded-full {{ $ovBar }}" style="width: {{ $ov['bar_width'] }}%"></div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 text-sm">
                        <span>Đã chi: <strong class="text-slate-900">{{ number_format($ov['spent'], 0, ',', '.') }} ₫</strong> ({{ $ov['percentage'] }}%)</span>
                        <span>Hạn mức: <strong class="text-slate-900">{{ number_format($ov['limit'], 0, ',', '.') }} ₫</strong></span>
                        @if ($ov['status'] === 'exceeded')
                            <span class="font-bold text-rose-600">Vượt mức: +{{ number_format($ov['exceeded_amount'], 0, ',', '.') }} ₫</span>
                        @else
                            <span class="font-semibold text-emerald-700">Còn lại: {{ number_format($ov['remaining'], 0, ',', '.') }} ₫</span>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Category Budgets List -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
                <h3 class="text-base font-bold text-slate-900 mb-4">Hạn mức theo từng danh mục chi tiêu ({{ count($evaluation['categories']) }})</h3>

                @if ($evaluation['categories'] === [])
                    <div class="py-10 text-center text-sm text-slate-500">
                        Chưa có hạn mức danh mục nào cho tháng {{ sprintf('%02d/%d', $month, $year) }}. Hãy thêm hạn mức ở biểu mẫu bên trái!
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach ($evaluation['categories'] as $item)
                            @php
                                $cardBorder = match ($item['status']) {
                                    'exceeded' => 'border-rose-200 bg-rose-50/30',
                                    'warning' => 'border-amber-200 bg-amber-50/30',
                                    default => 'border-slate-200 bg-white',
                                };
                                $barColor = match ($item['status']) {
                                    'exceeded' => 'bg-rose-500',
                                    'warning' => 'bg-amber-500',
                                    default => 'bg-emerald-500',
                                };
                            @endphp
                            <div class="rounded-xl border {{ $cardBorder }} p-4 flex flex-col gap-3">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <span class="h-10 w-10 rounded-xl flex items-center justify-center text-lg shrink-0" style="background-color: {{ $item['color'] . '20' }}">
                                            {{ $item['icon'] }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="text-sm font-bold text-slate-900 truncate">{{ $item['label'] }}</p>
                                            <p class="text-[11px] text-slate-500">Ngưỡng cảnh báo: {{ $item['threshold'] }}%</p>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <a href="{{ route('budgets.edit', $item['budget']) }}" class="rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                            Sửa
                                        </a>
                                        <form method="POST" action="{{ route('budgets.destroy', $item['budget']) }}" onsubmit="return confirm('Xóa hạn mức danh mục {{ $item['label'] }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-rose-200 bg-white px-2.5 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-50 cursor-pointer">
                                                Xóa
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <div>
                                    <div class="flex items-center justify-between text-xs mb-1">
                                        <span class="font-semibold text-slate-700">
                                            {{ number_format($item['spent'], 0, ',', '.') }} ₫ / {{ number_format($item['limit'], 0, ',', '.') }} ₫
                                        </span>
                                        <span class="font-bold {{ $item['status'] === 'exceeded' ? 'text-rose-600' : ($item['status'] === 'warning' ? 'text-amber-700' : 'text-emerald-600') }}">
                                            {{ $item['percentage'] }}%
                                        </span>
                                    </div>
                                    <div class="w-full h-2.5 bg-slate-200 rounded-full overflow-hidden">
                                        <div class="h-full rounded-full {{ $barColor }}" style="width: {{ $item['bar_width'] }}%"></div>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between text-xs">
                                    @if ($item['status'] === 'exceeded')
                                        <span class="font-bold text-rose-600">🚨 Vượt +{{ number_format($item['exceeded_amount'], 0, ',', '.') }} ₫</span>
                                    @elseif ($item['status'] === 'warning')
                                        <span class="font-semibold text-amber-700">⚠️ Còn lại {{ number_format($item['remaining'], 0, ',', '.') }} ₫</span>
                                    @else
                                        <span class="text-emerald-700 font-medium">✅ Còn dư {{ number_format($item['remaining'], 0, ',', '.') }} ₫</span>
                                    @endif

                                    @if ($item['note'])
                                        <span class="text-slate-400 truncate max-w-36" title="{{ $item['note'] }}">{{ $item['note'] }}</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
