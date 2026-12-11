<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMethod;
use App\Enums\TransactionType;
use App\Models\Category;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $reportData = $this->buildReportData($request);

        $categories = Category::query()
            ->whereBelongsTo($request->user())
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        return view('reports.index', array_merge($reportData, [
            'categories' => $categories,
            'paymentMethods' => PaymentMethod::cases(),
        ]));
    }

    public function print(Request $request): View
    {
        $reportData = $this->buildReportData($request);

        return view('reports.print', $reportData);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $data = $this->buildReportData($request);
        $filename = sprintf(
            'bao-cao-chi-tieu-%s-den-%s.csv',
            $data['startDate'],
            $data['endDate'],
        );

        return response()->streamDownload(function () use ($data): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            // Write UTF-8 BOM for Microsoft Excel compatibility with Vietnamese diacritics
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['BÁO CÁO THU CHI CÁ NHÂN']);
            fputcsv($handle, ['Kỳ báo cáo', "Từ {$data['startFormatted']} đến {$data['endFormatted']}"]);
            fputcsv($handle, ['Ngày xuất báo cáo', now()->format('d/m/Y H:i')]);
            fputcsv($handle, []);

            fputcsv($handle, ['TỔNG HỢP CHUNG', 'GIÁ TRỊ (VNĐ)']);
            fputcsv($handle, ['Tổng thu nhập', number_format($data['totalIncome'], 0, '', '')]);
            fputcsv($handle, ['Tổng chi tiêu', number_format($data['totalExpense'], 0, '', '')]);
            fputcsv($handle, ['Số dư ròng (Thu - Chi)', number_format($data['netBalance'], 0, '', '')]);
            fputcsv($handle, ['Chi tiêu trung bình / ngày', number_format($data['avgDailyExpense'], 0, '', '')]);
            fputcsv($handle, ['Tổng số giao dịch', (string) $data['transactions']->count()]);
            fputcsv($handle, []);

            if ($data['expenseByCategory'] !== []) {
                fputcsv($handle, ['THỐNG KÊ CHI TIÊU THEO DANH MỤC']);
                fputcsv($handle, ['Danh mục', 'Số giao dịch', 'Tổng chi (VNĐ)', 'Tỷ trọng (%)']);
                foreach ($data['expenseByCategory'] as $row) {
                    fputcsv($handle, [
                        $this->sanitizeCsvCell($row['name']),
                        (string) $row['count'],
                        number_format($row['total'], 0, '', ''),
                        (string) $row['percentage'].'%',
                    ]);
                }
                fputcsv($handle, []);
            }

            fputcsv($handle, ['CHI TIẾT GIAO DỊCH']);
            fputcsv($handle, [
                'STT',
                'Ngày giao dịch',
                'Loại',
                'Danh mục',
                'Nội dung',
                'Phương thức thanh toán',
                'Số tiền (VNĐ)',
                'Ghi chú',
            ]);

            foreach ($data['transactions'] as $index => $transaction) {
                /** @var Transaction $transaction */
                fputcsv($handle, [
                    (string) ($index + 1),
                    $transaction->transaction_date->format('d/m/Y'),
                    $transaction->type->label(),
                    $this->sanitizeCsvCell($transaction->category?->name ?? 'Khác'),
                    $this->sanitizeCsvCell($transaction->title),
                    $transaction->payment_method->label(),
                    number_format((float) $transaction->amount, 0, '', ''),
                    $this->sanitizeCsvCell((string) ($transaction->note ?? '')),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return array{
     *     startDate: string,
     *     endDate: string,
     *     startFormatted: string,
     *     endFormatted: string,
     *     selectedType: string,
     *     selectedCategoryId: int|null,
     *     selectedPaymentMethod: string,
     *     transactions: Collection<int, Transaction>,
     *     totalIncome: float,
     *     totalExpense: float,
     *     netBalance: float,
     *     daysCount: int,
     *     avgDailyExpense: float,
     *     largestExpense: Transaction|null,
     *     expenseByCategory: list<array<string, mixed>>,
     *     incomeByCategory: list<array<string, mixed>>,
     *     byPaymentMethod: list<array<string, mixed>>
     * }
     */
    private function buildReportData(Request $request): array
    {
        $user = $request->user();

        $defaultStart = now()->startOfMonth()->toDateString();
        $defaultEnd = now()->endOfMonth()->toDateString();

        try {
            $start = Carbon::parse($request->string('start_date', $defaultStart)->toString())->startOfDay();
        } catch (\Throwable) {
            $start = now()->startOfMonth();
        }

        try {
            $end = Carbon::parse($request->string('end_date', $defaultEnd)->toString())->endOfDay();
        } catch (\Throwable) {
            $end = now()->endOfMonth();
        }

        if ($start->greaterThan($end)) {
            [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
        }

        $startDate = $start->toDateString();
        $endDate = $end->toDateString();

        $query = Transaction::query()
            ->whereBelongsTo($user)
            ->with('category')
            ->betweenDates($startDate, $endDate);

        $selectedType = $request->string('type')->toString();
        if (in_array($selectedType, TransactionType::values(), true)) {
            $query->where('type', $selectedType);
        } else {
            $selectedType = '';
        }

        $selectedCategoryId = $request->filled('category_id') ? $request->integer('category_id') : null;
        if ($selectedCategoryId !== null) {
            $query->where('category_id', $selectedCategoryId);
        }

        $selectedPaymentMethod = $request->string('payment_method')->toString();
        if (in_array($selectedPaymentMethod, PaymentMethod::values(), true)) {
            $query->where('payment_method', $selectedPaymentMethod);
        } else {
            $selectedPaymentMethod = '';
        }

        $transactions = $query
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->get();

        $totalIncome = (float) $transactions
            ->where('type', TransactionType::Income)
            ->sum(fn (Transaction $t): float => (float) $t->amount);

        $totalExpense = (float) $transactions
            ->where('type', TransactionType::Expense)
            ->sum(fn (Transaction $t): float => (float) $t->amount);

        $daysCount = max(1, (int) $start->copy()->startOfDay()->diffInDays($end->copy()->startOfDay()) + 1);
        $avgDailyExpense = round($totalExpense / $daysCount, 0);

        /** @var Transaction|null $largestExpense */
        $largestExpense = $transactions
            ->where('type', TransactionType::Expense)
            ->sortByDesc(fn (Transaction $t): float => (float) $t->amount)
            ->first();

        $expenseByCategory = $this->aggregateByCategory(
            $transactions->where('type', TransactionType::Expense),
            $totalExpense,
        );

        $incomeByCategory = $this->aggregateByCategory(
            $transactions->where('type', TransactionType::Income),
            $totalIncome,
        );

        $byPaymentMethod = $transactions
            ->where('type', TransactionType::Expense)
            ->groupBy(fn (Transaction $t): string => $t->payment_method->value)
            ->map(function ($group) use ($totalExpense): array {
                /** @var Transaction $first */
                $first = $group->first();
                $sum = (float) $group->sum(fn (Transaction $t): float => (float) $t->amount);

                return [
                    'method' => $first->payment_method->value,
                    'label' => $first->payment_method->label(),
                    'count' => $group->count(),
                    'total' => $sum,
                    'percentage' => $totalExpense > 0 ? round(($sum / $totalExpense) * 100, 1) : 0.0,
                ];
            })
            ->sortByDesc('total')
            ->values()
            ->all();

        return [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'startFormatted' => $start->format('d/m/Y'),
            'endFormatted' => $end->format('d/m/Y'),
            'selectedType' => $selectedType,
            'selectedCategoryId' => $selectedCategoryId,
            'selectedPaymentMethod' => $selectedPaymentMethod,
            'transactions' => $transactions,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'netBalance' => $totalIncome - $totalExpense,
            'daysCount' => $daysCount,
            'avgDailyExpense' => $avgDailyExpense,
            'largestExpense' => $largestExpense,
            'expenseByCategory' => $expenseByCategory,
            'incomeByCategory' => $incomeByCategory,
            'byPaymentMethod' => $byPaymentMethod,
        ];
    }

    /**
     * @param  Collection<int, Transaction>  $items
     * @return list<array<string, mixed>>
     */
    private function aggregateByCategory(Collection $items, float $grandTotal): array
    {
        return $items
            ->groupBy('category_id')
            ->map(function ($group) use ($grandTotal): array {
                /** @var Transaction $first */
                $first = $group->first();
                $sum = (float) $group->sum(fn (Transaction $t): float => (float) $t->amount);

                return [
                    'category_id' => $first->category_id,
                    'name' => $first->category?->name ?? 'Khác',
                    'icon' => $first->category?->icon ?? '💳',
                    'color' => $first->category?->color ?? '#6366f1',
                    'count' => $group->count(),
                    'total' => $sum,
                    'percentage' => $grandTotal > 0 ? round(($sum / $grandTotal) * 100, 1) : 0.0,
                ];
            })
            ->sortByDesc('total')
            ->values()
            ->all();
    }

    private function sanitizeCsvCell(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$value;
        }

        return $value;
    }
}
