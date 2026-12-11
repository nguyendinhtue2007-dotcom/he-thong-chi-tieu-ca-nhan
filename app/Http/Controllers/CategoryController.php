<?php

namespace App\Http\Controllers;

use App\Enums\TransactionType;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use App\Services\DefaultCategoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->whereBelongsTo($request->user())
            ->withCount(['transactions', 'budgets'])
            ->withSum('transactions', 'amount')
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        return view('categories.index', [
            'expenseCategories' => $categories->where('type', TransactionType::Expense)->values(),
            'incomeCategories' => $categories->where('type', TransactionType::Income)->values(),
        ]);
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $data = $request->safe()->only(['name', 'type', 'color', 'icon', 'description']);
        $data['user_id'] = $request->user()->id;

        Category::create($data);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Đã thêm danh mục mới thành công.');
    }

    public function edit(Category $category): View
    {
        Gate::authorize('view', $category);

        return view('categories.edit', [
            'category' => $category,
        ]);
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        Gate::authorize('update', $category);

        $category->update($request->safe()->only(['name', 'type', 'color', 'icon', 'description']));

        return redirect()
            ->route('categories.index')
            ->with('success', 'Đã cập nhật danh mục thành công.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        Gate::authorize('delete', $category);

        if ($category->transactions()->exists()) {
            return redirect()
                ->route('categories.index')
                ->with('error', "Không thể xóa danh mục \"{$category->name}\" vì đang có giao dịch thu/chi thuộc danh mục này.");
        }

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Đã xóa danh mục thành công.');
    }

    public function seedDefaults(Request $request, DefaultCategoryService $defaultCategoryService): RedirectResponse
    {
        $defaultCategoryService->seedForUser($request->user());

        return redirect()
            ->route('categories.index')
            ->with('success', 'Đã bổ sung đầy đủ các danh mục mặc định.');
    }
}
