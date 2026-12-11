<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportAndExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_filter_reports_and_view_printable_report(): void
    {
        $user = User::factory()->create();
        $cat = Category::factory()->expense()->create(['user_id' => $user->id, 'name' => 'Đi lại']);

        Transaction::factory()->expense()->create([
            'user_id' => $user->id,
            'category_id' => $cat->id,
            'amount' => 450000,
            'transaction_date' => '2026-12-05',
            'title' => 'Đổ xăng tuần 1',
        ]);

        Transaction::factory()->expense()->create([
            'user_id' => $user->id,
            'category_id' => $cat->id,
            'amount' => 900000,
            'transaction_date' => '2026-10-15',
            'title' => 'Giao dịch ngoài kỳ',
        ]);

        $reportResponse = $this->actingAs($user)->get(route('reports.index', [
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-31',
        ]));

        $reportResponse->assertOk();
        $reportResponse->assertSee('Đổ xăng tuần 1');
        $reportResponse->assertDontSee('Giao dịch ngoài kỳ');

        $printResponse = $this->actingAs($user)->get(route('reports.print', [
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-31',
        ]));

        $printResponse->assertOk();
        $printResponse->assertSee('Báo Cáo Thu Chi Cá Nhân');
        $printResponse->assertSee('Đổ xăng tuần 1');
    }

    public function test_user_can_export_csv_report_with_utf8_bom_and_formula_sanitization(): void
    {
        $user = User::factory()->create();
        $cat = Category::factory()->expense()->create(['user_id' => $user->id, 'name' => 'Ăn uống']);

        Transaction::factory()->expense()->create([
            'user_id' => $user->id,
            'category_id' => $cat->id,
            'amount' => 320000,
            'transaction_date' => '2026-12-10',
            'title' => '=SUM(1+1) Bữa tối',
        ]);

        $response = $this->actingAs($user)->get(route('reports.export_csv', [
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-31',
        ]));

        $response->assertOk();
        $response->assertHeader('content-disposition', 'attachment; filename=bao-cao-chi-tieu-2026-12-01-den-2026-12-31.csv');

        $csvContent = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csvContent);
        $this->assertStringContainsString('BÁO CÁO THU CHI CÁ NHÂN', $csvContent);
        $this->assertStringContainsString('Ăn uống', $csvContent);
        $this->assertStringContainsString("'=SUM(1+1) Bữa tối", $csvContent);
    }
}
