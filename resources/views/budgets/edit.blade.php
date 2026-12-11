@extends('layouts.app', [
    'title' => 'Chỉnh sửa hạn mức ngân sách',
    'header' => 'Cập nhật hạn mức ngân sách',
])

@section('content')
    <div class="max-w-xl mx-auto w-full bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-xs">
        <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
            <div>
                <h2 class="text-base font-bold text-slate-900">
                    {{ $budget->isOverall() ? '🎯 Tổng ngân sách toàn tháng' : ($budget->category?->icon . ' ' . $budget->category?->name) }}
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Kỳ áp dụng: Tháng {{ sprintf('%02d/%d', $budget->month, $budget->year) }}</p>
            </div>
            <a href="{{ route('budgets.index', ['month' => $budget->month, 'year' => $budget->year]) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
                ← Quay lại
            </a>
        </div>

        <form method="POST" action="{{ route('budgets.update', $budget) }}" class="flex flex-col gap-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tháng</label>
                    <select name="month" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900">
                        @for ($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" @selected((int) old('month', $budget->month) === $m)>Tháng {{ $m }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Năm</label>
                    <select name="year" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900">
                        @for ($y = now()->year - 2; $y <= now()->year + 2; $y++)
                            <option value="{{ $y }}" @selected((int) old('year', $budget->year) === $y)>Năm {{ $y }}</option>
                        @endfor
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Phạm vi ngân sách</label>
                <select name="category_id" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900">
                    <option value="overall" @selected(old('category_id', $budget->category_id) === null)>🎯 Tổng ngân sách toàn tháng</option>
                    @foreach ($expenseCategories as $cat)
                        <option value="{{ $cat->id }}" @selected((int) old('category_id', $budget->category_id) === $cat->id)>
                            {{ $cat->icon }} {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="amount_limit" class="block text-sm font-semibold text-slate-700 mb-1">Hạn mức chi tiêu (VNĐ) *</label>
                <input
                    id="amount_limit"
                    name="amount_limit"
                    type="number"
                    min="1000"
                    step="10000"
                    required
                    value="{{ old('amount_limit', (int) $budget->amount_limit) }}"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold text-slate-900"
                >
                @error('amount_limit')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="alert_threshold" class="block text-sm font-semibold text-slate-700 mb-1">Ngưỡng cảnh báo (%) *</label>
                <input
                    id="alert_threshold"
                    name="alert_threshold"
                    type="number"
                    min="1"
                    max="100"
                    required
                    value="{{ old('alert_threshold', $budget->alert_threshold) }}"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900"
                >
                @error('alert_threshold')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="note" class="block text-sm font-semibold text-slate-700 mb-1">Ghi chú</label>
                <input
                    id="note"
                    name="note"
                    type="text"
                    value="{{ old('note', $budget->note) }}"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900"
                >
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a
                    href="{{ route('budgets.index', ['month' => $budget->month, 'year' => $budget->year]) }}"
                    class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                >
                    Hủy
                </a>
                <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700 cursor-pointer">
                    Lưu cập nhật
                </button>
            </div>
        </form>
    </div>
@endsection
