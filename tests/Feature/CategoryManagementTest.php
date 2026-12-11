<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_and_update_category(): void
    {
        $user = User::factory()->create();

        $createResponse = $this->actingAs($user)->post(route('categories.store'), [
            'name' => 'Thú cưng',
            'type' => 'expense',
            'color' => '#ec4899',
            'icon' => '🐶',
            'description' => 'Chi phí thức ăn và thú y',
        ]);

        $createResponse->assertRedirect(route('categories.index'));
        $this->assertDatabaseHas('categories', [
            'user_id' => $user->id,
            'name' => 'Thú cưng',
            'type' => 'expense',
        ]);

        $category = Category::where('user_id', $user->id)->where('name', 'Thú cưng')->firstOrFail();

        $updateResponse = $this->actingAs($user)->put(route('categories.update', $category), [
            'name' => 'Chăm sóc thú cưng',
            'type' => 'expense',
            'color' => '#f43f5e',
            'icon' => '🐱',
            'description' => 'Cập nhật mô tả',
        ]);

        $updateResponse->assertRedirect(route('categories.index'));
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Chăm sóc thú cưng',
        ]);
    }

    public function test_cannot_delete_category_that_has_transactions(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->expense()->create(['user_id' => $user->id, 'name' => 'Ăn uống']);
        Transaction::factory()->expense()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
        ]);

        $response = $this->actingAs($user)->delete(route('categories.destroy', $category));

        $response->assertRedirect(route('categories.index'));
        $response->assertSessionHas('error');
        $this->assertModelExists($category);
    }

    public function test_can_delete_empty_category(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->expense()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->delete(route('categories.destroy', $category));

        $response->assertRedirect(route('categories.index'));
        $this->assertModelMissing($category);
    }

    public function test_user_cannot_modify_another_users_category(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $category = Category::factory()->expense()->create(['user_id' => $owner->id, 'name' => 'Gốc']);

        $response = $this->actingAs($intruder)->put(route('categories.update', $category), [
            'name' => 'Bị sửa',
            'type' => 'expense',
            'color' => '#000000',
            'icon' => '💳',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Gốc']);
    }
}
