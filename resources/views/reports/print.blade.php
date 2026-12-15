<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Báo cáo chi tiêu {{ $startFormatted }} - {{ $endFormatted }}</title>
    <style>
        :root {
            --ink: #0f172a;
            --ink-soft: #475569;
            --border: #cbd5e1;
            --green: #047857;
            --red: #be123c;
            --primary: #4f46e5;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: #f1f5f9;
            color: var(--ink);
            font-family: 'Segoe UI', Arial, sans-serif;
            padding: 28px 16px;
            line-height: 1.5;
        }
        .sheet {
            max-width: 900px;
            margin: 0 auto;
            background: #ffffff;
            padding: 36px 40px;
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.08);
        }
        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 18px;
            margin-bottom: 22px;
            border-bottom: 1px solid var(--border);
        }
        .toolbar a { font-size: 13.5px; font-weight: 600; color: var(--ink-soft); text-decoration: none; }
        .btn-print {
            background: var(--primary);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            padding: 9px 18px;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
        }
        .report-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid var(--ink);
            padding-bottom: 16px;
            margin-bottom: 22px;
        }
        .report-head h1 { font-size: 22px; font-weight: 700; text-transform: uppercase; }
        .report-head p { font-size: 13px; color: var(--ink-soft); margin-top: 4px; }
        .user-meta { text-align: right; font-size: 12px; color: var(--ink-soft); }
        .user-meta strong { display: block; font-size: 14px; color: var(--ink); }
        .kpi-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 28px;
        }
        .kpi-box {
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 14px 16px;
        }
        .kpi-box span { font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--ink-soft); }
        .kpi-box strong { display: block; margin-top: 4px; font-size: 18px; }
        .c-green { color: var(--green); }
        .c-red { color: var(--red); }
        .sec-title { font-size: 13.5px; font-weight: 700; text-transform: uppercase; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 26px; font-size: 12.5px; }
        th, td { border: 1px solid var(--border); padding: 7px 10px; text-align: left; }
        thead th { background: #f1f5f9; font-size: 11.5px; text-transform: uppercase; }
        .t-right { text-align: right; }
        .t-center { text-align: center; }
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff; padding: 0; }
            .sheet { box-shadow: none; padding: 0; border-radius: 0; }
        }
    </style>
</head>
<body>
    <div class="sheet">
        <div class="toolbar no-print">
            <a href="{{ route('reports.index', request()->query()) }}">← Quay lại trang báo cáo</a>
            <button type="button" class="btn-print" onclick="window.print()">🖨️ In ngay / Lưu thành PDF</button>
        </div>

        <div class="report-head">
            <div>
                <h1>Báo Cáo Thu Chi Cá Nhân</h1>
                <p>Kỳ báo cáo: <strong>{{ $startFormatted }}</strong> đến <strong>{{ $endFormatted }}</strong> ({{ $daysCount }} ngày)</p>
            </div>
            <div class="user-meta">
                <strong>{{ auth()->user()->name }}</strong>
                <span>{{ auth()->user()->email }}</span><br>
                <span>Xuất lúc: {{ now()->format('d/m/Y H:i') }}</span>
            </div>
        </div>

        <div class="kpi-row">
            <div class="kpi-box">
                <span>Tổng thu nhập</span>
                <strong class="c-green">+{{ number_format($totalIncome, 0, ',', '.') }} ₫</strong>
            </div>
            <div class="kpi-box">
                <span>Tổng chi tiêu</span>
                <strong class="c-red">-{{ number_format($totalExpense, 0, ',', '.') }} ₫</strong>
            </div>
            <div class="kpi-box">
                <span>Số dư ròng</span>
                <strong>{{ $netBalance >= 0 ? '+' : '' }}{{ number_format($netBalance, 0, ',', '.') }} ₫</strong>
            </div>
        </div>

        @if ($expenseByCategory !== [])
            <h2 class="sec-title">1. Tổng hợp chi tiêu theo danh mục</h2>
            <table>
                <thead>
                    <tr>
                        <th>Danh mục</th>
                        <th class="t-center">Số giao dịch</th>
                        <th class="t-right">Tổng tiền (VNĐ)</th>
                        <th class="t-right">Tỷ trọng</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($expenseByCategory as $cat)
                        <tr>
                            <td><strong>{{ $cat['icon'] }} {{ $cat['name'] }}</strong></td>
                            <td class="t-center">{{ $cat['count'] }}</td>
                            <td class="t-right"><strong>{{ number_format($cat['total'], 0, ',', '.') }} ₫</strong></td>
                            <td class="t-right">{{ $cat['percentage'] }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <h2 class="sec-title">2. Nhật ký giao dịch chi tiết ({{ $transactions->count() }} giao dịch)</h2>
        <table>
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Ngày</th>
                    <th>Loại</th>
                    <th>Danh mục</th>
                    <th>Nội dung</th>
                    <th class="t-right">Số tiền (VNĐ)</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $idx => $tx)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td style="white-space:nowrap;">{{ $tx->transaction_date->format('d/m/Y') }}</td>
                        <td>{{ $tx->type->label() }}</td>
                        <td>{{ $tx->category?->name }}</td>
                        <td>{{ $tx->title }}</td>
                        <td class="t-right">
                            <strong>{{ $tx->type->value === 'income' ? '+' : '-' }}{{ number_format((float) $tx->amount, 0, ',', '.') }} ₫</strong>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="t-center" style="color:var(--ink-soft); padding:16px;">Không có giao dịch nào trong kỳ.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
