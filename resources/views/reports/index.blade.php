@extends('layouts.app', [
    'title' => 'Báo cáo & Xuất dữ liệu chi tiêu',
    'header' => 'Phân tích & Xuất báo cáo chi tiêu theo thời gian',
])

@push('styles')
<style>
    .report-filter-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 12px;
        padding-top: 14px;
        border-top: 1px solid var(--bg-muted);
    }

    @media (min-width: 640px) {
        .report-filter-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (min-width: 1024px) {
        .report-filter-grid { grid-template-columns: repeat(6, 1fr); }
        .report-span-6 { grid-column: span 6; }
    }

    .preset-btn {
        border: none;
        border-radius: 8px;
        background: var(--bg-muted);
        color: var(--ink-soft);
        padding: 5px 10px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .preset-btn:hover {
        background: var(--primary-soft);
        color: var(--primary);
    }

    .bar-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .sum-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid var(--bg-muted);
        font-size: 13.5px;
        color: var(--ink-soft);
    }

    .sum-row:last-child { border-bottom: none; }
    .sum-row b { font-weight: 700; color: var(--ink); }
</style>
@endpush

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

    <div class="card card-compact">
        <div class="flex-between" style="margin-bottom:14px;">
            <div>
                <h2 class="card-title">Kỳ báo cáo: {{ $startFormatted }} — {{ $endFormatted }} ({{ $daysCount }} ngày)</h2>
                <p class="card-subtitle">Chọn khoảng thời gian bất kỳ để phân tích cơ cấu thu chi và tải báo cáo</p>
            </div>

            <div class="flex-row">
                <a href="{{ route('reports.export_csv', $exportQuery) }}" class="btn btn-success btn-sm">📥 Xuất báo cáo Excel (CSV)</a>
                <a href="{{ route('reports.print', $exportQuery) }}" target="_blank" class="btn btn-outline btn-sm">🖨️ Bản in / Xuất PDF</a>
            </div>
        </div>

        <form method="GET" action="{{ route('reports.index') }}" id="reportFilterForm" class="report-filter-grid">
            <div class="form-group">
                <label class="form-label-xs">Từ ngày</label>
                <input id="reportStartDate" type="date" name="start_date" value="{{ $startDate }}" class="form-control">
            </div>

            <div class="form-group">
                <label class="form-label-xs">Đến ngày</label>
                <input id="reportEndDate" type="date" name="end_date" value="{{ $endDate }}" class="form-control">
            </div>

            <div class="form-group">
                <label class="form-label-xs">Loại giao dịch</label>
                <select name="type" class="form-control">
                    <option value="">Thu &amp; Chi</option>
                    <option value="expense" @selected($selectedType === 'expense')>Chỉ khoản chi</option>
                    <option value="income" @selected($selectedType === 'income')>Chỉ khoản thu</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label-xs">Danh mục</label>
                <select name="category_id" class="form-control">
                    <option value="">Tất cả danh mục</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected($selectedCategoryId === $cat->id)>
                            {{ $cat->icon }} {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label-xs">Thanh toán</label>
                <select name="payment_method" class="form-control">
                    <option value="">Tất cả phương thức</option>
                    @foreach ($paymentMethods as $pm)
                        <option value="{{ $pm->value }}" @selected($selectedPaymentMethod === $pm->value)>
                            {{ $pm->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="display:flex; align-items:flex-end;">
                <button type="submit" class="btn btn-dark btn-block">Phân tích</button>
            </div>

            <div class="report-span-6 flex-row" style="padding-top:4px;">
                <span class="form-label-xs">Chọn nhanh:</span>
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
                        class="preset-btn"
                        onclick="document.getElementById('reportStartDate').value='{{ $preset['start'] }}'; document.getElementById('reportEndDate').value='{{ $preset['end'] }}'; document.getElementById('reportFilterForm').submit();"
                    >
                        {{ $preset['label'] }}
                    </button>
                @endforeach
            </div>
        </form>
    </div>

    <div class="grid-4">
        <div class="card">
            <p class="kpi-label">Tổng thu trong kỳ</p>
            <p class="kpi-value text-green">+{{ number_format($totalIncome, 0, ',', '.') }} ₫</p>
            <p class="kpi-meta">{{ count($incomeByCategory) }} nhóm nguồn thu</p>
        </div>

        <div class="card">
            <p class="kpi-label">Tổng chi trong kỳ</p>
            <p class="kpi-value text-red">-{{ number_format($totalExpense, 0, ',', '.') }} ₫</p>
            <p class="kpi-meta">TB {{ number_format($avgDailyExpense, 0, ',', '.') }} ₫ / ngày</p>
        </div>

        <div class="card">
            <p class="kpi-label">Số dư ròng (Thu - Chi)</p>
            <p class="kpi-value {{ $netBalance < 0 ? 'text-red' : '' }}">
                {{ $netBalance >= 0 ? '+' : '' }}{{ number_format($netBalance, 0, ',', '.') }} ₫
            </p>
            <p class="kpi-meta">{{ $transactions->count() }} giao dịch phát sinh</p>
        </div>

        <div class="card">
            <p class="kpi-label">Khoản chi lớn nhất</p>
            @if ($largestExpense)
                <p class="kpi-value" style="font-size:20px;">{{ number_format((float) $largestExpense->amount, 0, ',', '.') }} ₫</p>
                <p class="kpi-meta truncate" title="{{ $largestExpense->title }}">
                    {{ $largestExpense->title }} ({{ $largestExpense->transaction_date->format('d/m') }})
                </p>
            @else
                <p class="kpi-value text-muted" style="font-size:16px;">Chưa có dữ liệu</p>
            @endif
        </div>
    </div>

    <div class="grid-12">
        <div class="card col-span-7">
            <h3 class="card-title" style="margin-bottom:16px;">Thống kê chi tiêu theo danh mục</h3>

            @if ($expenseByCategory === [])
                <div class="empty-state">Không có dữ liệu chi tiêu trong khoảng thời gian này.</div>
            @else
                <div class="bar-list">
                    @foreach ($expenseByCategory as $row)
                        <div>
                            <div class="flex-between" style="font-size:13.5px; margin-bottom:6px;">
                                <span style="font-weight:600;">
                                    {{ $row['icon'] }} {{ $row['name'] }}
                                    <span class="text-muted" style="font-size:12px; font-weight:400;">({{ $row['count'] }} giao dịch)</span>
                                </span>
                                <strong>
                                    {{ number_format($row['total'], 0, ',', '.') }} ₫
                                    <span class="text-muted" style="font-size:12px;">({{ $row['percentage'] }}%)</span>
                                </strong>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill" style="width: {{ min(100, $row['percentage']) }}%; background-color: {{ $row['color'] }}"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="col-span-5" style="display:flex; flex-direction:column; gap:20px;">
            <div class="card">
                <h3 class="card-title" style="margin-bottom:12px;">Thống kê nguồn thu nhập</h3>
                @if ($incomeByCategory === [])
                    <p class="text-muted text-center" style="padding:16px 0;">Không có khoản thu trong kỳ này.</p>
                @else
                    <div>
                        @foreach ($incomeByCategory as $row)
                            <div class="sum-row">
                                <span>{{ $row['icon'] }} {{ $row['name'] }}</span>
                                <strong class="text-green">+{{ number_format($row['total'], 0, ',', '.') }} ₫ ({{ $row['percentage'] }}%)</strong>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="card">
                <h3 class="card-title" style="margin-bottom:12px;">Chi tiêu theo phương thức thanh toán</h3>
                @if ($byPaymentMethod === [])
                    <p class="text-muted text-center" style="padding:16px 0;">Chưa có dữ liệu.</p>
                @else
                    <div>
                        @foreach ($byPaymentMethod as $pm)
                            <div class="sum-row">
                                <span>{{ $pm['label'] }} ({{ $pm['count'] }})</span>
                                <b>{{ number_format($pm['total'], 0, ',', '.') }} ₫ ({{ $pm['percentage'] }}%)</b>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="card card-flush">
        <div style="padding:16px 20px; border-bottom:1px solid var(--bg-muted);">
            <h3 class="card-title">Chi tiết giao dịch trong kỳ báo cáo ({{ $transactions->count() }})</h3>
        </div>

        @if ($transactions->isEmpty())
            <div class="empty-state">Không có giao dịch nào trong khoảng thời gian đã chọn.</div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Ngày</th>
                            <th>Loại</th>
                            <th>Danh mục</th>
                            <th>Nội dung</th>
                            <th>Thanh toán</th>
                            <th class="text-right">Số tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transactions as $idx => $tx)
                            <tr>
                                <td class="text-muted">{{ $idx + 1 }}</td>
                                <td class="nowrap text-muted">{{ $tx->transaction_date->format('d/m/Y') }}</td>
                                <td class="nowrap">
                                    @if ($tx->type->value === 'income')
                                        <span class="badge badge-green">Khoản thu</span>
                                    @else
                                        <span class="badge badge-red">Khoản chi</span>
                                    @endif
                                </td>
                                <td class="nowrap" style="font-weight:600;">{{ $tx->category?->icon }} {{ $tx->category?->name }}</td>
                                <td>{{ $tx->title }}</td>
                                <td class="nowrap text-muted" style="font-size:12px;">{{ $tx->payment_method->label() }}</td>
                                <td class="nowrap text-right {{ $tx->type->value === 'income' ? 'text-green' : 'text-red' }}" style="font-weight:700;">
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
