<?php

namespace App\Http\Requests;

use App\Enums\TransactionType;
use App\Models\Budget;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateBudgetRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Budget|null $budget */
        $budget = $this->route('budget');

        return $budget !== null && ($this->user()?->can('update', $budget) ?? false);
    }

    protected function prepareForValidation(): void
    {
        if ($this->input('category_id') === '' || $this->input('category_id') === 'overall') {
            $this->merge(['category_id' => null]);
        }
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')
                    ->where('user_id', $this->user()?->id)
                    ->where('type', TransactionType::Expense->value),
            ],
            'month' => ['required', 'integer', 'between:1,12'],
            'year' => ['required', 'integer', 'between:2000,2100'],
            'amount_limit' => ['required', 'numeric', 'min:1000', 'max:999999999999'],
            'alert_threshold' => ['required', 'integer', 'between:1,100'],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['category_id', 'month', 'year'])) {
                    return;
                }

                /** @var Budget $budget */
                $budget = $this->route('budget');
                $categoryId = $this->input('category_id');

                $existsQuery = Budget::query()
                    ->where('user_id', $this->user()?->id)
                    ->where('month', $this->integer('month'))
                    ->where('year', $this->integer('year'))
                    ->where('id', '!=', $budget->id);

                if ($categoryId === null) {
                    $existsQuery->whereNull('category_id');
                } else {
                    $existsQuery->where('category_id', (int) $categoryId);
                }

                if ($existsQuery->exists()) {
                    $validator->errors()->add(
                        'category_id',
                        'Hạn mức ngân sách cho mục này trong tháng đã tồn tại.',
                    );
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category_id.exists' => 'Chỉ có thể đặt hạn mức ngân sách cho danh mục chi tiêu hợp lệ.',
            'amount_limit.required' => 'Vui lòng nhập hạn mức chi tiêu.',
            'amount_limit.min' => 'Hạn mức tối thiểu là 1.000 ₫.',
            'alert_threshold.between' => 'Ngưỡng cảnh báo phải từ 1% đến 100%.',
        ];
    }
}
