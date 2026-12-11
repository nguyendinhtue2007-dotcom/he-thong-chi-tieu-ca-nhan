@php
    $selectedType = old('type', isset($transaction) ? $transaction->type->value : ($defaultType ?? 'expense'));
    $selectedCategoryId = (int) old('category_id', isset($transaction) ? $transaction->category_id : 0);
    $selectedPayment = old('payment_method', isset($transaction) ? $transaction->payment_method->value : 'cash');
    $selectedDate = old('transaction_date', isset($transaction) ? $transaction->transaction_date->format('Y-m-d') : now()->toDateString());
    $selectedAmount = old('amount', isset($transaction) ? (int) $transaction->amount : '');

    $categoryPayload = $categories->map(fn ($c) => [
        'id' => $c->id,
        'name' => $c->name,
        'icon' => $c->icon,
        'type' => $c->type->value,
    ])->values();
@endphp

<div class="flex flex-col gap-5">
    <!-- Transaction Type Radio Tabs -->
    <div>
        <label class="block text-sm font-semibold text-slate-700 mb-2">Loại giao dịch</label>
        <div class="grid grid-cols-2 gap-3">
            <label class="cursor-pointer">
                <input
                    type="radio"
                    name="type"
                    value="expense"
                    class="peer sr-only tx-type-radio"
                    @checked($selectedType === 'expense')
                >
                <div class="rounded-xl border-2 border-slate-200 px-4 py-3 text-center text-sm font-semibold text-slate-600 peer-checked:border-rose-500 peer-checked:bg-rose-50 peer-checked:text-rose-700 transition">
                    📤 Khoản chi tiêu
                </div>
            </label>

            <label class="cursor-pointer">
                <input
                    type="radio"
                    name="type"
                    value="income"
                    class="peer sr-only tx-type-radio"
                    @checked($selectedType === 'income')
                >
                <div class="rounded-xl border-2 border-slate-200 px-4 py-3 text-center text-sm font-semibold text-slate-600 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700 transition">
                    📥 Khoản thu nhập
                </div>
            </label>
        </div>
        @error('type')
            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="amount" class="block text-sm font-semibold text-slate-700 mb-1">Số tiền (VNĐ) *</label>
            <input
                id="amount"
                name="amount"
                type="number"
                min="1000"
                step="500"
                required
                value="{{ $selectedAmount }}"
                placeholder="Ví dụ: 150000"
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
            >
            @error('amount')
                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="transaction_date" class="block text-sm font-semibold text-slate-700 mb-1">Ngày giao dịch *</label>
            <input
                id="transaction_date"
                name="transaction_date"
                type="date"
                required
                value="{{ $selectedDate }}"
                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
            >
            @error('transaction_date')
                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <div class="flex items-center justify-between mb-1">
                <label for="category_id" class="block text-sm font-semibold text-slate-700">Danh mục *</label>
                <a href="{{ route('categories.index') }}" class="text-xs font-medium text-indigo-600 hover:underline">+ Quản lý danh mục</a>
            </div>
            <select
                id="category_id"
                name="category_id"
                required
                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
            >
                @foreach ($categories as $cat)
                    <option
                        value="{{ $cat->id }}"
                        data-type="{{ $cat->type->value }}"
                        @selected($cat->id === $selectedCategoryId)
                    >
                        {{ $cat->icon }} {{ $cat->name }} ({{ $cat->type->label() }})
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="payment_method" class="block text-sm font-semibold text-slate-700 mb-1">Phương thức thanh toán *</label>
            <select
                id="payment_method"
                name="payment_method"
                required
                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
            >
                @foreach ($paymentMethods as $method)
                    <option value="{{ $method->value }}" @selected($selectedPayment === $method->value)>
                        {{ $method->label() }}
                    </option>
                @endforeach
            </select>
            @error('payment_method')
                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="title" class="block text-sm font-semibold text-slate-700 mb-1">Nội dung giao dịch *</label>
        <input
            id="title"
            name="title"
            type="text"
            required
            maxlength="150"
            value="{{ old('title', $transaction->title ?? '') }}"
            placeholder="Ví dụ: Đi siêu thị mua thực phẩm, Tiền lương tháng..."
            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
        >
        @error('title')
            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="note" class="block text-sm font-semibold text-slate-700 mb-1">Ghi chú chi tiết (tùy chọn)</label>
        <textarea
            id="note"
            name="note"
            rows="3"
            placeholder="Thêm thông tin bổ sung, địa điểm, hóa đơn..."
            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
        >{{ old('note', $transaction->note ?? '') }}</textarea>
        @error('note')
            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
        @enderror
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const allCategories = {{ Js::from($categoryPayload) }};
        const categorySelect = document.getElementById('category_id');
        const radios = document.querySelectorAll('.tx-type-radio');
        let initialCategoryId = {{ Js::from($selectedCategoryId) }};

        function refreshCategoryOptions(type) {
            const currentVal = Number(categorySelect.value || initialCategoryId);
            const filtered = allCategories.filter(c => c.type === type);

            categorySelect.innerHTML = '';
            filtered.forEach(c => {
                const opt = document.createElement('option');
                opt.value = String(c.id);
                opt.textContent = `${c.icon} ${c.name}`;
                if (c.id === currentVal) {
                    opt.selected = true;
                }
                categorySelect.appendChild(opt);
            });
        }

        const checkedRadio = document.querySelector('.tx-type-radio:checked');
        if (checkedRadio) {
            refreshCategoryOptions(checkedRadio.value);
        }

        radios.forEach(radio => {
            radio.addEventListener('change', () => {
                initialCategoryId = 0;
                refreshCategoryOptions(radio.value);
            });
        });
    });
</script>
@endpush
