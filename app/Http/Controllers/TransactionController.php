<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMethod;
use App\Enums\TransactionType;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\Category;
use App\Models\Transaction;
use App\Services\BudgetAlertService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $query = Transaction::query()
            ->whereBelongsTo($user)
            ->with('category');

        $this->applyFilters($query, $request);

        $filteredIncome = (float) (clone $query)->income()->sum('amount');
        $filteredExpense = (float) (clone $query)->expense()->sum('amount');

        $transactions = $query
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::query()
            ->whereBelongsTo($user)
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        return view('transactions.index', [
            'transactions' => $transactions,
            'categories' => $categories,
            'paymentMethods' => PaymentMethod::cases(),
            'filteredIncome' => $filteredIncome,
            'filteredExpense' => $filteredExpense,
            'filteredBalance' => $filteredIncome - $filteredExpense,
        ]);
    }

    public function create(Request $request): View
    {
        $categories = Category::query()
            ->whereBelongsTo($request->user())
            ->orderBy('name')
            ->get();

        $defaultType = in_array($request->string('type')->toString(), TransactionType::values(), true)
            ? $request->string('type')->toString()
            : TransactionType::Expense->value;

        return view('transactions.create', [
            'categories' => $categories,
            'paymentMethods' => PaymentMethod::cases(),
            'defaultType' => $defaultType,
        ]);
    }

    public function store(StoreTransactionRequest $request, BudgetAlertService $budgetAlertService): RedirectResponse
    {
        $user = $request->user();

        $data = $request->safe()->only([
            'type',
            'category_id',
            'amount',
            'transaction_date',
            'title',
            'note',
            'payment_method',
        ]);
        $data['user_id'] = $user->id;

        $transaction = Transaction::create($data);

        $alertMessages = $budgetAlertService->checkTransactionAlerts($user, $transaction);

        $redirect = redirect()
            ->route('transactions.index')
            ->with('success', 'Đã ghi nhận giao dịch mới thành công.');

        if ($alertMessages !== []) {
            $redirect->with('budget_alerts', $alertMessages);
        }

        return $redirect;
    }

    public function edit(Request $request, Transaction $transaction): View
    {
        Gate::authorize('view', $transaction);

        $categories = Category::query()
            ->whereBelongsTo($request->user())
            ->orderBy('name')
            ->get();

        return view('transactions.edit', [
            'transaction' => $transaction,
            'categories' => $categories,
            'paymentMethods' => PaymentMethod::cases(),
        ]);
    }

    public function update(
        UpdateTransactionRequest $request,
        Transaction $transaction,
        BudgetAlertService $budgetAlertService,
    ): RedirectResponse {
        Gate::authorize('update', $transaction);

        $transaction->update($request->safe()->only([
            'type',
            'category_id',
            'amount',
            'transaction_date',
            'title',
            'note',
            'payment_method',
        ]));

        $alertMessages = $budgetAlertService->checkTransactionAlerts($request->user(), $transaction->refresh());

        $redirect = redirect()
            ->route('transactions.index')
            ->with('success', 'Đã cập nhật giao dịch thành công.');

        if ($alertMessages !== []) {
            $redirect->with('budget_alerts', $alertMessages);
        }

        return $redirect;
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        Gate::authorize('delete', $transaction);

        $transaction->delete();

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Đã xóa giao dịch thành công.');
    }

    /**
     * @param  Builder<Transaction>  $query
     */
    private function applyFilters(Builder $query, Request $request): void
    {
        $search = trim($request->string('search')->toString());
        if ($search !== '') {
            $query->where(function (Builder $sub) use ($search): void {
                $sub->where('title', 'like', "%{$search}%")
                    ->orWhere('note', 'like', "%{$search}%");
            });
        }

        $type = $request->string('type')->toString();
        if (in_array($type, TransactionType::values(), true)) {
            $query->where('type', $type);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        $method = $request->string('payment_method')->toString();
        if (in_array($method, PaymentMethod::values(), true)) {
            $query->where('payment_method', $method);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('transaction_date', '>=', $request->string('start_date')->toString());
        }

        if ($request->filled('end_date')) {
            $query->whereDate('transaction_date', '<=', $request->string('end_date')->toString());
        }
    }
}
