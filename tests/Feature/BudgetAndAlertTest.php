<?php

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BudgetAndAlertTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_overall_and_category_budgets_and_prevent_duplicates(): void
    {
        $user = User::factory()->create();
        $expenseCategory = Category::factory()->expense()->create(['user_id' => $user->id]);

        $overallResponse = $this->actingAs($user)->post(route('budgets.store'), [
            'category_id' => 'overall',
            'month' => 12,
            'year' => 2026,
            'amount_limit' => 15000000,
            'alert_threshold' => 80,
            'note' => 'Ngân sách tổng tháng 12',
        ]);

        $overallResponse->assertRedirect(route('budgets.index', ['month' => 12, 'year' => 2026]));
        $this->assertDatabaseHas('budgets', [
            'user_id' => $user->id,
            'category_id' => null,
            'month' => 12,
            'year' => 2026,
        ]);

        $duplicateOverall = $this->actingAs($user)->post(route('budgets.store'), [
            'category_id' => 'overall',
            'month' => 12,
            'year' => 2026,
            'amount_limit' => 18000000,
            'alert_threshold' => 85,
        ]);

        $duplicateOverall->assertSessionHasErrors(['category_id']);

        $catResponse = $this->actingAs($user)->post(route('budgets.store'), [
            'category_id' => $expenseCategory->id,
            'month' => 12,
            'year' => 2026,
            'amount_limit' => 4000000,
            'alert_threshold' => 75,
        ]);

        $catResponse->assertRedirect(route('budgets.index', ['month' => 12, 'year' => 2026]));
        $this->assertDatabaseCount('budgets', 2);
    }

    public function test_dashboard_displays_exceeded_and_warning_budget_alerts_and_charts(): void
    {
        $user = User::factory()->create();
        $exceededCat = Category::factory()->expense()->create(['user_id' => $user->id, 'name' => 'Giải trí']);
        $warningCat = Category::factory()->expense()->create(['user_id' => $user->id, 'name' => 'Ăn uống']);

        Budget::factory()->create([
            'user_id' => $user->id,
            'category_id' => $exceededCat->id,
            'month' => 12,
            'year' => 2026,
            'amount_limit' => 1000000,
            'alert_threshold' => 80,
        ]);

        Budget::factory()->create([
            'user_id' => $user->id,
            'category_id' => $warningCat->id,
            'month' => 12,
            'year' => 2026,
            'amount_limit' => 5000000,
            'alert_threshold' => 80,
        ]);

        Transaction::factory()->expense()->create([
            'user_id' => $user->id,
            'category_id' => $exceededCat->id,
            'amount' => 1350000,
            'transaction_date' => '2026-12-08',
        ]);

        Transaction::factory()->expense()->create([
            'user_id' => $user->id,
            'category_id' => $warningCat->id,
            'amount' => 4200000,
            'transaction_date' => '2026-12-09',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard', ['month' => 12, 'year' => 2026]));

        $response->assertOk();
        $response->assertSee('Cảnh báo ngân sách tháng 12/2026');
        $response->assertSee('Vượt +350.000 ₫');
        $response->assertSee('Đạt 84%');
        $response->assertSee('Biểu đồ Thu - Chi 6 tháng gần nhất');
    }

    public function test_can_copy_budgets_from_previous_month(): void
    {
        $user = User::factory()->create();
        $cat = Category::factory()->expense()->create(['user_id' => $user->id]);

        Budget::factory()->create([
            'user_id' => $user->id,
            'category_id' => $cat->id,
            'month' => 11,
            'year' => 2026,
            'amount_limit' => 3000000,
            'alert_threshold' => 80,
        ]);

        $response = $this->actingAs($user)->post(route('budgets.copy_previous'), [
            'month' => 12,
            'year' => 2026,
        ]);

        $response->assertRedirect(route('budgets.index', ['month' => 12, 'year' => 2026]));
        $this->assertDatabaseHas('budgets', [
            'user_id' => $user->id,
            'category_id' => $cat->id,
            'month' => 12,
            'year' => 2026,
            'amount_limit' => 3000000,
        ]);
    }
}
