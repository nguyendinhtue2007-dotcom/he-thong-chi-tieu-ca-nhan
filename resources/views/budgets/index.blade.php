@extends('layouts.app', [
    'title' => 'Lập kế hoạch Ngân sách tháng ' . sprintf('%02d/%d', $month, $year),
    'header' => 'Lập kế hoạch chi tiêu & Hạn mức ngân sách',
])

@push('styles')
<style>
    .budget-col-stack {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .budget-hero {
        border-radius: var(--radius-lg);
        padding: 22px;
        border: 2px solid var(--primary-border);
        background: var(--bg-surface);
        box-shadow: var(--shadow-sm);
    }

    .budget-hero.is-warning {
        border-color: #fcd34d;
        background: #fffdf5;
    }

    .budget-hero.is-exceeded {
        border-color: #fda4af;
        background: #fff5f6;
    }

    .budget-hero-foot {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-top: 12px;
        font-size: 13.5px;
    }

    .budget-cat-card {
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 16px;
        background: var(--bg-surface);
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .budget-cat-card.is-warning { border-color: var(--amber-border); background: #fffdf6; }
    .budget-cat-card.is-exceeded { border-color: var(--red-border); background: #fff7f8; }

    .range-slider {
        width: 100%;
        accent-color: var(--primary);
        cursor: pointer;
    }
</style>
@endpush

@section('content')
    <div class="card card-compact flex-between">
        <form method="GET" action="{{ route('budgets.index') }}" class="flex-row">
            <strong style="font-size:14px;">Kế hoạch kỳ:</strong>
            <select name="month" class="form-control" style="width:auto;">
                @for ($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" @selected($m === $month)>Tháng {{ $m }}</option>
                @endfor
            </select>
            <select name="year" class="form-control" style="width:auto;">
                @for ($y = now()->year - 2; $y <= now()->year + 2; $y++)
                    <option value="{{ $y }}" @selected($y === $year)>Năm {{ $y }}</option>
                @endfor
            </select>
            <button type="submit" class="btn btn-dark">Chuyển kỳ</button>
        </form>

        <form method="POST" action="{{ route('budgets.copy_previous') }}">
            @csrf
            <input type="hidden" name="month" value="{{ $month }}">
            <input type="hidden" name="year" value="{{ $year }}">
            <button type="submit" class="btn btn-soft-primary btn-sm">📋 Sao chép hạn mức từ tháng trước</button>
        </form>
    </div>

    <div class="grid-12">
        <div class="card col-span-4">
            <h2 class="card-title">Thiết lập hạn mức mới</h2>
            <p class="card-subtitle" style="margin-bottom:18px;">Đặt giới hạn chi tiêu cho tháng {{ sprintf('%02d/%d', $month, $year) }} và nhận cảnh báo sớm.</p>

            <form method="POST" action="{{ route('budgets.store') }}" class="form-stack">
                @csrf
                <input type="hidden" name="month" value="{{ $month }}">
                <input type="hidden" name="year" value="{{ $year }}">

                <div class="form-group">
                    <label for="category_id" class="form-label-xs">Phạm vi áp dụng *</label>
                    <select id="category_id" name="category_id" class="form-control">
                        <option value="overall" @disabled($hasOverallBudget)>
                            🎯 Tổng ngân sách toàn tháng {{ $hasOverallBudget ? '(Đã thiết lập)' : '' }}
                        </option>
                        @foreach ($expenseCategories as $cat)
                            @php $alreadySet = in_array($cat->id, $budgetedCategoryIds, true); @endphp
                            <option value="{{ $cat->id }}" @selected((int) old('category_id') === $cat->id) @disabled($alreadySet)>
                                {{ $cat->icon }} {{ $cat->name }} {{ $alreadySet ? '(Đã đặt)' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="amount_limit" class="form-label-xs">Hạn mức tối đa (VNĐ) *</label>
                    <input id="amount_limit" name="amount_limit" type="number" min="1000" step="10000" required value="{{ old('amount_limit') }}" placeholder="Ví dụ: 5000000" class="form-control" style="font-weight:700;">
                    @error('amount_limit')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <div class="flex-between">
                        <label for="alert_threshold" class="form-label-xs">Ngưỡng cảnh báo sớm (%) *</label>
                        <strong id="thresholdVal" class="text-primary" style="font-size:12.5px;">{{ old('alert_threshold', 80) }}%</strong>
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
                        class="range-slider"
                    >
                    <p class="form-hint">Cảnh báo vàng khi đạt ngưỡng này và cảnh báo đỏ khi vượt 100%.</p>
                    @error('alert_threshold')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="note" class="form-label-xs">Ghi chú mục tiêu</label>
                    <input id="note" name="note" type="text" value="{{ old('note') }}" placeholder="Ví dụ: Tiết kiệm mua sắm không cần thiết..." class="form-control">
                </div>

                <button type="submit" class="btn btn-primary btn-block">+ Lưu hạn mức ngân sách</button>
            </form>
        </div>

        <div class="col-span-8 budget-col-stack">
            <div class="grid-3">
                <div class="card card-compact">
                    <p class="kpi-label">Tổng chi thực tế tháng {{ $month }}</p>
                    <p class="kpi-value" style="font-size:20px; margin-top:6px;">{{ number_format($evaluation['total_spent'], 0, ',', '.') }} ₫</p>
                </div>
                <div class="card card-compact">
                    <p class="kpi-label">Mục vượt ngân sách</p>
                    <p class="kpi-value {{ $evaluation['exceeded_count'] > 0 ? 'text-red' : 'text-green' }}" style="font-size:20px; margin-top:6px;">
                        {{ $evaluation['exceeded_count'] }} mục
                    </p>
                </div>
                <div class="card card-compact">
                    <p class="kpi-label">Mục sắp chạm ngưỡng</p>
                    <p class="kpi-value {{ $evaluation['warning_count'] > 0 ? 'text-amber' : '' }}" style="font-size:20px; margin-top:6px;">
                        {{ $evaluation['warning_count'] }} mục
                    </p>
                </div>
            </div>

            @if ($evaluation['overall'])
                @php
                    $ov = $evaluation['overall'];
                    $ovClass = $ov['status'] === 'exceeded' ? 'is-exceeded' : ($ov['status'] === 'warning' ? 'is-warning' : '');
                    $ovBar = $ov['status'] === 'safe' ? 'primary' : $ov['status'];
                @endphp
                <div class="budget-hero {{ $ovClass }}">
                    <div class="flex-between" style="margin-bottom:14px;">
                        <div>
                            <div class="flex-row">
                                <span style="font-size:20px;">🎯</span>
                                <h3 class="card-title">Tổng ngân sách chi tiêu tháng {{ sprintf('%02d/%d', $month, $year) }}</h3>
                                @if ($ov['status'] === 'exceeded')
                                    <span class="badge badge-red">🚨 Đã vượt hạn mức</span>
                                @elseif ($ov['status'] === 'warning')
                                    <span class="badge badge-amber">⚠️ Chạm ngưỡng cảnh báo ({{ $ov['threshold'] }}%)</span>
                                @else
                                    <span class="badge badge-green">An toàn</span>
                                @endif
                            </div>
                            @if ($ov['note'])
                                <p class="card-subtitle" style="margin-top:4px;">{{ $ov['note'] }}</p>
                            @endif
                        </div>

                        <div class="table-actions">
                            <a href="{{ route('budgets.edit', $ov['budget']) }}" class="btn btn-outline btn-sm">Sửa</a>
                            <form method="POST" action="{{ route('budgets.destroy', $ov['budget']) }}" onsubmit="return confirm('Xóa hạn mức tổng tháng này?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Xóa</button>
                            </form>
                        </div>
                    </div>

                    <div class="progress-track lg">
                        <div class="progress-fill {{ $ovBar }}" style="width: {{ $ov['bar_width'] }}%"></div>
                    </div>

                    <div class="budget-hero-foot">
                        <span>Đã chi: <strong>{{ number_format($ov['spent'], 0, ',', '.') }} ₫</strong> ({{ $ov['percentage'] }}%)</span>
                        <span>Hạn mức: <strong>{{ number_format($ov['limit'], 0, ',', '.') }} ₫</strong></span>
                        @if ($ov['status'] === 'exceeded')
                            <strong class="text-red">Vượt mức: +{{ number_format($ov['exceeded_amount'], 0, ',', '.') }} ₫</strong>
                        @else
                            <strong class="text-green">Còn lại: {{ number_format($ov['remaining'], 0, ',', '.') }} ₫</strong>
                        @endif
                    </div>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Hạn mức theo từng danh mục chi tiêu ({{ count($evaluation['categories']) }})</h3>
                </div>

                @if ($evaluation['categories'] === [])
                    <div class="empty-state">
                        <p>Chưa có hạn mức danh mục nào cho tháng {{ sprintf('%02d/%d', $month, $year) }}. Hãy thêm hạn mức ở biểu mẫu bên trái!</p>
                    </div>
                @else
                    <div class="grid-2">
                        @foreach ($evaluation['categories'] as $item)
                            @php
                                $itemClass = $item['status'] === 'exceeded' ? 'is-exceeded' : ($item['status'] === 'warning' ? 'is-warning' : '');
                                $pctColor = $item['status'] === 'exceeded' ? 'text-red' : ($item['status'] === 'warning' ? 'text-amber' : 'text-green');
                            @endphp
                            <div class="budget-cat-card {{ $itemClass }}">
                                <div class="flex-between" style="align-items:flex-start;">
                                    <div class="flex-row" style="min-width:0;">
                                        <span class="tx-icon-box" style="width:38px; height:38px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:18px; background-color: {{ $item['color'] . '20' }};">
                                            {{ $item['icon'] }}
                                        </span>
                                        <div style="min-width:0;">
                                            <p style="font-size:14px; font-weight:700;" class="truncate">{{ $item['label'] }}</p>
                                            <p class="form-hint">Ngưỡng cảnh báo: {{ $item['threshold'] }}%</p>
                                        </div>
                                    </div>

                                    <div class="table-actions">
                                        <a href="{{ route('budgets.edit', $item['budget']) }}" class="btn btn-outline btn-sm">Sửa</a>
                                        <form method="POST" action="{{ route('budgets.destroy', $item['budget']) }}" onsubmit="return confirm('Xóa hạn mức danh mục {{ $item['label'] }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Xóa</button>
                                        </form>
                                    </div>
                                </div>

                                <div>
                                    <div class="flex-between" style="font-size:12px; margin-bottom:6px;">
                                        <strong>{{ number_format($item['spent'], 0, ',', '.') }} ₫ / {{ number_format($item['limit'], 0, ',', '.') }} ₫</strong>
                                        <strong class="{{ $pctColor }}">{{ $item['percentage'] }}%</strong>
                                    </div>
                                    <div class="progress-track">
                                        <div class="progress-fill {{ $item['status'] }}" style="width: {{ $item['bar_width'] }}%"></div>
                                    </div>
                                </div>

                                <div class="flex-between" style="font-size:12px;">
                                    @if ($item['status'] === 'exceeded')
                                        <strong class="text-red">🚨 Vượt +{{ number_format($item['exceeded_amount'], 0, ',', '.') }} ₫</strong>
                                    @elseif ($item['status'] === 'warning')
                                        <strong class="text-amber">⚠️ Còn lại {{ number_format($item['remaining'], 0, ',', '.') }} ₫</strong>
                                    @else
                                        <span class="text-green" style="font-weight:600;">✅ Còn dư {{ number_format($item['remaining'], 0, ',', '.') }} ₫</span>
                                    @endif

                                    @if ($item['note'])
                                        <span class="text-muted truncate" style="max-width:140px;" title="{{ $item['note'] }}">{{ $item['note'] }}</span>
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
