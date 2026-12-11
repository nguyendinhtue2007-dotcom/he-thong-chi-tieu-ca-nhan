<?php

namespace Database\Seeders;

use App\Enums\PaymentMethod;
use App\Enums\TransactionType;
use App\Models\Budget;
use App\Models\Transaction;
use App\Models\User;
use App\Services\DefaultCategoryService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'demo@chitieu.vn'],
            [
                'name' => 'Nguyễn Văn Minh',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );

        $categories = app(DefaultCategoryService::class)->seedForUser($user)->keyBy('name');

        // Clear old demo transactions/budgets on re-seed to remain idempotent
        Transaction::whereBelongsTo($user)->delete();
        Budget::whereBelongsTo($user)->delete();

        $now = now();

        // Seed previous 5 months for rich 6-month trend chart
        for ($i = 5; $i >= 1; $i--) {
            $period = $now->copy()->subMonthsNoOverflow($i);

            Transaction::create([
                'user_id' => $user->id,
                'category_id' => $categories['Tiền lương']->id,
                'type' => TransactionType::Income,
                'amount' => 22000000,
                'transaction_date' => $period->copy()->startOfMonth()->addDays(4)->toDateString(),
                'title' => 'Lương tháng '.$period->format('m/Y'),
                'payment_method' => PaymentMethod::BankTransfer,
            ]);

            if ($i % 2 === 0) {
                Transaction::create([
                    'user_id' => $user->id,
                    'category_id' => $categories['Thu nhập khác']->id,
                    'type' => TransactionType::Income,
                    'amount' => 3500000,
                    'transaction_date' => $period->copy()->startOfMonth()->addDays(18)->toDateString(),
                    'title' => 'Dự án freelance thiết kế web',
                    'payment_method' => PaymentMethod::BankTransfer,
                ]);
            }

            $monthlyExpenses = [
                ['cat' => 'Nhà ở & Điện nước', 'amount' => 5500000, 'day' => 5, 'title' => 'Tiền thuê nhà & điện nước'],
                ['cat' => 'Ăn uống', 'amount' => 4200000 + ($i * 250000), 'day' => 10, 'title' => 'Chi phí ăn uống & siêu thị'],
                ['cat' => 'Di chuyển', 'amount' => 1100000, 'day' => 14, 'title' => 'Xăng xe & đi lại trong tháng'],
                ['cat' => 'Mua sắm', 'amount' => 1800000 + (($i % 3) * 600000), 'day' => 20, 'title' => 'Mua sắm đồ dùng cá nhân'],
                ['cat' => 'Giải trí & Du lịch', 'amount' => 1200000, 'day' => 24, 'title' => 'Xem phim & gặp gỡ bạn bè'],
            ];

            foreach ($monthlyExpenses as $expense) {
                Transaction::create([
                    'user_id' => $user->id,
                    'category_id' => $categories[$expense['cat']]->id,
                    'type' => TransactionType::Expense,
                    'amount' => $expense['amount'],
                    'transaction_date' => $period->copy()->startOfMonth()->addDays($expense['day'])->toDateString(),
                    'title' => $expense['title'],
                    'payment_method' => PaymentMethod::EWallet,
                ]);
            }
        }

        // Seed current month transactions
        $currentStart = $now->copy()->startOfMonth();
        $maxDay = max(1, min((int) $now->day, 25));

        $currentTransactions = [
            [
                'cat' => 'Tiền lương',
                'type' => TransactionType::Income,
                'amount' => 24000000,
                'day' => 1,
                'title' => 'Lương chính tháng '.$now->format('m/Y'),
                'method' => PaymentMethod::BankTransfer,
                'note' => 'Chuyển khoản qua Vietcombank',
            ],
            [
                'cat' => 'Thưởng & Phụ cấp',
                'type' => TransactionType::Income,
                'amount' => 4000000,
                'day' => min(3, $maxDay),
                'title' => 'Thưởng hoàn thành KPI quý',
                'method' => PaymentMethod::BankTransfer,
                'note' => 'Thưởng hiệu suất công việc',
            ],
            [
                'cat' => 'Nhà ở & Điện nước',
                'type' => TransactionType::Expense,
                'amount' => 5800000,
                'day' => min(2, $maxDay),
                'title' => 'Tiền thuê căn hộ & phí quản lý',
                'method' => PaymentMethod::BankTransfer,
                'note' => 'Thanh toán định kỳ đầu tháng',
            ],
            [
                'cat' => 'Nhà ở & Điện nước',
                'type' => TransactionType::Expense,
                'amount' => 950000,
                'day' => min(4, $maxDay),
                'title' => 'Hóa đơn điện, nước & Internet FPT',
                'method' => PaymentMethod::EWallet,
                'note' => 'Thanh toán qua ví MoMo',
            ],
            [
                'cat' => 'Ăn uống',
                'type' => TransactionType::Expense,
                'amount' => 2450000,
                'day' => min(5, $maxDay),
                'title' => 'Đi siêu thị Co.opmart mua thực phẩm tuần',
                'method' => PaymentMethod::CreditCard,
                'note' => 'Thực phẩm tươi sống & nhu yếu phẩm',
            ],
            [
                'cat' => 'Ăn uống',
                'type' => TransactionType::Expense,
                'amount' => 1950000,
                'day' => min(7, $maxDay),
                'title' => 'Ăn trưa văn phòng & cà phê',
                'method' => PaymentMethod::Cash,
                'note' => 'Chi tiêu ăn uống hằng ngày',
            ],
            [
                'cat' => 'Mua sắm',
                'type' => TransactionType::Expense,
                'amount' => 3600000,
                'day' => min(8, $maxDay),
                'title' => 'Mua tai nghe chống ồn & phụ kiện làm việc',
                'method' => PaymentMethod::CreditCard,
                'note' => 'Đặt hàng chính hãng',
            ],
            [
                'cat' => 'Di chuyển',
                'type' => TransactionType::Expense,
                'amount' => 850000,
                'day' => min(9, $maxDay),
                'title' => 'Đổ xăng & thay nhớt định kỳ',
                'method' => PaymentMethod::Cash,
                'note' => 'Bảo dưỡng xe máy',
            ],
            [
                'cat' => 'Giải trí & Du lịch',
                'type' => TransactionType::Expense,
                'amount' => 1650000,
                'day' => min(10, $maxDay),
                'title' => 'Tiệc cuối tuần cùng gia đình',
                'method' => PaymentMethod::EWallet,
                'note' => 'Nhà hàng lẩu nướng',
            ],
            [
                'cat' => 'Giáo dục & Phát triển',
                'type' => TransactionType::Expense,
                'amount' => 1200000,
                'day' => min(10, $maxDay),
                'title' => 'Khóa học nâng cao kỹ năng phần mềm',
                'method' => PaymentMethod::BankTransfer,
                'note' => 'Đầu tư học tập',
            ],
        ];

        foreach ($currentTransactions as $item) {
            Transaction::create([
                'user_id' => $user->id,
                'category_id' => $categories[$item['cat']]->id,
                'type' => $item['type'],
                'amount' => $item['amount'],
                'transaction_date' => $currentStart->copy()->addDays($item['day'] - 1)->toDateString(),
                'title' => $item['title'],
                'note' => $item['note'],
                'payment_method' => $item['method'],
            ]);
        }

        // Seed budgets for current month:
        // Overall budget: 20,000,000 (spent 18,450,000 => 92.3% => WARNING!)
        // Mua sắm: 3,000,000 (spent 3,600,000 => 120% => EXCEEDED!)
        // Ăn uống: 5,000,000 (spent 4,400,000 => 88% => WARNING!)
        // Nhà ở & Điện nước: 7,500,000 (spent 6,750,000 => 90% => WARNING or threshold 95 => SAFE!)
        // Di chuyển: 1,500,000 (spent 850,000 => 56.7% => SAFE!)
        // Giải trí & Du lịch: 2,000,000 (spent 1,650,000 => 82.5% => WARNING!)
        $month = (int) $now->month;
        $year = (int) $now->year;

        Budget::create([
            'user_id' => $user->id,
            'category_id' => null,
            'month' => $month,
            'year' => $year,
            'amount_limit' => 20000000,
            'alert_threshold' => 80,
            'note' => 'Hạn mức tổng chi tiêu tối đa trong tháng',
        ]);

        $categoryBudgets = [
            ['cat' => 'Mua sắm', 'limit' => 3000000, 'threshold' => 80, 'note' => 'Giới hạn mua sắm không thiết yếu'],
            ['cat' => 'Ăn uống', 'limit' => 5000000, 'threshold' => 80, 'note' => 'Ưu tiên nấu ăn tại nhà'],
            ['cat' => 'Nhà ở & Điện nước', 'limit' => 7500000, 'threshold' => 95, 'note' => 'Chi phí cố định hằng tháng'],
            ['cat' => 'Di chuyển', 'limit' => 1500000, 'threshold' => 80, 'note' => 'Xăng xe và đi lại'],
            ['cat' => 'Giải trí & Du lịch', 'limit' => 2500000, 'threshold' => 80, 'note' => 'Giải trí cuối tuần'],
        ];

        foreach ($categoryBudgets as $cb) {
            Budget::create([
                'user_id' => $user->id,
                'category_id' => $categories[$cb['cat']]->id,
                'month' => $month,
                'year' => $year,
                'amount_limit' => $cb['limit'],
                'alert_threshold' => $cb['threshold'],
                'note' => $cb['note'],
            ]);
        }
    }
}
