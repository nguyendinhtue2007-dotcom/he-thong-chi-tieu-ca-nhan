<?php

namespace App\Services;

use App\Enums\TransactionType;
use App\Models\Budget;
use App\Models\Transaction;
use App\Models\User;

class BudgetAlertService
{
    /**
     * Evaluate all budgets and alerts for a user in a given month and year.
     *
     * @return array{
     *     items: list<array<string, mixed>>,
     *     overall: array<string, mixed>|null,
     *     categories: list<array<string, mixed>>,
     *     alerts: list<array<string, mixed>>,
     *     exceeded_count: int,
     *     warning_count: int,
     *     total_spent: float
     * }
     */
    public function evaluatePeriod(User $user, int $month, int $year): array
    {
        $budgets = Budget::query()
            ->whereBelongsTo($user)
            ->forPeriod($month, $year)
            ->with('category')
            ->get();

        $spentByCategory = Transaction::query()
            ->whereBelongsTo($user)
            ->expense()
            ->inMonth($month, $year)
            ->selectRaw('category_id, SUM(amount) as total_spent')
            ->groupBy('category_id')
            ->pluck('total_spent', 'category_id')
            ->map(fn (mixed $val): float => (float) $val);

        $totalSpent = (float) $spentByCategory->sum();

        $items = [];
        $overall = null;
        $categories = [];

        foreach ($budgets as $budget) {
            $isOverall = $budget->isOverall();
            $spent = $isOverall
                ? $totalSpent
                : (float) ($spentByCategory->get($budget->category_id, 0.0));

            $limit = (float) $budget->amount_limit;
            $percentage = $limit > 0 ? round(($spent / $limit) * 100, 1) : 0.0;
            $threshold = (int) $budget->alert_threshold;

            $status = 'safe';
            if ($spent > $limit) {
                $status = 'exceeded';
            } elseif ($percentage >= $threshold) {
                $status = 'warning';
            }

            $item = [
                'budget' => $budget,
                'id' => $budget->id,
                'is_overall' => $isOverall,
                'category_id' => $budget->category_id,
                'label' => $isOverall ? 'Tổng ngân sách tháng' : ($budget->category?->name ?? 'Danh mục'),
                'icon' => $isOverall ? '🎯' : ($budget->category?->icon ?? '💳'),
                'color' => $isOverall ? '#4f46e5' : ($budget->category?->color ?? '#6366f1'),
                'limit' => $limit,
                'spent' => $spent,
                'remaining' => max(0.0, $limit - $spent),
                'exceeded_amount' => max(0.0, $spent - $limit),
                'percentage' => $percentage,
                'bar_width' => min(100.0, $percentage),
                'threshold' => $threshold,
                'status' => $status,
                'note' => $budget->note,
            ];

            $items[] = $item;

            if ($isOverall) {
                $overall = $item;
            } else {
                $categories[] = $item;
            }
        }

        usort($categories, fn (array $a, array $b): int => $b['percentage'] <=> $a['percentage']);

        $alerts = array_values(array_filter(
            $items,
            fn (array $item): bool => in_array($item['status'], ['exceeded', 'warning'], true),
        ));

        usort($alerts, function (array $a, array $b): int {
            if ($a['status'] !== $b['status']) {
                return $a['status'] === 'exceeded' ? -1 : 1;
            }

            return $b['percentage'] <=> $a['percentage'];
        });

        $exceededCount = count(array_filter($alerts, fn (array $item): bool => $item['status'] === 'exceeded'));
        $warningCount = count(array_filter($alerts, fn (array $item): bool => $item['status'] === 'warning'));

        return [
            'items' => $items,
            'overall' => $overall,
            'categories' => $categories,
            'alerts' => $alerts,
            'exceeded_count' => $exceededCount,
            'warning_count' => $warningCount,
            'total_spent' => $totalSpent,
        ];
    }

    /**
     * Generate immediate flash alert messages after recording or updating an expense transaction.
     *
     * @return list<string>
     */
    public function checkTransactionAlerts(User $user, Transaction $transaction): array
    {
        if ($transaction->type !== TransactionType::Expense) {
            return [];
        }

        $month = (int) $transaction->transaction_date->month;
        $year = (int) $transaction->transaction_date->year;

        $evaluation = $this->evaluatePeriod($user, $month, $year);
        $messages = [];

        foreach ($evaluation['alerts'] as $alert) {
            $matchesCategory = ! $alert['is_overall'] && (int) $alert['category_id'] === (int) $transaction->category_id;
            $matchesOverall = $alert['is_overall'];

            if (! $matchesCategory && ! $matchesOverall) {
                continue;
            }

            if ($alert['status'] === 'exceeded') {
                $exceededFormatted = number_format($alert['exceeded_amount'], 0, ',', '.').' ₫';
                $limitFormatted = number_format($alert['limit'], 0, ',', '.').' ₫';
                $messages[] = "Cảnh báo vượt ngân sách: {$alert['label']} tháng {$month}/{$year} đã vượt hạn mức ({$limitFormatted}) số tiền {$exceededFormatted} ({$alert['percentage']}%).";
            } elseif ($alert['status'] === 'warning') {
                $messages[] = "Lưu ý ngân sách: {$alert['label']} tháng {$month}/{$year} đã sử dụng {$alert['percentage']}% hạn mức (ngưỡng cảnh báo {$alert['threshold']}%).";
            }
        }

        return $messages;
    }
}
