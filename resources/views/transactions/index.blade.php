@extends('layouts.app', [
    'title' => 'Quản lý Thu & Chi',
    'header' => 'Sổ giao dịch Thu & Chi',
])

@section('content')
    <!-- Filter Form -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
        <form method="GET" action="{{ route('transactions.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <div class="lg:col-span-2">
                <label class="block text-xs font-semibold text-slate-500 mb-1">Tìm kiếm nội dung</label>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Nhập từ khóa tiêu đề, ghi chú..."
                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none"
                >
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Loại giao dịch</label>
                <select name="type" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="">Tất cả Thu &amp; Chi</option>
                    <option value="expense" @selected(request('type') === 'expense')>Khoản chi</option>
                    <option value="income" @selected(request('type') === 'income')>Khoản thu</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Danh mục</label>
                <select name="category_id" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700">
                    <option value="">Tất cả danh mục</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((int) request('category_id') === $cat->id)>
                            {{ $cat->icon }} {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Từ ngày</label>
                <input
                    type="date"
                    name="start_date"
                    value="{{ request('start_date') }}"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-700"
                >
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Đến ngày</label>
                <input
                    type="date"
                    name="end_date"
                    value="{{ request('end_date') }}"
                    class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm text-slate-700"
                >
            </div>

            <div class="sm:col-span-2 lg:col-span-6 flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-100">
                <div class="flex items-center gap-2">
                    <button
                        type="submit"
                        class="rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800 transition cursor-pointer"
                    >
                        🔍 Lọc kết quả
                    </button>
                    @if (request()->hasAny(['search', 'type', 'category_id', 'payment_method', 'start_date', 'end_date']))
                        <a
                            href="{{ route('transactions.index') }}"
                            class="rounded-xl border border-slate-300 px-3.5 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50"
                        >
                            Xóa bộ lọc
                        </a>
                    @endif
                </div>

                <div class="flex items-center gap-2">
                    <a
                        href="{{ route('transactions.create', ['type' => 'income']) }}"
                        class="rounded-xl bg-emerald-50 border border-emerald-200 px-3.5 py-2 text-xs font-semibold text-emerald-700 hover:bg-emerald-100"
                    >
                        + Thêm khoản thu
                    </a>
                    <a
                        href="{{ route('transactions.create', ['type' => 'expense']) }}"
                        class="rounded-xl bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-700"
                    >
                        + Thêm khoản chi
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Filtered Summary Strip -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 px-5 py-4 flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500 uppercase">Tổng thu (theo lọc)</span>
            <span class="text-base font-bold text-emerald-600">+{{ number_format($filteredIncome, 0, ',', '.') }} ₫</span>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 px-5 py-4 flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500 uppercase">Tổng chi (theo lọc)</span>
            <span class="text-base font-bold text-rose-600">-{{ number_format($filteredExpense, 0, ',', '.') }} ₫</span>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 px-5 py-4 flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500 uppercase">Chênh lệch</span>
            <span class="text-base font-bold {{ $filteredBalance >= 0 ? 'text-slate-900' : 'text-rose-600' }}">
                {{ $filteredBalance >= 0 ? '+' : '' }}{{ number_format($filteredBalance, 0, ',', '.') }} ₫
            </span>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        @if ($transactions->isEmpty())
            <div class="py-14 px-6 text-center">
                <p class="text-3xl mb-2">🧾</p>
                <p class="text-sm font-semibold text-slate-800">Không tìm thấy giao dịch nào phù hợp</p>
                <p class="text-xs text-slate-500 mt-1">Hãy thử điều chỉnh bộ lọc hoặc thêm giao dịch thu chi mới.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5 text-left">Ngày</th>
                            <th class="px-5 py-3.5 text-left">Danh mục</th>
                            <th class="px-5 py-3.5 text-left">Nội dung</th>
                            <th class="px-5 py-3.5 text-left">Thanh toán</th>
                            <th class="px-5 py-3.5 text-right">Số tiền</th>
                            <th class="px-5 py-3.5 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($transactions as $tx)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-5 py-3.5 whitespace-nowrap text-slate-600 font-medium">
                                    {{ $tx->transaction_date->format('d/m/Y') }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1 text-xs font-semibold"
                                        style="background-color: {{ ($tx->category?->color ?? '#6366f1') . '1A' }}; color: {{ $tx->category?->color ?? '#4f46e5' }}"
                                    >
                                        <span>{{ $tx->category?->icon ?? '💳' }}</span>
                                        <span>{{ $tx->category?->name ?? 'Khác' }}</span>
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-slate-900">{{ $tx->title }}</p>
                                    @if ($tx->note)
                                        <p class="text-xs text-slate-500 truncate max-w-xs">{{ $tx->note }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-xs text-slate-600">
                                    {{ $tx->payment_method->label() }}
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-right font-bold">
                                    @if ($tx->type->value === 'income')
                                        <span class="text-emerald-600">+{{ number_format((float) $tx->amount, 0, ',', '.') }} ₫</span>
                                    @else
                                        <span class="text-rose-600">-{{ number_format((float) $tx->amount, 0, ',', '.') }} ₫</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a
                                            href="{{ route('transactions.edit', $tx) }}"
                                            class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-100"
                                        >
                                            Sửa
                                        </a>
                                        <form
                                            method="POST"
                                            action="{{ route('transactions.destroy', $tx) }}"
                                            onsubmit="return confirm('Bạn có chắc chắn muốn xóa giao dịch này?');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="rounded-lg border border-rose-200 px-2.5 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-50 cursor-pointer"
                                            >
                                                Xóa
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($transactions->hasPages())
                <div class="px-5 py-4 border-t border-slate-100">
                    {{ $transactions->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
