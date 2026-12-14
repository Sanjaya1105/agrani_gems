<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_categories_are_displayed_five_per_page(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        foreach (['Amber', 'Beryl', 'Diamond', 'Emerald', 'Garnet', 'Ruby'] as $name) {
            Category::factory()->create(['name' => $name]);
        }

        $this->actingAs($admin)->get(route('admin.categories.index'))
            ->assertOk()->assertSee('Amber')->assertSee('Garnet')->assertDontSee('Ruby')
            ->assertSee(route('admin.categories.index').'?page=2', false);
        $this->get(route('admin.categories.index', ['page' => 2]))
            ->assertOk()->assertSee('Ruby')->assertDontSee('Amber');
    }

    public function test_admin_can_create_view_update_and_delete_categories(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->get(route('admin.index'))->assertSee(route('admin.categories.index'));
        $this->post(route('admin.categories.store'), ['name' => 'Sapphires'])->assertRedirect(route('admin.categories.index'));
        $category = Category::where('name', 'Sapphires')->firstOrFail();
        $this->get(route('admin.categories.index'))->assertOk()->assertSee('Sapphires');
        $this->put(route('admin.categories.update', $category), ['name' => 'Blue sapphires'])->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Blue sapphires']);
        $this->delete(route('admin.categories.destroy', $category))->assertRedirect(route('admin.categories.index'));
        $this->assertModelMissing($category);
    }

    public function test_categories_require_an_admin(): void
    {
        $category = Category::factory()->create();
        $user = User::factory()->create();

        $this->get(route('admin.categories.index'))->assertRedirect(route('login'));
        $this->post(route('admin.categories.store'), ['name' => 'Test'])->assertRedirect(route('login'));
        $this->put(route('admin.categories.update', $category), ['name' => 'Test'])->assertRedirect(route('login'));
        $this->delete(route('admin.categories.destroy', $category))->assertRedirect(route('login'));
        $this->actingAs($user)->get(route('admin.categories.index'))->assertForbidden();
        $this->post(route('admin.categories.store'), ['name' => 'Test'])->assertForbidden();
        $this->put(route('admin.categories.update', $category), ['name' => 'Test'])->assertForbidden();
        $this->delete(route('admin.categories.destroy', $category))->assertForbidden();
        $this->assertDatabaseCount('categories', 1);
        $this->assertModelExists($category);
    }

    public function test_category_names_are_required_and_unique(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::factory()->create(['name' => 'Ruby']);
        $other = Category::factory()->create(['name' => 'Emerald']);

        $this->actingAs($admin)->post(route('admin.categories.store'), [])->assertSessionHasErrors('name');
        $this->post(route('admin.categories.store'), ['name' => 'Ruby'])->assertSessionHasErrors('name');
        $this->put(route('admin.categories.update', $other), ['name' => 'Ruby'])->assertSessionHasErrorsIn('category'.$other->id, 'name');
        $this->put(route('admin.categories.update', $category), ['name' => 'Ruby'])->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseCount('categories', 2);
    }
}
