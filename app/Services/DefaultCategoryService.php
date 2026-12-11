<?php

namespace App\Services;

use App\Enums\TransactionType;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Collection;

class DefaultCategoryService
{
    /**
     * @return list<array{name: string, type: TransactionType, color: string, icon: string, description: string}>
     */
    public function definitions(): array
    {
        return [
            [
                'name' => 'Tiền lương',
                'type' => TransactionType::Income,
                'color' => '#10b981',
                'icon' => '💼',
                'description' => 'Thu nhập từ lương hằng tháng',
            ],
            [
                'name' => 'Thưởng & Phụ cấp',
                'type' => TransactionType::Income,
                'color' => '#14b8a6',
                'icon' => '🎁',
                'description' => 'Tiền thưởng dự án, lễ tết, phụ cấp',
            ],
            [
                'name' => 'Đầu tư & Lãi tiết kiệm',
                'type' => TransactionType::Income,
                'color' => '#0ea5e9',
                'icon' => '📈',
                'description' => 'Cổ tức, lãi ngân hàng, lợi nhuận đầu tư',
            ],
            [
                'name' => 'Thu nhập khác',
                'type' => TransactionType::Income,
                'color' => '#8b5cf6',
                'icon' => '✨',
                'description' => 'Freelance, bán đồ cũ, khoản thu phát sinh',
            ],
            [
                'name' => 'Ăn uống',
                'type' => TransactionType::Expense,
                'color' => '#f97316',
                'icon' => '🍜',
                'description' => 'Đi chợ, siêu thị, ăn ngoài, cà phê',
            ],
            [
                'name' => 'Di chuyển',
                'type' => TransactionType::Expense,
                'color' => '#eab308',
                'icon' => '🛵',
                'description' => 'Xăng xe, gửi xe, taxi, bảo dưỡng xe',
            ],
            [
                'name' => 'Nhà ở & Điện nước',
                'type' => TransactionType::Expense,
                'color' => '#3b82f6',
                'icon' => '🏠',
                'description' => 'Tiền thuê nhà, điện, nước, internet',
            ],
            [
                'name' => 'Mua sắm',
                'type' => TransactionType::Expense,
                'color' => '#ec4899',
                'icon' => '🛍️',
                'description' => 'Quần áo, đồ gia dụng, thiết bị cá nhân',
            ],
            [
                'name' => 'Giải trí & Du lịch',
                'type' => TransactionType::Expense,
                'color' => '#a855f7',
                'icon' => '🎬',
                'description' => 'Xem phim, thể thao, du lịch, hội họp',
            ],
            [
                'name' => 'Y tế & Sức khỏe',
                'type' => TransactionType::Expense,
                'color' => '#ef4444',
                'icon' => '💊',
                'description' => 'Khám bệnh, thuốc men, bảo hiểm sức khỏe',
            ],
            [
                'name' => 'Giáo dục & Phát triển',
                'type' => TransactionType::Expense,
                'color' => '#6366f1',
                'icon' => '📚',
                'description' => 'Sách vở, khóa học, chứng chỉ chuyên môn',
            ],
        ];
    }

    /**
     * @return Collection<int, Category>
     */
    public function seedForUser(User $user): Collection
    {
        $created = collect();

        foreach ($this->definitions() as $definition) {
            $category = Category::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'type' => $definition['type'],
                    'name' => $definition['name'],
                ],
                [
                    'color' => $definition['color'],
                    'icon' => $definition['icon'],
                    'description' => $definition['description'],
                ],
            );

            $created->push($category);
        }

        return $created;
    }
}
