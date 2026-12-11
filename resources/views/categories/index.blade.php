@extends('layouts.app', [
    'title' => 'Quản lý danh mục Thu & Chi',
    'header' => 'Danh mục Thu nhập & Chi tiêu',
])

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Create Category Form -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-slate-900">Thêm danh mục mới</h2>
                <form method="POST" action="{{ route('categories.seed_defaults') }}">
                    @csrf
                    <button
                        type="submit"
                        class="text-xs font-semibold text-indigo-600 hover:underline cursor-pointer"
                        title="Khôi phục các danh mục mặc định còn thiếu"
                    >
                        + Mặc định
                    </button>
                </form>
            </div>

            <form method="POST" action="{{ route('categories.store') }}" class="flex flex-col gap-4">
                @csrf

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nhóm danh mục *</label>
                    <select name="type" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900">
                        <option value="expense" @selected(old('type', 'expense') === 'expense')>📤 Danh mục Chi tiêu</option>
                        <option value="income" @selected(old('type') === 'income')>📥 Danh mục Thu nhập</option>
                    </select>
                    @error('type')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-600 mb-1">Tên danh mục *</label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        required
                        value="{{ old('name') }}"
                        placeholder="Ví dụ: Thể thao, Thú cưng..."
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none"
                    >
                    @error('name')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="icon" class="block text-xs font-semibold text-slate-600 mb-1">Biểu tượng *</label>
                        <input
                            id="icon"
                            name="icon"
                            type="text"
                            required
                            value="{{ old('icon', '💳') }}"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-center"
                        >
                        @error('icon')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="color" class="block text-xs font-semibold text-slate-600 mb-1">Màu biểu đồ *</label>
                        <input
                            id="color"
                            name="color"
                            type="color"
                            value="{{ old('color', '#6366f1') }}"
                            class="w-full h-10 rounded-xl border border-slate-300 p-1 bg-white cursor-pointer"
                        >
                        @error('color')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex flex-wrap gap-1.5">
                    @foreach (['🍜', '🛵', '🏠', '🛍️', '🎬', '💊', '📚', '✈️', '☕', '💼', '🎁', '📈'] as $emoji)
                        <button
                            type="button"
                            onclick="document.getElementById('icon').value='{{ $emoji }}'"
                            class="h-8 w-8 rounded-lg bg-slate-100 hover:bg-indigo-50 text-base flex items-center justify-center cursor-pointer"
                        >
                            {{ $emoji }}
                        </button>
                    @endforeach
                </div>

                <div>
                    <label for="description" class="block text-xs font-semibold text-slate-600 mb-1">Mô tả ngắn</label>
                    <input
                        id="description"
                        name="description"
                        type="text"
                        value="{{ old('description') }}"
                        placeholder="Ghi chú phạm vi danh mục..."
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-slate-900"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700 transition cursor-pointer"
                >
                    + Tạo danh mục
                </button>
            </form>
        </div>

        <!-- Categories List -->
        <div class="lg:col-span-8 flex flex-col gap-6">
            <!-- Expense Categories -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-slate-900">📤 Danh mục Chi tiêu ({{ $expenseCategories->count() }})</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach ($expenseCategories as $cat)
                        <div class="rounded-xl border border-slate-200/80 p-3.5 flex items-center justify-between gap-3 hover:border-slate-300 transition">
                            <div class="flex items-center gap-3 min-w-0">
                                <span
                                    class="h-10 w-10 rounded-xl flex items-center justify-center text-lg shrink-0"
                                    style="background-color: {{ $cat->color . '20' }}; border: 1px solid {{ $cat->color . '40' }}"
                                >
                                    {{ $cat->icon }}
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-slate-900 truncate">{{ $cat->name }}</p>
                                    <p class="text-xs text-slate-500">
                                        {{ $cat->transactions_count }} giao dịch · {{ number_format((float) ($cat->transactions_sum_amount ?? 0), 0, ',', '.') }} ₫
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-1.5 shrink-0">
                                <a
                                    href="{{ route('categories.edit', $cat) }}"
                                    class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50"
                                >
                                    Sửa
                                </a>
                                <form
                                    method="POST"
                                    action="{{ route('categories.destroy', $cat) }}"
                                    onsubmit="return confirm('Xóa danh mục {{ $cat->name }}?');"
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
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Income Categories -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-slate-900">📥 Danh mục Thu nhập ({{ $incomeCategories->count() }})</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach ($incomeCategories as $cat)
                        <div class="rounded-xl border border-slate-200/80 p-3.5 flex items-center justify-between gap-3 hover:border-slate-300 transition">
                            <div class="flex items-center gap-3 min-w-0">
                                <span
                                    class="h-10 w-10 rounded-xl flex items-center justify-center text-lg shrink-0"
                                    style="background-color: {{ $cat->color . '20' }}; border: 1px solid {{ $cat->color . '40' }}"
                                >
                                    {{ $cat->icon }}
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-slate-900 truncate">{{ $cat->name }}</p>
                                    <p class="text-xs text-slate-500">
                                        {{ $cat->transactions_count }} giao dịch · {{ number_format((float) ($cat->transactions_sum_amount ?? 0), 0, ',', '.') }} ₫
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-1.5 shrink-0">
                                <a
                                    href="{{ route('categories.edit', $cat) }}"
                                    class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50"
                                >
                                    Sửa
                                </a>
                                <form
                                    method="POST"
                                    action="{{ route('categories.destroy', $cat) }}"
                                    onsubmit="return confirm('Xóa danh mục {{ $cat->name }}?');"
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
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
