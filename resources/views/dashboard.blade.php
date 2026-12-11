@extends('layouts.app', [
    'title' => 'Tổng quan tháng ' . sprintf('%02d/%d', $month, $year),
    'header' => 'Bảng điều khiển & Phân tích tháng ' . sprintf('%02d/%d', $month, $year),
])

@section('content')
    <!-- Month/Year Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:px-6 flex flex-wrap items-center justify-between gap-4 shadow-xs">
        <div>
            <h2 class="text-base font-bold text-slate-900">Kỳ theo dõi: Tháng {{ sprintf('%02d/%d', $month, $year) }}</h2>
            <p class="text-xs text-slate-500 mt-0.5">Theo dõi dòng tiền, tiến độ ngân sách và biểu đồ phân tích chi tiêu</p>
        </div>

        <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-center gap-2.5">
            <select
                name="month"
                aria-label="Chọn tháng"
                class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-700 focus:border-indigo-500 focus:outline-none"
            >
                @for ($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" @selected($m === $month)>Tháng {{ $m }}</option>
                @endfor
            </select>

            <select
                name="year"
                aria-label="Chọn năm"
                class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-700 focus:border-indigo-500 focus:outline-none"
            >
                @for ($y = now()->year - 3; $y <= now()->year + 2; $y++)
                    <option value="{{ $y }}" @selected($y === $year)>Năm {{ $y }}</option>
                @endfor
            </select>

            <button
                type="submit"
                class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 transition cursor-pointer"
            >
                Xem kỳ này
            </button>
        </form>
    </div>

    <!-- Budget Alerts Banner -->
    @if ($budgetEvaluation['alerts'] !== [])
        <div class="rounded-2xl border {{ $budgetEvaluation['exceeded_count'] > 0 ? 'bg-rose-50/90 border-rose-200' : 'bg-amber-50/90 border-amber-200' }} p-5 shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
                <div class="flex items-center gap-2.5">
                    <span class="text-xl">{{ $budgetEvaluation['exceeded_count'] > 0 ? '🚨' : '⚠️' }}</span>
                    <div>
                        <h3 class="text-sm font-bold {{ $budgetEvaluation['exceeded_count'] > 0 ? 'text-rose-950' : 'text-amber-950' }}">
                            Cảnh báo ngân sách tháng {{ sprintf('%02d/%d', $month, $year) }}
                        </h3>
                        <p class="text-xs {{ $budgetEvaluation['exceeded_count'] > 0 ? 'text-rose-700' : 'text-amber-800' }}">
                            Có {{ $budgetEvaluation['exceeded_count'] }} mục vượt hạn mức và {{ $budgetEvaluation['warning_count'] }} mục sắp chạm ngưỡng giới hạn.
                        </p>
                    </div>
                </div>
                <a
                    href="{{ route('budgets.index', ['month' => $month, 'year' => $year]) }}"
                    class="rounded-xl bg-white px-3.5 py-1.5 text-xs font-semibold text-slate-800 border border-slate-200 hover:bg-slate-50 transition"
                >
                    Điều chỉnh hạn mức →
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5">
                @foreach ($budgetEvaluation['alerts'] as $alert)
                    <div class="rounded-xl bg-white/90 border {{ $alert['status'] === 'exceeded' ? 'border-rose-200' : 'border-amber-200' }} px-4 py-3 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="text-lg shrink-0">{{ $alert['icon'] }}</span>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-900 truncate">{{ $alert['label'] }}</p>
                                <p class="text-xs text-slate-600">
                                    Đã chi <span class="font-semibold">{{ number_format($alert['spent'], 0, ',', '.') }} ₫</span>
                                    / {{ number_format($alert['limit'], 0, ',', '.') }} ₫
                                </p>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            @if ($alert['status'] === 'exceeded')
                                <span class="inline-flex items-center rounded-lg bg-rose-100 px-2.5 py-1 text-xs font-bold text-rose-700">
                                    Vượt +{{ number_format($alert['exceeded_amount'], 0, ',', '.') }} ₫
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-lg bg-amber-100 px-2.5 py-1 text-xs font-bold text-amber-800">
                                    Đạt {{ $alert['percentage'] }}%
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- 4 KPI Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tổng thu tháng</span>
                <span class="h-9 w-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-base">📥</span>
            </div>
            <p class="mt-3 text-2xl font-bold text-emerald-600">
                +{{ number_format($totalIncome, 0, ',', '.') }} ₫
            </p>
            <p class="mt-1 text-xs text-slate-500">Thu nhập ghi nhận trong tháng {{ $month }}/{{ $year }}</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tổng chi tháng</span>
                <span class="h-9 w-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-base">📤</span>
            </div>
            <p class="mt-3 text-2xl font-bold text-rose-600">
                -{{ number_format($totalExpense, 0, ',', '.') }} ₫
            </p>
            <p class="mt-1 text-xs text-slate-500">
                @if ($expenseChangePercent !== null)
                    <span class="font-semibold {{ $expenseChangePercent > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                        {{ $expenseChangePercent > 0 ? '+' : '' }}{{ $expenseChangePercent }}%
                    </span>
                    so với tháng {{ $prevPeriod->format('m/Y') }}
                @else
                    Chưa có dữ liệu chi tháng trước
                @endif
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Số dư ròng</span>
                <span class="h-9 w-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-base">⚖️</span>
            </div>
            <p class="mt-3 text-2xl font-bold {{ $netBalance >= 0 ? 'text-slate-900' : 'text-rose-600' }}">
                {{ $netBalance >= 0 ? '+' : '' }}{{ number_format($netBalance, 0, ',', '.') }} ₫
            </p>
            <p class="mt-1 text-xs text-slate-500">
                Tỷ lệ tiết kiệm:
                <span class="font-semibold {{ $savingsRate >= 20 ? 'text-emerald-600' : ($savingsRate >= 0 ? 'text-amber-600' : 'text-rose-600') }}">
                    {{ $savingsRate }}%
                </span>
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Ngân sách tháng</span>
                <span class="h-9 w-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-base">🎯</span>
            </div>
            @if ($budgetEvaluation['overall'])
                @php $overall = $budgetEvaluation['overall']; @endphp
                <p class="mt-3 text-2xl font-bold {{ $overall['status'] === 'exceeded' ? 'text-rose-600' : ($overall['status'] === 'warning' ? 'text-amber-600' : 'text-slate-900') }}">
                    {{ $overall['percentage'] }}%
                </p>
                <p class="mt-1 text-xs text-slate-500">
                    Hạn mức tổng: {{ number_format($overall['limit'], 0, ',', '.') }} ₫
                </p>
            @else
                <p class="mt-3 text-lg font-bold text-slate-700">
                    {{ count($budgetEvaluation['categories']) }} danh mục
                </p>
                <p class="mt-1 text-xs text-indigo-600 font-medium">
                    <a href="{{ route('budgets.index', ['month' => $month, 'year' => $year]) }}">Thiết lập hạn mức tổng →</a>
                </p>
            @endif
        </div>
    </div>

    <!-- Main Charts Row: 6-Month Cashflow Bar Chart + Expense Category Donut Chart -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- 6-Month Income vs Expense Trend Chart -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs flex flex-col">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Biểu đồ Thu - Chi 6 tháng gần nhất</h3>
                    <p class="text-xs text-slate-500">So sánh xu hướng thu nhập và chi tiêu theo từng tháng</p>
                </div>
                <div class="flex items-center gap-4 text-xs font-medium">
                    <span class="inline-flex items-center gap-1.5 text-slate-600">
                        <span class="h-3 w-3 rounded-xs bg-emerald-500 inline-block"></span> Thu nhập
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-slate-600">
                        <span class="h-3 w-3 rounded-xs bg-rose-500 inline-block"></span> Chi tiêu
                    </span>
                </div>
            </div>

            <div class="relative flex-1 min-h-64 flex flex-col justify-end">
                <div id="trendTooltip" class="hidden mb-2 rounded-xl bg-slate-900 text-white px-3.5 py-2 text-xs font-medium flex flex-wrap items-center justify-between gap-3"></div>
                <div id="monthlyTrendChart" class="w-full"></div>
            </div>
        </div>

        <!-- Donut Chart: Category Expense Breakdown -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs flex flex-col">
            <div class="mb-4">
                <h3 class="text-base font-bold text-slate-900">Cơ cấu chi tiêu theo danh mục</h3>
                <p class="text-xs text-slate-500">Tỷ trọng các nhóm chi trong tháng {{ sprintf('%02d/%d', $month, $year) }}</p>
            </div>

            @if ($categoryBreakdown === [])
                <div class="flex-1 flex flex-col items-center justify-center py-10 text-center">
                    <span class="text-3xl mb-2">📉</span>
                    <p class="text-sm font-medium text-slate-700">Chưa có khoản chi nào trong tháng này</p>
                    <a href="{{ route('transactions.create', ['type' => 'expense']) }}" class="mt-3 text-xs font-semibold text-indigo-600 hover:underline">
                        + Ghi nhận khoản chi đầu tiên
                    </a>
                </div>
            @else
                <div class="flex flex-col items-center gap-5">
                    <div id="categoryDonutChart" class="relative w-48 h-48 flex items-center justify-center"></div>

                    <div class="w-full flex flex-col gap-2.5 max-h-56 overflow-y-auto pr-1">
                        @foreach ($categoryBreakdown as $cat)
                            <div class="flex items-center justify-between text-xs gap-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="h-3 w-3 rounded-full shrink-0" style="background-color: {{ $cat['color'] }}"></span>
                                    <span class="truncate font-medium text-slate-700">{{ $cat['icon'] }} {{ $cat['name'] }}</span>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <span class="font-semibold text-slate-900">{{ number_format($cat['total'], 0, ',', '.') }} ₫</span>
                                    <span class="rounded-md bg-slate-100 px-1.5 py-0.5 text-[11px] font-semibold text-slate-600 w-12 text-right">
                                        {{ $cat['percentage'] }}%
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Daily Spending Chart -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
            <div>
                <h3 class="text-base font-bold text-slate-900">Biến động chi tiêu theo ngày trong tháng {{ sprintf('%02d/%d', $month, $year) }}</h3>
                <p class="text-xs text-slate-500">Nhận diện những ngày phát sinh chi tiêu cao điểm</p>
            </div>
            <span id="dailyHoverInfo" class="text-xs font-semibold text-indigo-600">Di chuột lên cột ngày để xem số tiền</span>
        </div>
        <div id="dailyExpenseChart" class="w-full"></div>
    </div>

    <!-- Bottom Row: Budget Progress & Recent Transactions -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Budget Limits Progress -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Tiến độ hạn mức ngân sách</h3>
                    <p class="text-xs text-slate-500">Theo dõi chi thực tế so với kế hoạch</p>
                </div>
                <a href="{{ route('budgets.index', ['month' => $month, 'year' => $year]) }}" class="text-xs font-semibold text-indigo-600 hover:underline">
                    Quản lý →
                </a>
            </div>

            @if ($budgetEvaluation['items'] === [])
                <div class="py-8 text-center">
                    <p class="text-sm text-slate-600">Chưa đặt hạn mức ngân sách cho tháng {{ $month }}/{{ $year }}.</p>
                    <a
                        href="{{ route('budgets.index', ['month' => $month, 'year' => $year]) }}"
                        class="mt-3 inline-block rounded-xl bg-indigo-50 px-4 py-2 text-xs font-semibold text-indigo-700 hover:bg-indigo-100"
                    >
                        + Lập kế hoạch chi tiêu
                    </a>
                </div>
            @else
                <div class="flex flex-col gap-4">
                    @foreach ($budgetEvaluation['items'] as $item)
                        @php
                            $barClass = match ($item['status']) {
                                'exceeded' => 'bg-rose-500',
                                'warning' => 'bg-amber-500',
                                default => 'bg-emerald-500',
                            };
                            $badgeClass = match ($item['status']) {
                                'exceeded' => 'bg-rose-100 text-rose-700',
                                'warning' => 'bg-amber-100 text-amber-800',
                                default => 'bg-emerald-100 text-emerald-700',
                            };
                        @endphp
                        <div class="rounded-xl border border-slate-100 bg-slate-50/60 p-3.5">
                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                <span class="text-sm font-semibold text-slate-800 truncate">
                                    {{ $item['icon'] }} {{ $item['label'] }}
                                </span>
                                <span class="rounded-md px-2 py-0.5 text-[11px] font-bold {{ $badgeClass }}">
                                    {{ $item['percentage'] }}%
                                </span>
                            </div>
                            <div class="w-full h-2.5 bg-slate-200 rounded-full overflow-hidden">
                                <div class="h-full rounded-full transition-all {{ $barClass }}" style="width: {{ $item['bar_width'] }}%"></div>
                            </div>
                            <div class="flex items-center justify-between text-xs text-slate-500 mt-1.5">
                                <span>Đã chi: <strong class="text-slate-700">{{ number_format($item['spent'], 0, ',', '.') }} ₫</strong></span>
                                <span>Hạn mức: {{ number_format($item['limit'], 0, ',', '.') }} ₫</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Recent Transactions -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Giao dịch gần đây trong kỳ</h3>
                    <p class="text-xs text-slate-500">Các khoản thu và chi mới nhất tháng {{ sprintf('%02d/%d', $month, $year) }}</p>
                </div>
                <a href="{{ route('transactions.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">
                    Xem tất cả →
                </a>
            </div>

            @if ($recentTransactions->isEmpty())
                <div class="py-10 text-center">
                    <p class="text-sm text-slate-600">Chưa có giao dịch nào được ghi nhận trong kỳ này.</p>
                </div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($recentTransactions as $tx)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <span
                                    class="h-10 w-10 rounded-xl flex items-center justify-center text-lg shrink-0"
                                    style="background-color: {{ ($tx->category?->color ?? '#6366f1') . '1A' }}"
                                >
                                    {{ $tx->category?->icon ?? '💳' }}
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-900 truncate">{{ $tx->title }}</p>
                                    <p class="text-xs text-slate-500">
                                        {{ $tx->transaction_date->format('d/m/Y') }}
                                        · {{ $tx->category?->name ?? 'Khác' }}
                                        · {{ $tx->payment_method->label() }}
                                    </p>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                @if ($tx->type->value === 'income')
                                    <span class="text-sm font-bold text-emerald-600">
                                        +{{ number_format((float) $tx->amount, 0, ',', '.') }} ₫
                                    </span>
                                @else
                                    <span class="text-sm font-bold text-rose-600">
                                        -{{ number_format((float) $tx->amount, 0, ',', '.') }} ₫
                                    </span>
                                @endif
                            </div>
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

        // 1. Render 6-Month Grouped Bar Chart (SVG)
        const monthlyTrend = {{ Js::from($monthlyTrend) }};
        const trendContainer = document.getElementById('monthlyTrendChart');
        const trendTooltip = document.getElementById('trendTooltip');

        if (trendContainer && monthlyTrend.length > 0) {
            const maxVal = Math.max(
                1000000,
                ...monthlyTrend.map(item => Math.max(item.income, item.expense))
            );
            const svgW = 620;
            const svgH = 230;
            const padLeft = 58;
            const padRight = 16;
            const padTop = 16;
            const padBottom = 34;
            const chartW = svgW - padLeft - padRight;
            const chartH = svgH - padTop - padBottom;

            let svg = `<svg viewBox="0 0 ${svgW} ${svgH}" class="w-full h-auto overflow-visible" role="img" aria-label="Biểu đồ thu chi 6 tháng">`;

            // Horizontal gridlines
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

                const incY = padTop + chartH - incH;
                const expY = padTop + chartH - expH;

                svg += `
                    <g class="cursor-pointer trend-bar-group" data-idx="${idx}">
                        <rect x="${centerX - barW - 2}" y="${padTop}" width="${barW * 2 + 4}" height="${chartH}" fill="transparent" />
                        <rect x="${centerX - barW - 2}" y="${incY}" width="${barW}" height="${incH}" rx="4" fill="#10b981" />
                        <rect x="${centerX + 2}" y="${expY}" width="${barW}" height="${expH}" rx="4" fill="#f43f5e" />
                        <text x="${centerX}" y="${svgH - 10}" text-anchor="middle" fill="#475569" font-size="11" font-weight="600">${item.label}</text>
                    </g>
                `;
            });

            svg += `</svg>`;
            trendContainer.innerHTML = svg;

            trendContainer.querySelectorAll('.trend-bar-group').forEach((group) => {
                group.addEventListener('mouseenter', () => {
                    const item = monthlyTrend[Number(group.dataset.idx)];
                    if (!item || !trendTooltip) {
                        return;
                    }
                    trendTooltip.classList.remove('hidden');
                    trendTooltip.innerHTML = `
                        <span class="font-bold">${item.full_label}</span>
                        <span class="text-emerald-300">Thu: +${formatVnd(item.income)}</span>
                        <span class="text-rose-300">Chi: -${formatVnd(item.expense)}</span>
                        <span class="text-indigo-200">Ròng: ${formatVnd(item.net)}</span>
                    `;
                });
            });
        }

        // 2. Render Donut Chart for Category Breakdown (SVG Circle Stroke Segments)
        const categoryBreakdown = {{ Js::from($categoryBreakdown) }};
        const donutContainer = document.getElementById('categoryDonutChart');
        const totalExpense = {{ Js::from($totalExpense) }};

        if (donutContainer && categoryBreakdown.length > 0 && totalExpense > 0) {
            const radius = 68;
            const circumference = 2 * Math.PI * radius;
            let accumulatedPercent = 0;

            let circles = '';
            categoryBreakdown.forEach((cat) => {
                const pct = cat.total / totalExpense;
                const dash = pct * circumference;
                const offset = -accumulatedPercent * circumference;
                accumulatedPercent += pct;

                circles += `
                    <circle
                        cx="96"
                        cy="96"
                        r="${radius}"
                        fill="transparent"
                        stroke="${cat.color}"
                        stroke-width="24"
                        stroke-dasharray="${dash} ${circumference}"
                        stroke-dashoffset="${offset}"
                        transform="rotate(-90 96 96)"
                    >
                        <title>${cat.name}: ${formatVnd(cat.total)} (${cat.percentage}%)</title>
                    </circle>
                `;
            });

            donutContainer.innerHTML = `
                <svg viewBox="0 0 192 192" class="w-48 h-48" role="img" aria-label="Biểu đồ cơ cấu chi tiêu">
                    <circle cx="96" cy="96" r="${radius}" fill="transparent" stroke="#f1f5f9" stroke-width="24" />
                    ${circles}
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center text-center pointer-events-none px-6">
                    <span class="text-[11px] font-medium text-slate-400">Tổng chi</span>
                    <span class="text-xs font-bold text-slate-900 leading-tight mt-0.5">${formatVnd(totalExpense)}</span>
                </div>
            `;
        }

        // 3. Render Daily Spending Spark Bar Chart
        const dailyExpenses = {{ Js::from($dailyExpenses) }};
        const dailyContainer = document.getElementById('dailyExpenseChart');
        const dailyInfo = document.getElementById('dailyHoverInfo');

        if (dailyContainer && dailyExpenses.length > 0) {
            const maxDayVal = Math.max(100000, ...dailyExpenses.map(d => d.amount));
            const w = 900;
            const h = 135;
            const topPad = 12;
            const bottomPad = 24;
            const usableH = h - topPad - bottomPad;
            const colW = w / dailyExpenses.length;

            let bars = '';
            dailyExpenses.forEach((d, idx) => {
                const barH = d.amount > 0 ? Math.max(5, (d.amount / maxDayVal) * usableH) : 2;
                const x = idx * colW + 2;
                const y = topPad + usableH - barH;
                const fill = d.amount > 0 ? '#6366f1' : '#e2e8f0';
                const showDayLabel = (d.day === 1 || d.day % 5 === 0 || d.day === dailyExpenses.length);

                bars += `
                    <g class="daily-bar cursor-pointer" data-idx="${idx}">
                        <rect x="${idx * colW}" y="0" width="${colW}" height="${h}" fill="transparent" />
                        <rect x="${x}" y="${y}" width="${Math.max(4, colW - 4)}" height="${barH}" rx="3" fill="${fill}" />
                        ${showDayLabel ? `<text x="${idx * colW + colW / 2}" y="${h - 6}" text-anchor="middle" font-size="10" fill="#64748b">${d.day}</text>` : ''}
                    </g>
                `;
            });

            dailyContainer.innerHTML = `<svg viewBox="0 0 ${w} ${h}" class="w-full h-auto" role="img" aria-label="Chi tiêu theo ngày">${bars}</svg>`;

            dailyContainer.querySelectorAll('.daily-bar').forEach((bar) => {
                bar.addEventListener('mouseenter', () => {
                    const d = dailyExpenses[Number(bar.dataset.idx)];
                    if (d && dailyInfo) {
                        dailyInfo.textContent = `Ngày ${d.label}: ${formatVnd(d.amount)}`;
                    }
                });
            });
        }
    });
</script>
@endpush
