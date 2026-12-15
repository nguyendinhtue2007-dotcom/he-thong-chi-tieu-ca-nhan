@extends('layouts.app', [
    'title' => 'Chỉnh sửa hạn mức ngân sách',
    'header' => 'Cập nhật hạn mức ngân sách',
])

@section('content')
    <div style="max-width:560px; width:100%; margin:0 auto;" class="card">
        <div class="card-header" style="padding-bottom:14px; border-bottom:1px solid var(--bg-muted);">
            <div>
                <h2 class="card-title">
                    {{ $budget->isOverall() ? '🎯 Tổng ngân sách toàn tháng' : ($budget->category?->icon . ' ' . $budget->category?->name) }}
                </h2>
                <p class="card-subtitle">Kỳ áp dụng: Tháng {{ sprintf('%02d/%d', $budget->month, $budget->year) }}</p>
            </div>
            <a href="{{ route('budgets.index', ['month' => $budget->month, 'year' => $budget->year]) }}" class="link-primary" style="color:var(--ink-soft);">
                ← Quay lại
            </a>
        </div>

        <form method="POST" action="{{ route('budgets.update', $budget) }}" class="form-stack">
            @csrf
            @method('PUT')

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label">Tháng</label>
                    <select name="month" class="form-control">
                        @for ($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" @selected((int) old('month', $budget->month) === $m)>Tháng {{ $m }}</option>
                        @endfor
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Năm</label>
                    <select name="year" class="form-control">
                        @for ($y = now()->year - 2; $y <= now()->year + 2; $y++)
                            <option value="{{ $y }}" @selected((int) old('year', $budget->year) === $y)>Năm {{ $y }}</option>
                        @endfor
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Phạm vi ngân sách</label>
                <select name="category_id" class="form-control">
                    <option value="overall" @selected(old('category_id', $budget->category_id) === null)>🎯 Tổng ngân sách toàn tháng</option>
                    @foreach ($expenseCategories as $cat)
                        <option value="{{ $cat->id }}" @selected((int) old('category_id', $budget->category_id) === $cat->id)>
                            {{ $cat->icon }} {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="amount_limit" class="form-label">Hạn mức chi tiêu (VNĐ) *</label>
                <input id="amount_limit" name="amount_limit" type="number" min="1000" step="10000" required value="{{ old('amount_limit', (int) $budget->amount_limit) }}" class="form-control" style="font-weight:700;">
                @error('amount_limit')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="alert_threshold" class="form-label">Ngưỡng cảnh báo (%) *</label>
                <input id="alert_threshold" name="alert_threshold" type="number" min="1" max="100" required value="{{ old('alert_threshold', $budget->alert_threshold) }}" class="form-control">
                @error('alert_threshold')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="note" class="form-label">Ghi chú</label>
                <input id="note" name="note" type="text" value="{{ old('note', $budget->note) }}" class="form-control">
            </div>

            <div class="form-footer">
                <a href="{{ route('budgets.index', ['month' => $budget->month, 'year' => $budget->year]) }}" class="btn btn-outline">Hủy</a>
                <button type="submit" class="btn btn-primary">Lưu cập nhật</button>
            </div>
        </form>
    </div>
@endsection
