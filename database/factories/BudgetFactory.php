<?php

namespace Database\Factories;

use App\Models\Budget;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Budget>
 */
class BudgetFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory()->expense(),
            'month' => (int) now()->month,
            'year' => (int) now()->year,
            'amount_limit' => fake()->numberBetween(20, 150) * 100000,
            'alert_threshold' => 80,
            'note' => fake()->optional()->sentence(),
        ];
    }

    public function overall(): static
    {
        return $this->state(fn (array $attributes): array => [
            'category_id' => null,
        ]);
    }
}
