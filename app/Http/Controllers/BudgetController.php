<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBudgetRequest;
use App\Http\Requests\UpdateBudgetRequest;
use App\Models\Budget;
use App\Models\Category;
use App\Services\BudgetAlertService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class BudgetController extends Controller
{
    public function index(Request $request, BudgetAlertService $budgetAlertService): View
    {
        $user = $request->user();

        $month = max(1, min(12, $request->integer('month', (int) now()->month)));
        $year = max(2000, min(2100, $request->integer('year', (int) now()->year)));

        $evaluation = $budgetAlertService->evaluatePeriod($user, $month, $year);

        $expenseCategories = Category::query()
            ->whereBelongsTo($user)
            ->expense()
            ->orderBy('name')
            ->get();

        $budgetedCategoryIds = collect($evaluation['categories'])
            ->pluck('category_id')
            ->filter()
            ->all();

        return view('budgets.index', [
            'month' => $month,
            'year' => $year,
            'evaluation' => $evaluation,
            'expenseCategories' => $expenseCategories,
            'budgetedCategoryIds' => $budgetedCategoryIds,
            'hasOverallBudget' => $evaluation['overall'] !== null,
        ]);
    }

    public function store(StoreBudgetRequest $request): RedirectResponse
    {
        $data = $request->safe()->only([
            'category_id',
            'month',
            'year',
            'amount_limit',
            'alert_threshold',
            'note',
        ]);
        $data['user_id'] = $request->user()->id;

        $budget = Budget::create($data);

        return redirect()
            ->route('budgets.index', ['month' => $budget->month, 'year' => $budget->year])
            ->with('success', 'Đã thiết lập hạn mức ngân sách thành công.');
    }

    public function edit(Request $request, Budget $budget): View
    {
        Gate::authorize('view', $budget);

        $expenseCategories = Category::query()
            ->whereBelongsTo($request->user())
            ->expense()
            ->orderBy('name')
            ->get();

        return view('budgets.edit', [
            'budget' => $budget,
            'expenseCategories' => $expenseCategories,
        ]);
    }

    public function update(UpdateBudgetRequest $request, Budget $budget): RedirectResponse
    {
        Gate::authorize('update', $budget);

        $budget->update($request->safe()->only([
            'category_id',
            'month',
            'year',
            'amount_limit',
            'alert_threshold',
            'note',
        ]));

        return redirect()
            ->route('budgets.index', ['month' => $budget->month, 'year' => $budget->year])
            ->with('success', 'Đã cập nhật kế hoạch ngân sách thành công.');
    }

    public function destroy(Budget $budget): RedirectResponse
    {
        Gate::authorize('delete', $budget);

        $month = $budget->month;
        $year = $budget->year;

        $budget->delete();

        return redirect()
            ->route('budgets.index', ['month' => $month, 'year' => $year])
            ->with('success', 'Đã xóa hạn mức ngân sách.');
    }

    public function copyPreviousMonth(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'month' => ['required', 'integer', 'between:1,12'],
            'year' => ['required', 'integer', 'between:2000,2100'],
        ]);

        $user = $request->user();
        $targetMonth = (int) $validated['month'];
        $targetYear = (int) $validated['year'];

        $prevPeriod = Carbon::createFromDate($targetYear, $targetMonth, 1)->subMonthNoOverflow();

        $previousBudgets = Budget::query()
            ->whereBelongsTo($user)
            ->forPeriod((int) $prevPeriod->month, (int) $prevPeriod->year)
            ->get();

        if ($previousBudgets->isEmpty()) {
            return redirect()
                ->route('budgets.index', ['month' => $targetMonth, 'year' => $targetYear])
                ->with('error', "Tháng {$prevPeriod->format('m/Y')} chưa có kế hoạch ngân sách nào để sao chép.");
        }

        $copiedCount = 0;

        foreach ($previousBudgets as $prevBudget) {
            $existsQuery = Budget::query()
                ->whereBelongsTo($user)
                ->forPeriod($targetMonth, $targetYear);

            if ($prevBudget->category_id === null) {
                $existsQuery->whereNull('category_id');
            } else {
                $existsQuery->where('category_id', $prevBudget->category_id);
            }

            if (! $existsQuery->exists()) {
                Budget::create([
                    'user_id' => $user->id,
                    'category_id' => $prevBudget->category_id,
                    'month' => $targetMonth,
                    'year' => $targetYear,
                    'amount_limit' => $prevBudget->amount_limit,
                    'alert_threshold' => $prevBudget->alert_threshold,
                    'note' => $prevBudget->note,
                ]);
                $copiedCount++;
            }
        }

        return redirect()
            ->route('budgets.index', ['month' => $targetMonth, 'year' => $targetYear])
            ->with('success', "Đã sao chép {$copiedCount} hạn mức ngân sách từ tháng {$prevPeriod->format('m/Y')}.");
    }
}
