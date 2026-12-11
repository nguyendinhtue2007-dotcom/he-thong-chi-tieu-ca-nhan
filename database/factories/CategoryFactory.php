<?php

namespace Database\Factories;

use App\Enums\TransactionType;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => ucfirst(fake()->unique()->words(2, true)),
            'type' => fake()->randomElement(TransactionType::cases()),
            'color' => fake()->hexColor(),
            'icon' => fake()->randomElement(['🍜', '🛵', '🏠', '🛍️', '🎬', '💼', '📈']),
            'description' => fake()->sentence(),
        ];
    }

    public function income(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => TransactionType::Income,
            'icon' => '💼',
            'color' => '#10b981',
        ]);
    }

    public function expense(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => TransactionType::Expense,
            'icon' => '🍜',
            'color' => '#f97316',
        ]);
    }
}
