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

@push('styles')
<style>
    .type-tabs {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .type-tab-label {
        cursor: pointer;
        display: block;
    }

    .type-tab-radio {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .type-tab-box {
        border: 2px solid var(--border);
        border-radius: var(--radius-md);
        padding: 12px 14px;
        text-align: center;
        font-size: 13.5px;
        font-weight: 600;
        color: var(--ink-soft);
        transition: all 0.15s ease;
    }

    .type-tab-radio[value="expense"]:checked + .type-tab-box {
        border-color: var(--red);
        background: var(--red-soft);
        color: var(--red-hover);
    }

    .type-tab-radio[value="income"]:checked + .type-tab-box {
        border-color: var(--green);
        background: var(--green-soft);
        color: var(--green-hover);
    }
</style>
@endpush

<div class="form-stack">
    <div class="form-group">
        <label class="form-label">Loại giao dịch</label>
        <div class="type-tabs">
            <label class="type-tab-label">
                <input
                    type="radio"
                    name="type"
                    value="expense"
                    class="type-tab-radio tx-type-radio"
                    @checked($selectedType === 'expense')
                >
                <div class="type-tab-box">📤 Khoản chi tiêu</div>
            </label>

            <label class="type-tab-label">
                <input
                    type="radio"
                    name="type"
                    value="income"
                    class="type-tab-radio tx-type-radio"
                    @checked($selectedType === 'income')
                >
                <div class="type-tab-box">📥 Khoản thu nhập</div>
            </label>
        </div>
        @error('type')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid-2">
        <div class="form-group">
            <label for="amount" class="form-label">Số tiền (VNĐ) *</label>
            <input
                id="amount"
                name="amount"
                type="number"
                min="1000"
                step="500"
                required
                value="{{ $selectedAmount }}"
                placeholder="Ví dụ: 150000"
                class="form-control"
                style="font-weight:700;"
            >
            @error('amount')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="transaction_date" class="form-label">Ngày giao dịch *</label>
            <input
                id="transaction_date"
                name="transaction_date"
                type="date"
                required
                value="{{ $selectedDate }}"
                class="form-control"
            >
            @error('transaction_date')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid-2">
        <div class="form-group">
            <div class="flex-between">
                <label for="category_id" class="form-label">Danh mục *</label>
                <a href="{{ route('categories.index') }}" class="link-primary">+ Quản lý danh mục</a>
            </div>
            <select id="category_id" name="category_id" required class="form-control">
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" data-type="{{ $cat->type->value }}" @selected($cat->id === $selectedCategoryId)>
                        {{ $cat->icon }} {{ $cat->name }} ({{ $cat->type->label() }})
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="payment_method" class="form-label">Phương thức thanh toán *</label>
            <select id="payment_method" name="payment_method" required class="form-control">
                @foreach ($paymentMethods as $method)
                    <option value="{{ $method->value }}" @selected($selectedPayment === $method->value)>
                        {{ $method->label() }}
                    </option>
                @endforeach
            </select>
            @error('payment_method')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="form-group">
        <label for="title" class="form-label">Nội dung giao dịch *</label>
        <input
            id="title"
            name="title"
            type="text"
            required
            maxlength="150"
            value="{{ old('title', $transaction->title ?? '') }}"
            placeholder="Ví dụ: Đi siêu thị mua thực phẩm, Tiền lương tháng..."
            class="form-control"
        >
        @error('title')
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="note" class="form-label">Ghi chú chi tiết (tùy chọn)</label>
        <textarea
            id="note"
            name="note"
            rows="3"
            placeholder="Thêm thông tin bổ sung, địa điểm, hóa đơn..."
            class="form-control"
        >{{ old('note', $transaction->note ?? '') }}</textarea>
        @error('note')
            <p class="form-error">{{ $message }}</p>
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
                if (c.id === currentVal) opt.selected = true;
                categorySelect.appendChild(opt);
            });
        }

        const checkedRadio = document.querySelector('.tx-type-radio:checked');
        if (checkedRadio) refreshCategoryOptions(checkedRadio.value);

        radios.forEach(radio => {
            radio.addEventListener('change', () => {
                initialCategoryId = 0;
                refreshCategoryOptions(radio.value);
            });
        });
    });
</script>
@endpush
