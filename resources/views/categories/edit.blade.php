@extends('layouts.app', [
    'title' => 'Chỉnh sửa danh mục',
    'header' => 'Chỉnh sửa danh mục: ' . $category->name,
])

@section('content')
    <div class="max-w-xl mx-auto w-full bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-xs">
        <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
            <h2 class="text-base font-bold text-slate-900">Cập nhật danh mục</h2>
            <a href="{{ route('categories.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">← Quay lại</a>
        </div>

        <form method="POST" action="{{ route('categories.update', $category) }}" class="flex flex-col gap-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">Nhóm danh mục</label>
                <select name="type" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900">
                    <option value="expense" @selected(old('type', $category->type->value) === 'expense')>📤 Danh mục Chi tiêu</option>
                    <option value="income" @selected(old('type', $category->type->value) === 'income')>📥 Danh mục Thu nhập</option>
                </select>
                @error('type')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="name" class="block text-sm font-semibold text-slate-700 mb-1">Tên danh mục *</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    required
                    value="{{ old('name', $category->name) }}"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900"
                >
                @error('name')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="icon" class="block text-sm font-semibold text-slate-700 mb-1">Biểu tượng *</label>
                    <input
                        id="icon"
                        name="icon"
                        type="text"
                        required
                        value="{{ old('icon', $category->icon) }}"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-center"
                    >
                    @error('icon')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="color" class="block text-sm font-semibold text-slate-700 mb-1">Màu sắc *</label>
                    <input
                        id="color"
                        name="color"
                        type="color"
                        value="{{ old('color', $category->color) }}"
                        class="w-full h-10 rounded-xl border border-slate-300 p-1 bg-white cursor-pointer"
                    >
                    @error('color')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-slate-700 mb-1">Mô tả</label>
                <input
                    id="description"
                    name="description"
                    type="text"
                    value="{{ old('description', $category->description) }}"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900"
                >
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('categories.index') }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Hủy
                </a>
                <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-700 cursor-pointer">
                    Lưu thay đổi
                </button>
            </div>
        </form>
    </div>
@endsection
