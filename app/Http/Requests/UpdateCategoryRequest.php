<?php

namespace App\Http\Requests;

use App\Enums\TransactionType;
use App\Models\Category;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Category|null $category */
        $category = $this->route('category');

        return $category !== null && ($this->user()?->can('update', $category) ?? false);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Category $category */
        $category = $this->route('category');

        return [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'name')
                    ->where('user_id', $this->user()?->id)
                    ->where('type', $this->string('type')->toString())
                    ->ignore($category->id),
            ],
            'type' => ['required', Rule::enum(TransactionType::class)],
            'color' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'icon' => ['required', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->has('type')) {
                    return;
                }

                /** @var Category $category */
                $category = $this->route('category');
                $newType = $this->string('type')->toString();

                if ($category->type->value !== $newType && ($category->transactions()->exists() || $category->budgets()->exists())) {
                    $validator->errors()->add(
                        'type',
                        'Không thể đổi loại danh mục khi đã có giao dịch hoặc ngân sách liên kết.',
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
            'name.required' => 'Vui lòng nhập tên danh mục.',
            'name.unique' => 'Danh mục này đã tồn tại trong cùng nhóm thu/chi.',
            'color.regex' => 'Mã màu không hợp lệ (ví dụ: #6366f1).',
            'icon.required' => 'Vui lòng chọn biểu tượng danh mục.',
        ];
    }
}
