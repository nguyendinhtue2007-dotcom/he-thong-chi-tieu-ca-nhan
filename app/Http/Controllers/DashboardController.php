<?php

namespace App\Http\Controllers;

use App\Enums\TransactionType;
use App\Models\Transaction;
use App\Services\BudgetAlertService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, BudgetAlertService $budgetAlertService): View
    {
        $user = $request->user();

        $month = max(1, min(12, $request->integer('month', (int) now()->month)));
        $year = max(2000, min(2100, $request->integer('year', (int) now()->year)));

        $currentPeriod = Carbon::createFromDate($year, $month, 1);
        $prevPeriod = $currentPeriod->copy()->subMonthNoOverflow();

        $monthTransactions = Transaction::query()
            ->whereBelongsTo($user)
            ->inMonth($month, $year)
            ->with('category')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->get();

        $totalIncome = (float) $monthTransactions
            ->where('type', TransactionType::Income)
            ->sum(fn (Transaction $t): float => (float) $t->amount);

        $totalExpense = (float) $monthTransactions
            ->where('type', TransactionType::Expense)
            ->sum(fn (Transaction $t): float => (float) $t->amount);

        $netBalance = $totalIncome - $totalExpense;
        $savingsRate = $totalIncome > 0
            ? round((($totalIncome - $totalExpense) / $totalIncome) * 100, 1)
            : 0.0;

        $prevExpense = (float) Transaction::query()
            ->whereBelongsTo($user)
            ->expense()
            ->inMonth((int) $prevPeriod->month, (int) $prevPeriod->year)
            ->sum('amount');

        $expenseChangePercent = $prevExpense > 0
            ? round((($totalExpense - $prevExpense) / $prevExpense) * 100, 1)
            : null;

        // Expense breakdown by category for Donut chart
        $categoryBreakdown = $monthTransactions
            ->where('type', TransactionType::Expense)
            ->groupBy('category_id')
            ->map(function ($group) use ($totalExpense): array {
                /** @var Transaction $first */
                $first = $group->first();
                $sum = (float) $group->sum(fn (Transaction $t): float => (float) $t->amount);

                return [
                    'category_id' => $first->category_id,
                    'name' => $first->category?->name ?? 'Khác',
                    'icon' => $first->category?->icon ?? '💳',
                    'color' => $first->category?->color ?? '#6366f1',
                    'total' => $sum,
                    'count' => $group->count(),
                    'percentage' => $totalExpense > 0 ? round(($sum / $totalExpense) * 100, 1) : 0.0,
                ];
            })
            ->sortByDesc('total')
            ->values()
            ->all();

        // 6-month trend ending at selected month/year (1 query, zero N+1)
        $trendStart = $currentPeriod->copy()->subMonthsNoOverflow(5)->startOfMonth();
        $trendEnd = $currentPeriod->copy()->endOfMonth();

        $trendTransactions = Transaction::query()
            ->whereBelongsTo($user)
            ->betweenDates($trendStart->toDateString(), $trendEnd->toDateString())
            ->get(['type', 'amount', 'transaction_date']);

        $groupedTrend = $trendTransactions->groupBy(
            fn (Transaction $t): string => $t->transaction_date->format('Y-m'),
        );

        $monthlyTrend = [];
        for ($i = 5; $i >= 0; $i--) {
            $p = $currentPeriod->copy()->subMonthsNoOverflow($i);
            $key = $p->format('Y-m');
            $bucket = $groupedTrend->get($key, collect());

            $inc = (float) $bucket
                ->where('type', TransactionType::Income)
                ->sum(fn (Transaction $t): float => (float) $t->amount);
            $exp = (float) $bucket
                ->where('type', TransactionType::Expense)
                ->sum(fn (Transaction $t): float => (float) $t->amount);

            $monthlyTrend[] = [
                'key' => $key,
                'label' => 'T'.$p->format('m/y'),
                'full_label' => 'Tháng '.$p->format('m/Y'),
                'income' => $inc,
                'expense' => $exp,
                'net' => $inc - $exp,
            ];
        }

        // Daily spending inside selected month
        $daysInMonth = $currentPeriod->daysInMonth;
        $dailyGrouped = $monthTransactions
            ->where('type', TransactionType::Expense)
            ->groupBy(fn (Transaction $t): int => (int) $t->transaction_date->day);

        $dailyExpenses = [];
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $dailyExpenses[] = [
                'day' => $d,
                'label' => sprintf('%02d/%02d', $d, $month),
                'amount' => (float) ($dailyGrouped->get($d)?->sum(fn (Transaction $t): float => (float) $t->amount) ?? 0.0),
            ];
        }

        $budgetEvaluation = $budgetAlertService->evaluatePeriod($user, $month, $year);
        $recentTransactions = $monthTransactions->take(8);

        return view('dashboard', [
            'month' => $month,
            'year' => $year,
            'currentPeriod' => $currentPeriod,
            'prevPeriod' => $prevPeriod,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'netBalance' => $netBalance,
            'savingsRate' => $savingsRate,
            'prevExpense' => $prevExpense,
            'expenseChangePercent' => $expenseChangePercent,
            'categoryBreakdown' => $categoryBreakdown,
            'monthlyTrend' => $monthlyTrend,
            'dailyExpenses' => $dailyExpenses,
            'budgetEvaluation' => $budgetEvaluation,
            'recentTransactions' => $recentTransactions,
        ]);
    }
}
