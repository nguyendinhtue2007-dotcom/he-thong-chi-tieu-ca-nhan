@extends('layouts.app', [
    'title' => 'Quản lý danh mục Thu & Chi',
    'header' => 'Danh mục Thu nhập & Chi tiêu',
])

@push('styles')
<style>
    .emoji-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .emoji-btn {
        width: 32px;
        height: 32px;
        border: none;
        border-radius: 8px;
        background: var(--bg-muted);
        font-size: 16px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .emoji-btn:hover { background: var(--primary-soft); }

    .cat-list-stack {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .cat-card {
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 13px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        transition: border-color 0.15s ease;
    }

    .cat-card:hover { border-color: var(--border-strong); }

    .cat-card-left {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
    }

    .cat-icon {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .cat-name { font-size: 14px; font-weight: 700; color: var(--ink); }
    .cat-meta { font-size: 12px; color: var(--ink-muted); margin-top: 2px; }
</style>
@endpush

@section('content')
    <div class="grid-12">
        <div class="card col-span-4">
            <div class="card-header">
                <h2 class="card-title">Thêm danh mục mới</h2>
                <form method="POST" action="{{ route('categories.seed_defaults') }}">
                    @csrf
                    <button type="submit" class="link-primary" style="background:none; border:none; cursor:pointer;" title="Khôi phục các danh mục mặc định còn thiếu">
                        + Mặc định
                    </button>
                </form>
            </div>

            <form method="POST" action="{{ route('categories.store') }}" class="form-stack">
                @csrf

                <div class="form-group">
                    <label class="form-label-xs">Nhóm danh mục *</label>
                    <select name="type" class="form-control">
                        <option value="expense" @selected(old('type', 'expense') === 'expense')>📤 Danh mục Chi tiêu</option>
                        <option value="income" @selected(old('type') === 'income')>📥 Danh mục Thu nhập</option>
                    </select>
                    @error('type')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="name" class="form-label-xs">Tên danh mục *</label>
                    <input id="name" name="name" type="text" required value="{{ old('name') }}" placeholder="Ví dụ: Thể thao, Thú cưng..." class="form-control">
                    @error('name')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="icon" class="form-label-xs">Biểu tượng *</label>
                        <input id="icon" name="icon" type="text" required value="{{ old('icon', '💳') }}" class="form-control text-center">
                        @error('icon')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="color" class="form-label-xs">Màu biểu đồ *</label>
                        <input id="color" name="color" type="color" value="{{ old('color', '#6366f1') }}" class="form-control form-control-color">
                        @error('color')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="emoji-grid">
                    @foreach (['🍜', '🛵', '🏠', '🛍️', '🎬', '💊', '📚', '✈️', '☕', '💼', '🎁', '📈'] as $emoji)
                        <button type="button" class="emoji-btn" onclick="document.getElementById('icon').value='{{ $emoji }}'">
                            {{ $emoji }}
                        </button>
                    @endforeach
                </div>

                <div class="form-group">
                    <label for="description" class="form-label-xs">Mô tả ngắn</label>
                    <input id="description" name="description" type="text" value="{{ old('description') }}" placeholder="Ghi chú phạm vi danh mục..." class="form-control">
                </div>

                <button type="submit" class="btn btn-primary btn-block">+ Tạo danh mục</button>
            </form>
        </div>

        <div class="col-span-8 cat-list-stack">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">📤 Danh mục Chi tiêu ({{ $expenseCategories->count() }})</h3>
                </div>
                <div class="grid-2">
                    @foreach ($expenseCategories as $cat)
                        <div class="cat-card">
                            <div class="cat-card-left">
                                <span class="cat-icon" style="background-color: {{ $cat->color . '20' }}; border: 1px solid {{ $cat->color . '40' }};">
                                    {{ $cat->icon }}
                                </span>
                                <div style="min-width:0;">
                                    <p class="cat-name truncate">{{ $cat->name }}</p>
                                    <p class="cat-meta">{{ $cat->transactions_count }} giao dịch · {{ number_format((float) ($cat->transactions_sum_amount ?? 0), 0, ',', '.') }} ₫</p>
                                </div>
                            </div>
                            <div class="table-actions">
                                <a href="{{ route('categories.edit', $cat) }}" class="btn btn-outline btn-sm">Sửa</a>
                                <form method="POST" action="{{ route('categories.destroy', $cat) }}" onsubmit="return confirm('Xóa danh mục {{ $cat->name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Xóa</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">📥 Danh mục Thu nhập ({{ $incomeCategories->count() }})</h3>
                </div>
                <div class="grid-2">
                    @foreach ($incomeCategories as $cat)
                        <div class="cat-card">
                            <div class="cat-card-left">
                                <span class="cat-icon" style="background-color: {{ $cat->color . '20' }}; border: 1px solid {{ $cat->color . '40' }};">
                                    {{ $cat->icon }}
                                </span>
                                <div style="min-width:0;">
                                    <p class="cat-name truncate">{{ $cat->name }}</p>
                                    <p class="cat-meta">{{ $cat->transactions_count }} giao dịch · {{ number_format((float) ($cat->transactions_sum_amount ?? 0), 0, ',', '.') }} ₫</p>
                                </div>
                            </div>
                            <div class="table-actions">
                                <a href="{{ route('categories.edit', $cat) }}" class="btn btn-outline btn-sm">Sửa</a>
                                <form method="POST" action="{{ route('categories.destroy', $cat) }}" onsubmit="return confirm('Xóa danh mục {{ $cat->name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Xóa</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
