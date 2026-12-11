<?php

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_record_income_and_expense_transactions(): void
    {
        $user = User::factory()->create();
        $incomeCat = Category::factory()->income()->create(['user_id' => $user->id]);
        $expenseCat = Category::factory()->expense()->create(['user_id' => $user->id]);

        $incResponse = $this->actingAs($user)->post(route('transactions.store'), [
            'type' => 'income',
            'category_id' => $incomeCat->id,
            'amount' => 15000000,
            'transaction_date' => '2026-12-05',
            'title' => 'Lương tháng 12',
            'payment_method' => 'bank_transfer',
        ]);

        $incResponse->assertRedirect(route('transactions.index'));
        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'title' => 'Lương tháng 12',
            'type' => 'income',
        ]);

        $expResponse = $this->actingAs($user)->post(route('transactions.store'), [
            'type' => 'expense',
            'category_id' => $expenseCat->id,
            'amount' => 250000,
            'transaction_date' => '2026-12-06',
            'title' => 'Ăn trưa cùng đồng nghiệp',
            'payment_method' => 'e_wallet',
        ]);

        $expResponse->assertRedirect(route('transactions.index'));
        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'title' => 'Ăn trưa cùng đồng nghiệp',
            'type' => 'expense',
        ]);
    }

    public function test_recording_expense_that_exceeds_budget_flashes_immediate_alert(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->expense()->create([
            'user_id' => $user->id,
            'name' => 'Mua sắm',
        ]);

        Budget::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'month' => 12,
            'year' => 2026,
            'amount_limit' => 2000000,
            'alert_threshold' => 80,
        ]);

        $response = $this->actingAs($user)->post(route('transactions.store'), [
            'type' => 'expense',
            'category_id' => $category->id,
            'amount' => 2500000,
            'transaction_date' => '2026-12-10',
            'title' => 'Mua giày chạy bộ',
            'payment_method' => 'credit_card',
        ]);

        $response->assertRedirect(route('transactions.index'));
        $response->assertSessionHas('budget_alerts');

        /** @var list<string> $alerts */
        $alerts = session('budget_alerts');
        $this->assertStringContainsString('Cảnh báo vượt ngân sách: Mua sắm', $alerts[0]);
    }

    public function test_cannot_record_expense_using_income_category_or_foreign_category(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $incomeCategory = Category::factory()->income()->create(['user_id' => $user->id]);
        $foreignCategory = Category::factory()->expense()->create(['user_id' => $otherUser->id]);

        $mismatchResponse = $this->actingAs($user)->post(route('transactions.store'), [
            'type' => 'expense',
            'category_id' => $incomeCategory->id,
            'amount' => 100000,
            'transaction_date' => '2026-12-10',
            'title' => 'Sai loại danh mục',
            'payment_method' => 'cash',
        ]);

        $mismatchResponse->assertSessionHasErrors(['category_id']);

        $foreignResponse = $this->actingAs($user)->post(route('transactions.store'), [
            'type' => 'expense',
            'category_id' => $foreignCategory->id,
            'amount' => 100000,
            'transaction_date' => '2026-12-10',
            'title' => 'Danh mục người khác',
            'payment_method' => 'cash',
        ]);

        $foreignResponse->assertSessionHasErrors(['category_id']);
        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_user_cannot_delete_another_users_transaction(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $category = Category::factory()->expense()->create(['user_id' => $owner->id]);
        $transaction = Transaction::factory()->expense()->create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
        ]);

        $response = $this->actingAs($intruder)->delete(route('transactions.destroy', $transaction));

        $response->assertForbidden();
        $this->assertModelExists($transaction);
    }
}
