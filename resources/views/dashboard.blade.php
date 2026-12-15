@extends('layouts.app', [
    'title' => 'Tổng quan tháng ' . sprintf('%02d/%d', $month, $year),
    'header' => 'Bảng điều khiển & Phân tích tháng ' . sprintf('%02d/%d', $month, $year),
])

@push('styles')
<style>
    .period-select { width: auto; min-width: 112px; }

    .alert-panel {
        border-radius: var(--radius-lg);
        padding: 20px;
        border: 1px solid var(--amber-border);
        background: var(--amber-soft);
        box-shadow: var(--shadow-sm);
    }

    .alert-panel.is-danger {
        background: var(--red-soft);
        border-color: var(--red-border);
    }

    .alert-panel-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
    }

    .alert-panel-title {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .alert-panel-title h3 { font-size: 14px; font-weight: 700; color: var(--amber-dark); }
    .alert-panel-title p { font-size: 12px; color: var(--amber-dark); margin-top: 2px; }
    .alert-panel.is-danger .alert-panel-title h3 { color: #881337; }
    .alert-panel.is-danger .alert-panel-title p { color: #be123c; }

    .alert-item {
        background: rgba(255, 255, 255, 0.92);
        border: 1px solid var(--amber-border);
        border-radius: 12px;
        padding: 12px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .alert-item.is-exceeded { border-color: var(--red-border); }

    .alert-item-left {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .alert-item-name { font-size: 13.5px; font-weight: 600; color: var(--ink); }
    .alert-item-meta { font-size: 12px; color: var(--ink-soft); }

    .chart-legend {
        display: flex;
        align-items: center;
        gap: 16px;
        font-size: 12px;
        font-weight: 600;
        color: var(--ink-soft);
    }

    .legend-dot {
        display: inline-block;
        width: 11px;
        height: 11px;
        border-radius: 3px;
        margin-right: 5px;
        vertical-align: middle;
    }

    .trend-tooltip {
        margin-bottom: 10px;
        border-radius: 10px;
        background: var(--bg-sidebar);
        color: #ffffff;
        padding: 8px 14px;
        font-size: 12px;
        font-weight: 500;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .trend-tooltip.is-hidden { display: none; }

    .donut-layout {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 18px;
    }

    .donut-wrap {
        position: relative;
        width: 192px;
        height: 192px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .donut-center {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        pointer-events: none;
        padding: 0 24px;
    }

    .donut-center-label { font-size: 11px; color: var(--ink-muted); }
    .donut-center-val { font-size: 12.5px; font-weight: 700; color: var(--ink); margin-top: 2px; }

    .cat-breakdown-list {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 9px;
        max-height: 224px;
        overflow-y: auto;
        padding-right: 4px;
    }

    .cat-breakdown-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        font-size: 12.5px;
    }

    .cat-breakdown-left {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
    }

    .cat-dot {
        width: 11px;
        height: 11px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .cat-breakdown-right {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }

    .pct-pill {
        background: var(--bg-muted);
        color: var(--ink-soft);
        border-radius: 6px;
        padding: 2px 6px;
        font-size: 11px;
        font-weight: 700;
        min-width: 46px;
        text-align: right;
    }

    .budget-mini-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .budget-mini-card {
        border: 1px solid var(--bg-muted);
        background: #f8fafc;
        border-radius: 12px;
        padding: 13px 14px;
    }

    .budget-mini-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 8px;
        font-size: 13.5px;
        font-weight: 600;
    }

    .budget-mini-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 12px;
        color: var(--ink-muted);
        margin-top: 7px;
    }

    .tx-list {
        display: flex;
        flex-direction: column;
    }

    .tx-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid var(--bg-muted);
    }

    .tx-row:last-child { border-bottom: none; }

    .tx-row-left {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .tx-icon-box {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .tx-title { font-size: 13.5px; font-weight: 600; color: var(--ink); }
    .tx-meta { font-size: 12px; color: var(--ink-muted); margin-top: 2px; }
    .tx-amount { font-size: 14px; font-weight: 700; white-space: nowrap; }
</style>
@endpush

@section('content')
    <!-- Month/Year Filter Bar -->
    <div class="card card-compact flex-between">
        <div>
            <h2 class="card-title">Kỳ theo dõi: Tháng {{ sprintf('%02d/%d', $month, $year) }}</h2>
            <p class="card-subtitle">Theo dõi dòng tiền, tiến độ ngân sách và biểu đồ phân tích chi tiêu</p>
        </div>

        <form method="GET" action="{{ route('dashboard') }}" class="flex-row">
            <select name="month" aria-label="Chọn tháng" class="form-control period-select">
                @for ($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" @selected($m === $month)>Tháng {{ $m }}</option>
                @endfor
            </select>

            <select name="year" aria-label="Chọn năm" class="form-control period-select">
                @for ($y = now()->year - 3; $y <= now()->year + 2; $y++)
                    <option value="{{ $y }}" @selected($y === $year)>Năm {{ $y }}</option>
                @endfor
            </select>

            <button type="submit" class="btn btn-dark">Xem kỳ này</button>
        </form>
    </div>

    <!-- Budget Alerts Banner -->
    @if ($budgetEvaluation['alerts'] !== [])
        <div class="alert-panel {{ $budgetEvaluation['exceeded_count'] > 0 ? 'is-danger' : '' }}">
            <div class="alert-panel-head">
                <div class="alert-panel-title">
                    <span style="font-size:20px;">{{ $budgetEvaluation['exceeded_count'] > 0 ? '🚨' : '⚠️' }}</span>
                    <div>
                        <h3>Cảnh báo ngân sách tháng {{ sprintf('%02d/%d', $month, $year) }}</h3>
                        <p>
                            Có {{ $budgetEvaluation['exceeded_count'] }} mục vượt hạn mức và {{ $budgetEvaluation['warning_count'] }} mục sắp chạm ngưỡng giới hạn.
                        </p>
                    </div>
                </div>
                <a href="{{ route('budgets.index', ['month' => $month, 'year' => $year]) }}" class="btn btn-outline btn-sm">
                    Điều chỉnh hạn mức →
                </a>
            </div>

            <div class="grid-2">
                @foreach ($budgetEvaluation['alerts'] as $alert)
                    <div class="alert-item {{ $alert['status'] === 'exceeded' ? 'is-exceeded' : '' }}">
                        <div class="alert-item-left">
                            <span style="font-size:18px;">{{ $alert['icon'] }}</span>
                            <div style="min-width:0;">
                                <p class="alert-item-name truncate">{{ $alert['label'] }}</p>
                                <p class="alert-item-meta">
                                    Đã chi <strong>{{ number_format($alert['spent'], 0, ',', '.') }} ₫</strong>
                                    / {{ number_format($alert['limit'], 0, ',', '.') }} ₫
                                </p>
                            </div>
                        </div>
                        @if ($alert['status'] === 'exceeded')
                            <span class="badge badge-red">Vượt +{{ number_format($alert['exceeded_amount'], 0, ',', '.') }} ₫</span>
                        @else
                            <span class="badge badge-amber">Đạt {{ $alert['percentage'] }}%</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- 4 KPI Summary Cards -->
    <div class="grid-4">
        <div class="card">
            <div class="kpi-top">
                <span class="kpi-label">Tổng thu tháng</span>
                <span class="kpi-icon green">📥</span>
            </div>
            <p class="kpi-value text-green">+{{ number_format($totalIncome, 0, ',', '.') }} ₫</p>
            <p class="kpi-meta">Thu nhập ghi nhận trong tháng {{ $month }}/{{ $year }}</p>
        </div>

        <div class="card">
            <div class="kpi-top">
                <span class="kpi-label">Tổng chi tháng</span>
                <span class="kpi-icon red">📤</span>
            </div>
            <p class="kpi-value text-red">-{{ number_format($totalExpense, 0, ',', '.') }} ₫</p>
            <p class="kpi-meta">
                @if ($expenseChangePercent !== null)
                    <strong class="{{ $expenseChangePercent > 0 ? 'text-red' : 'text-green' }}">
                        {{ $expenseChangePercent > 0 ? '+' : '' }}{{ $expenseChangePercent }}%
                    </strong>
                    so với tháng {{ $prevPeriod->format('m/Y') }}
                @else
                    Chưa có dữ liệu chi tháng trước
                @endif
            </p>
        </div>

        <div class="card">
            <div class="kpi-top">
                <span class="kpi-label">Số dư ròng</span>
                <span class="kpi-icon primary">⚖️</span>
            </div>
            <p class="kpi-value {{ $netBalance < 0 ? 'text-red' : '' }}">
                {{ $netBalance >= 0 ? '+' : '' }}{{ number_format($netBalance, 0, ',', '.') }} ₫
            </p>
            <p class="kpi-meta">
                Tỷ lệ tiết kiệm:
                <strong class="{{ $savingsRate >= 20 ? 'text-green' : ($savingsRate >= 0 ? 'text-amber' : 'text-red') }}">
                    {{ $savingsRate }}%
                </strong>
            </p>
        </div>

        <div class="card">
            <div class="kpi-top">
                <span class="kpi-label">Ngân sách tháng</span>
                <span class="kpi-icon amber">🎯</span>
            </div>
            @if ($budgetEvaluation['overall'])
                @php $overall = $budgetEvaluation['overall']; @endphp
                <p class="kpi-value {{ $overall['status'] === 'exceeded' ? 'text-red' : ($overall['status'] === 'warning' ? 'text-amber' : '') }}">
                    {{ $overall['percentage'] }}%
                </p>
                <p class="kpi-meta">Hạn mức tổng: {{ number_format($overall['limit'], 0, ',', '.') }} ₫</p>
            @else
                <p class="kpi-value" style="font-size:18px;">{{ count($budgetEvaluation['categories']) }} danh mục</p>
                <p class="kpi-meta">
                    <a href="{{ route('budgets.index', ['month' => $month, 'year' => $year]) }}" class="link-primary">Thiết lập hạn mức tổng →</a>
                </p>
            @endif
        </div>
    </div>

    <!-- Main Charts Row -->
    <div class="grid-12">
        <div class="card col-span-7">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Biểu đồ Thu - Chi 6 tháng gần nhất</h3>
                    <p class="card-subtitle">So sánh xu hướng thu nhập và chi tiêu theo từng tháng</p>
                </div>
                <div class="chart-legend">
                    <span><span class="legend-dot" style="background:#10b981;"></span>Thu nhập</span>
                    <span><span class="legend-dot" style="background:#f43f5e;"></span>Chi tiêu</span>
                </div>
            </div>

            <div id="trendTooltip" class="trend-tooltip is-hidden"></div>
            <div id="monthlyTrendChart" style="width:100%;"></div>
        </div>

        <div class="card col-span-5">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Cơ cấu chi tiêu theo danh mục</h3>
                    <p class="card-subtitle">Tỷ trọng các nhóm chi trong tháng {{ sprintf('%02d/%d', $month, $year) }}</p>
                </div>
            </div>

            @if ($categoryBreakdown === [])
                <div class="empty-state">
                    <div class="empty-state-icon">📉</div>
                    <p class="empty-state-title">Chưa có khoản chi nào trong tháng này</p>
                    <a href="{{ route('transactions.create', ['type' => 'expense']) }}" class="link-primary" style="display:inline-block; margin-top:10px;">
                        + Ghi nhận khoản chi đầu tiên
                    </a>
                </div>
            @else
                <div class="donut-layout">
                    <div id="categoryDonutChart" class="donut-wrap"></div>

                    <div class="cat-breakdown-list">
                        @foreach ($categoryBreakdown as $cat)
                            <div class="cat-breakdown-row">
                                <div class="cat-breakdown-left">
                                    <span class="cat-dot" style="background-color: {{ $cat['color'] }}"></span>
                                    <span class="truncate">{{ $cat['icon'] }} {{ $cat['name'] }}</span>
                                </div>
                                <div class="cat-breakdown-right">
                                    <strong>{{ number_format($cat['total'], 0, ',', '.') }} ₫</strong>
                                    <span class="pct-pill">{{ $cat['percentage'] }}%</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Daily Spending Chart -->
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title">Biến động chi tiêu theo ngày trong tháng {{ sprintf('%02d/%d', $month, $year) }}</h3>
                <p class="card-subtitle">Nhận diện những ngày phát sinh chi tiêu cao điểm</p>
            </div>
            <span id="dailyHoverInfo" class="link-primary">Di chuột lên cột ngày để xem số tiền</span>
        </div>
        <div id="dailyExpenseChart" style="width:100%;"></div>
    </div>

    <!-- Bottom Row: Budget Progress & Recent Transactions -->
    <div class="grid-12">
        <div class="card col-span-5">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Tiến độ hạn mức ngân sách</h3>
                    <p class="card-subtitle">Theo dõi chi thực tế so với kế hoạch</p>
                </div>
                <a href="{{ route('budgets.index', ['month' => $month, 'year' => $year]) }}" class="link-primary">Quản lý →</a>
            </div>

            @if ($budgetEvaluation['items'] === [])
                <div class="empty-state">
                    <p>Chưa đặt hạn mức ngân sách cho tháng {{ $month }}/{{ $year }}.</p>
                    <a href="{{ route('budgets.index', ['month' => $month, 'year' => $year]) }}" class="btn btn-soft-primary btn-sm" style="margin-top:12px;">
                        + Lập kế hoạch chi tiêu
                    </a>
                </div>
            @else
                <div class="budget-mini-list">
                    @foreach ($budgetEvaluation['items'] as $item)
                        @php
                            $badgeClass = match ($item['status']) {
                                'exceeded' => 'badge-red',
                                'warning' => 'badge-amber',
                                default => 'badge-green',
                            };
                        @endphp
                        <div class="budget-mini-card">
                            <div class="budget-mini-top">
                                <span class="truncate">{{ $item['icon'] }} {{ $item['label'] }}</span>
                                <span class="badge {{ $badgeClass }}">{{ $item['percentage'] }}%</span>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill {{ $item['status'] }}" style="width: {{ $item['bar_width'] }}%"></div>
                            </div>
                            <div class="budget-mini-foot">
                                <span>Đã chi: <strong style="color:var(--ink);">{{ number_format($item['spent'], 0, ',', '.') }} ₫</strong></span>
                                <span>Hạn mức: {{ number_format($item['limit'], 0, ',', '.') }} ₫</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="card col-span-7">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Giao dịch gần đây trong kỳ</h3>
                    <p class="card-subtitle">Các khoản thu và chi mới nhất tháng {{ sprintf('%02d/%d', $month, $year) }}</p>
                </div>
                <a href="{{ route('transactions.index') }}" class="link-primary">Xem tất cả →</a>
            </div>

            @if ($recentTransactions->isEmpty())
                <div class="empty-state">
                    <p>Chưa có giao dịch nào được ghi nhận trong kỳ này.</p>
                </div>
            @else
                <div class="tx-list">
                    @foreach ($recentTransactions as $tx)
                        <div class="tx-row">
                            <div class="tx-row-left">
                                <span class="tx-icon-box" style="background-color: {{ ($tx->category?->color ?? '#6366f1') . '1A' }}">
                                    {{ $tx->category?->icon ?? '💳' }}
                                </span>
                                <div style="min-width:0;">
                                    <p class="tx-title truncate">{{ $tx->title }}</p>
                                    <p class="tx-meta">
                                        {{ $tx->transaction_date->format('d/m/Y') }}
                                        · {{ $tx->category?->name ?? 'Khác' }}
                                        · {{ $tx->payment_method->label() }}
                                    </p>
                                </div>
                            </div>
                            <span class="tx-amount {{ $tx->type->value === 'income' ? 'text-green' : 'text-red' }}">
                                {{ $tx->type->value === 'income' ? '+' : '-' }}{{ number_format((float) $tx->amount, 0, ',', '.') }} ₫
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const formatVnd = (n) => new Intl.NumberFormat('vi-VN').format(Math.round(n)) + ' ₫';

        const monthlyTrend = {{ Js::from($monthlyTrend) }};
        const trendContainer = document.getElementById('monthlyTrendChart');
        const trendTooltip = document.getElementById('trendTooltip');

        if (trendContainer && monthlyTrend.length > 0) {
            const maxVal = Math.max(1000000, ...monthlyTrend.map(item => Math.max(item.income, item.expense)));
            const svgW = 620, svgH = 230, padLeft = 58, padRight = 16, padTop = 16, padBottom = 34;
            const chartW = svgW - padLeft - padRight, chartH = svgH - padTop - padBottom;

            let svg = `<svg viewBox="0 0 ${svgW} ${svgH}" style="width:100%;height:auto;overflow:visible;" role="img" aria-label="Biểu đồ thu chi 6 tháng">`;
            for (let i = 0; i <= 4; i++) {
                const ratio = i / 4;
                const y = padTop + chartH - ratio * chartH;
                const valMillions = ((maxVal * ratio) / 1000000).toFixed(maxVal >= 10000000 ? 0 : 1);
                svg += `<line x1="${padLeft}" y1="${y}" x2="${svgW - padRight}" y2="${y}" stroke="#e2e8f0" stroke-dasharray="3 3" />`;
                svg += `<text x="${padLeft - 8}" y="${y + 4}" text-anchor="end" fill="#64748b" font-size="11">${valMillions}tr</text>`;
            }

            const slotW = chartW / monthlyTrend.length;
            const barW = Math.min(24, slotW * 0.3);

            monthlyTrend.forEach((item, idx) => {
                const centerX = padLeft + idx * slotW + slotW / 2;
                const incH = Math.max(2, (item.income / maxVal) * chartH);
                const expH = Math.max(2, (item.expense / maxVal) * chartH);
                svg += `
                    <g style="cursor:pointer;" class="trend-bar-group" data-idx="${idx}">
                        <rect x="${centerX - barW - 2}" y="${padTop}" width="${barW * 2 + 4}" height="${chartH}" fill="transparent" />
                        <rect x="${centerX - barW - 2}" y="${padTop + chartH - incH}" width="${barW}" height="${incH}" rx="4" fill="#10b981" />
                        <rect x="${centerX + 2}" y="${padTop + chartH - expH}" width="${barW}" height="${expH}" rx="4" fill="#f43f5e" />
                        <text x="${centerX}" y="${svgH - 10}" text-anchor="middle" fill="#475569" font-size="11" font-weight="600">${item.label}</text>
                    </g>`;
            });

            svg += `</svg>`;
            trendContainer.innerHTML = svg;

            trendContainer.querySelectorAll('.trend-bar-group').forEach((group) => {
                group.addEventListener('mouseenter', () => {
                    const item = monthlyTrend[Number(group.dataset.idx)];
                    if (!item || !trendTooltip) return;
                    trendTooltip.classList.remove('is-hidden');
                    trendTooltip.innerHTML = `
                        <strong>${item.full_label}</strong>
                        <span style="color:#6ee7b7;">Thu: +${formatVnd(item.income)}</span>
                        <span style="color:#fda4af;">Chi: -${formatVnd(item.expense)}</span>
                        <span style="color:#c7d2fe;">Ròng: ${formatVnd(item.net)}</span>
                    `;
                });
            });
        }

        const categoryBreakdown = {{ Js::from($categoryBreakdown) }};
        const donutContainer = document.getElementById('categoryDonutChart');
        const totalExpense = {{ Js::from($totalExpense) }};

        if (donutContainer && categoryBreakdown.length > 0 && totalExpense > 0) {
            const radius = 68, circumference = 2 * Math.PI * radius;
            let accumulatedPercent = 0, circles = '';
            categoryBreakdown.forEach((cat) => {
                const pct = cat.total / totalExpense;
                const dash = pct * circumference;
                const offset = -accumulatedPercent * circumference;
                accumulatedPercent += pct;
                circles += `<circle cx="96" cy="96" r="${radius}" fill="transparent" stroke="${cat.color}" stroke-width="24" stroke-dasharray="${dash} ${circumference}" stroke-dashoffset="${offset}" transform="rotate(-90 96 96)"><title>${cat.name}: ${formatVnd(cat.total)} (${cat.percentage}%)</title></circle>`;
            });
            donutContainer.innerHTML = `
                <svg viewBox="0 0 192 192" width="192" height="192" role="img" aria-label="Biểu đồ cơ cấu chi tiêu">
                    <circle cx="96" cy="96" r="${radius}" fill="transparent" stroke="#f1f5f9" stroke-width="24" />
                    ${circles}
                </svg>
                <div class="donut-center">
                    <span class="donut-center-label">Tổng chi</span>
                    <span class="donut-center-val">${formatVnd(totalExpense)}</span>
                </div>`;
        }

        const dailyExpenses = {{ Js::from($dailyExpenses) }};
        const dailyContainer = document.getElementById('dailyExpenseChart');
        const dailyInfo = document.getElementById('dailyHoverInfo');

        if (dailyContainer && dailyExpenses.length > 0) {
            const maxDayVal = Math.max(100000, ...dailyExpenses.map(d => d.amount));
            const w = 900, h = 135, topPad = 12, bottomPad = 24, usableH = h - topPad - bottomPad;
            const colW = w / dailyExpenses.length;
            let bars = '';
            dailyExpenses.forEach((d, idx) => {
                const barH = d.amount > 0 ? Math.max(5, (d.amount / maxDayVal) * usableH) : 2;
                const showDayLabel = (d.day === 1 || d.day % 5 === 0 || d.day === dailyExpenses.length);
                bars += `
                    <g class="daily-bar" style="cursor:pointer;" data-idx="${idx}">
                        <rect x="${idx * colW}" y="0" width="${colW}" height="${h}" fill="transparent" />
                        <rect x="${idx * colW + 2}" y="${topPad + usableH - barH}" width="${Math.max(4, colW - 4)}" height="${barH}" rx="3" fill="${d.amount > 0 ? '#6366f1' : '#e2e8f0'}" />
                        ${showDayLabel ? `<text x="${idx * colW + colW / 2}" y="${h - 6}" text-anchor="middle" font-size="10" fill="#64748b">${d.day}</text>` : ''}
                    </g>`;
            });
            dailyContainer.innerHTML = `<svg viewBox="0 0 ${w} ${h}" style="width:100%;height:auto;" role="img" aria-label="Chi tiêu theo ngày">${bars}</svg>`;
            dailyContainer.querySelectorAll('.daily-bar').forEach((bar) => {
                bar.addEventListener('mouseenter', () => {
                    const d = dailyExpenses[Number(bar.dataset.idx)];
                    if (d && dailyInfo) dailyInfo.textContent = `Ngày ${d.label}: ${formatVnd(d.amount)}`;
                });
            });
        }
    });
</script>
@endpush
