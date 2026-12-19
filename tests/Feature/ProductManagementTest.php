<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_product_management_requires_an_admin(): void
    {
        $product = Product::factory()->create();
        $this->get(route('admin.products.edit', $product))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get(route('admin.products.edit', $product))->assertForbidden();
        $this->put(route('admin.products.update', $product), [])->assertForbidden();
        $this->delete(route('admin.products.destroy', $product))->assertForbidden();
        $this->assertModelExists($product);
    }

    public function test_admin_can_update_product_and_manage_media(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/main.jpg', 'main');
        Storage::disk('public')->put('products/extra.jpg', 'extra');
        Storage::disk('public')->put('products/old.mp4', 'video');
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::factory()->create(['name' => 'Ruby']);
        $product = Product::factory()->create(['images' => ['products/main.jpg', 'products/extra.jpg'], 'video_path' => 'products/old.mp4']);
        $data = ['name' => 'Ruby', 'category_id' => $category->id, 'description' => 'A red gem.', 'price' => 250, 'stock' => 2, 'selling_type' => 'offer', 'remove_images' => [1], 'additional_images' => [UploadedFile::fake()->image('new.jpg')], 'remove_video' => 1];

        $this->actingAs($admin)->get(route('admin.products.edit', $product))->assertOk();
        $this->put(route('admin.products.update', $product), $data)->assertRedirect(route('admin.products.index'))->assertSessionHasNoErrors();
        $product->refresh();
        $this->assertSame('Ruby', $product->gem_type);
        $this->assertSame('products/main.jpg', $product->images[0]);
        $this->assertCount(2, $product->images);
        Storage::disk('public')->assertExists($product->images[1]);
        Storage::disk('public')->assertMissing(['products/extra.jpg', 'products/old.mp4']);
        $this->assertNull($product->video_path);
        $this->get(route('products.show', $product))->assertOk()->assertSee('Ruby');
    }

    public function test_edit_preserves_bidding_deadline_and_enforces_image_limit(): void
    {
        Storage::fake('public');
        $this->travelTo(now()->startOfSecond());
        $category = Category::factory()->create();
        $product = Product::factory()->create(['selling_type' => 'bidding', 'bidding_ends_at' => now()->addDay(), 'images' => ['a.jpg', 'b.jpg', 'c.jpg', 'd.jpg', 'e.jpg']]);
        $data = ['name' => 'Gem', 'category_id' => $category->id, 'description' => 'Gem', 'price' => 100, 'stock' => 1, 'selling_type' => 'bidding'];
        $this->actingAs(User::factory()->create(['is_admin' => true]))->put(route('admin.products.update', $product), $data)->assertSessionHasNoErrors();
        $this->assertTrue($product->fresh()->bidding_ends_at->equalTo(now()->addDay()));
        $data['additional_images'] = [UploadedFile::fake()->image('sixth.jpg')];
        $this->put(route('admin.products.update', $product), $data)->assertSessionHasErrors('additional_images');
        $this->assertCount(5, $product->fresh()->images);
    }

    public function test_oversized_video_cannot_replace_existing_product_video(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/old.mp4', 'video');
        $category = Category::factory()->create();
        $product = Product::factory()->create(['video_path' => 'products/old.mp4']);
        $data = ['name' => 'Gem', 'category_id' => $category->id, 'description' => 'Gem', 'price' => 100, 'stock' => 1, 'selling_type' => 'fixed', 'video' => UploadedFile::fake()->create('large.mp4', 10241, 'video/mp4')];

        $this->actingAs(User::factory()->create(['is_admin' => true]))->put(route('admin.products.update', $product), $data)->assertSessionHasErrors('video');
        $this->assertSame('products/old.mp4', $product->fresh()->video_path);
        Storage::disk('public')->assertExists('products/old.mp4');
    }

    public function test_admin_can_delete_product_without_orders_and_its_media(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/main.jpg', 'main');
        Storage::disk('public')->put('products/extra.jpg', 'extra');
        Storage::disk('public')->put('products/video.mp4', 'video');
        $product = Product::factory()->create(['images' => ['products/main.jpg', 'products/extra.jpg'], 'video_path' => 'products/video.mp4']);
        $this->actingAs(User::factory()->create(['is_admin' => true]))->delete(route('admin.products.destroy', $product))->assertRedirect(route('admin.products.index'));
        $this->assertModelMissing($product);
        Storage::disk('public')->assertMissing(['products/main.jpg', 'products/extra.jpg', 'products/video.mp4']);
    }

    public function test_product_with_orders_cannot_be_deleted(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/main.jpg', 'main');
        Storage::disk('public')->put('products/video.mp4', 'video');
        $product = Product::factory()->create(['images' => ['products/main.jpg'], 'video_path' => 'products/video.mp4']);
        DB::table('orders')->insert(['product_id' => $product->id, 'customer_name' => 'Sam', 'email' => 'sam@example.com', 'phone' => '12345', 'address' => 'Colombo', 'quantity' => 1, 'unit_price' => 250, 'created_at' => now(), 'updated_at' => now()]);
        $this->actingAs(User::factory()->create(['is_admin' => true]))->delete(route('admin.products.destroy', $product))->assertSessionHasErrors('product');
        $this->assertModelExists($product);
        $this->assertDatabaseHas('orders', ['product_id' => $product->id]);
        Storage::disk('public')->assertExists(['products/main.jpg', 'products/video.mp4']);
    }
}
