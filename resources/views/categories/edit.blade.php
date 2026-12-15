@extends('layouts.app', [
    'title' => 'Chỉnh sửa danh mục',
    'header' => 'Chỉnh sửa danh mục: ' . $category->name,
])

@section('content')
    <div style="max-width:560px; width:100%; margin:0 auto;" class="card">
        <div class="card-header" style="padding-bottom:14px; border-bottom:1px solid var(--bg-muted);">
            <h2 class="card-title">Cập nhật danh mục</h2>
            <a href="{{ route('categories.index') }}" class="link-primary" style="color:var(--ink-soft);">← Quay lại</a>
        </div>

        <form method="POST" action="{{ route('categories.update', $category) }}" class="form-stack">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">Nhóm danh mục</label>
                <select name="type" class="form-control">
                    <option value="expense" @selected(old('type', $category->type->value) === 'expense')>📤 Danh mục Chi tiêu</option>
                    <option value="income" @selected(old('type', $category->type->value) === 'income')>📥 Danh mục Thu nhập</option>
                </select>
                @error('type')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="name" class="form-label">Tên danh mục *</label>
                <input id="name" name="name" type="text" required value="{{ old('name', $category->name) }}" class="form-control">
                @error('name')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label for="icon" class="form-label">Biểu tượng *</label>
                    <input id="icon" name="icon" type="text" required value="{{ old('icon', $category->icon) }}" class="form-control text-center">
                    @error('icon')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="color" class="form-label">Màu sắc *</label>
                    <input id="color" name="color" type="color" value="{{ old('color', $category->color) }}" class="form-control form-control-color">
                    @error('color')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="description" class="form-label">Mô tả</label>
                <input id="description" name="description" type="text" value="{{ old('description', $category->description) }}" class="form-control">
            </div>

            <div class="form-footer">
                <a href="{{ route('categories.index') }}" class="btn btn-outline">Hủy</a>
                <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
            </div>
        </form>
    </div>
@endsection
