@extends('layouts.app', [
    'title' => 'Quản lý Thu & Chi',
    'header' => 'Sổ giao dịch Thu & Chi',
])

@push('styles')
<style>
    .filter-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 12px;
    }

    @media (min-width: 640px) {
        .filter-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (min-width: 1024px) {
        .filter-grid { grid-template-columns: repeat(6, 1fr); }
        .filter-span-2 { grid-column: span 2; }
        .filter-span-6 { grid-column: span 6; }
    }

    .filter-bar-foot {
        padding-top: 12px;
        border-top: 1px solid var(--bg-muted);
    }

    .sum-strip-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px 18px;
    }

    .sum-strip-val {
        font-size: 16px;
        font-weight: 700;
    }

    .cat-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
    }
</style>
@endpush

@section('content')
    <div class="card card-compact">
        <form method="GET" action="{{ route('transactions.index') }}" class="filter-grid">
            <div class="form-group filter-span-2">
                <label class="form-label-xs">Tìm kiếm nội dung</label>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Nhập từ khóa tiêu đề, ghi chú..."
                    class="form-control"
                >
            </div>

            <div class="form-group">
                <label class="form-label-xs">Loại giao dịch</label>
                <select name="type" class="form-control">
                    <option value="">Tất cả Thu &amp; Chi</option>
                    <option value="expense" @selected(request('type') === 'expense')>Khoản chi</option>
                    <option value="income" @selected(request('type') === 'income')>Khoản thu</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label-xs">Danh mục</label>
                <select name="category_id" class="form-control">
                    <option value="">Tất cả danh mục</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((int) request('category_id') === $cat->id)>
                            {{ $cat->icon }} {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label-xs">Từ ngày</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control">
            </div>

            <div class="form-group">
                <label class="form-label-xs">Đến ngày</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control">
            </div>

            <div class="filter-span-6 filter-bar-foot flex-between">
                <div class="flex-row">
                    <button type="submit" class="btn btn-dark btn-sm">🔍 Lọc kết quả</button>
                    @if (request()->hasAny(['search', 'type', 'category_id', 'payment_method', 'start_date', 'end_date']))
                        <a href="{{ route('transactions.index') }}" class="btn btn-outline btn-sm">Xóa bộ lọc</a>
                    @endif
                </div>

                <div class="flex-row">
                    <a href="{{ route('transactions.create', ['type' => 'income']) }}" class="btn btn-soft-green btn-sm">+ Thêm khoản thu</a>
                    <a href="{{ route('transactions.create', ['type' => 'expense']) }}" class="btn btn-primary btn-sm">+ Thêm khoản chi</a>
                </div>
            </div>
        </form>
    </div>

    <div class="grid-3">
        <div class="card sum-strip-card">
            <span class="kpi-label">Tổng thu (theo lọc)</span>
            <span class="sum-strip-val text-green">+{{ number_format($filteredIncome, 0, ',', '.') }} ₫</span>
        </div>
        <div class="card sum-strip-card">
            <span class="kpi-label">Tổng chi (theo lọc)</span>
            <span class="sum-strip-val text-red">-{{ number_format($filteredExpense, 0, ',', '.') }} ₫</span>
        </div>
        <div class="card sum-strip-card">
            <span class="kpi-label">Chênh lệch</span>
            <span class="sum-strip-val {{ $filteredBalance < 0 ? 'text-red' : '' }}">
                {{ $filteredBalance >= 0 ? '+' : '' }}{{ number_format($filteredBalance, 0, ',', '.') }} ₫
            </span>
        </div>
    </div>

    <div class="card card-flush">
        @if ($transactions->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">🧾</div>
                <p class="empty-state-title">Không tìm thấy giao dịch nào phù hợp</p>
                <p style="margin-top:4px; font-size:12.5px;">Hãy thử điều chỉnh bộ lọc hoặc thêm giao dịch thu chi mới.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Ngày</th>
                            <th>Danh mục</th>
                            <th>Nội dung</th>
                            <th>Thanh toán</th>
                            <th class="text-right">Số tiền</th>
                            <th class="text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transactions as $tx)
                            <tr>
                                <td class="nowrap text-muted" style="font-weight:500;">
                                    {{ $tx->transaction_date->format('d/m/Y') }}
                                </td>
                                <td class="nowrap">
                                    <span class="cat-pill" style="background-color: {{ ($tx->category?->color ?? '#6366f1') . '1A' }}; color: {{ $tx->category?->color ?? '#4f46e5' }};">
                                        <span>{{ $tx->category?->icon ?? '💳' }}</span>
                                        <span>{{ $tx->category?->name ?? 'Khác' }}</span>
                                    </span>
                                </td>
                                <td>
                                    <p style="font-weight:600; color:var(--ink);">{{ $tx->title }}</p>
                                    @if ($tx->note)
                                        <p class="truncate text-muted" style="font-size:12px; max-width:280px;">{{ $tx->note }}</p>
                                    @endif
                                </td>
                                <td class="nowrap text-muted" style="font-size:12px;">
                                    {{ $tx->payment_method->label() }}
                                </td>
                                <td class="nowrap text-right" style="font-weight:700;">
                                    @if ($tx->type->value === 'income')
                                        <span class="text-green">+{{ number_format((float) $tx->amount, 0, ',', '.') }} ₫</span>
                                    @else
                                        <span class="text-red">-{{ number_format((float) $tx->amount, 0, ',', '.') }} ₫</span>
                                    @endif
                                </td>
                                <td class="nowrap text-right">
                                    <div class="table-actions">
                                        <a href="{{ route('transactions.edit', $tx) }}" class="btn btn-outline btn-sm">Sửa</a>
                                        <form method="POST" action="{{ route('transactions.destroy', $tx) }}" onsubmit="return confirm('Bạn có chắc chắn muốn xóa giao dịch này?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Xóa</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($transactions->hasPages())
                <div class="pagination-bar">
                    {{ $transactions->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
