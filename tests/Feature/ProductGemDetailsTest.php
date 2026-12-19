<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductGemDetailsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_add_and_update_gem_details_and_certificate(): void
    {
        Storage::fake('public');
        $category = Category::factory()->create();
        $admin = User::factory()->create(['is_admin' => true]);
        $data = ['product_code' => 'AG-100', 'name' => 'Blue gem', 'category_id' => $category->id, 'subcategory' => 'Blue sapphire', 'weight_carats' => '2.345', 'description' => 'A gemstone', 'price' => 100, 'stock' => 1, 'selling_type' => 'fixed', 'main_image' => UploadedFile::fake()->image('gem.jpg'), 'certificate' => UploadedFile::fake()->create('certificate.pdf', 20, 'application/pdf'), 'video_url' => 'https://drive.google.com/file/d/example/view'];

        $this->actingAs($admin)->post(route('admin.products.store'), $data)->assertSessionHasNoErrors();
        $product = Product::where('product_code', 'AG-100')->firstOrFail();
        Storage::disk('public')->assertExists($product->certificate_path);
        $this->assertCount(1, $product->images);
        $this->assertStringStartsWith('products/', $product->images[0]);
        $this->assertNotContains($product->certificate_path, $product->images);
        $this->get(route('products.show', $product))->assertOk()->assertSee('AG-100')->assertSee('Blue sapphire')->assertSee('2.345')->assertSee('Play video')->assertSee('https://drive.google.com/file/d/example/view')->assertSee('View certificate');

        $oldCertificate = $product->certificate_path;
        unset($data['main_image']);
        $data['certificate'] = UploadedFile::fake()->create('replacement.pdf', 20, 'application/pdf');
        $data['weight_carats'] = '3.2';
        $this->put(route('admin.products.update', $product), $data)->assertSessionHasNoErrors();
        $product->refresh();
        $this->assertEquals(3.2, $product->weight_carats);
        Storage::disk('public')->assertMissing($oldCertificate);
        Storage::disk('public')->assertExists($product->certificate_path);
    }

    public function test_invalid_video_link_weight_and_certificate_are_rejected(): void
    {
        Storage::fake('public');
        $category = Category::factory()->create();
        $data = ['name' => 'Gem', 'category_id' => $category->id, 'description' => 'Gem', 'price' => 100, 'stock' => 1, 'selling_type' => 'fixed', 'main_image' => UploadedFile::fake()->image('gem.jpg'), 'video_url' => 'https://drive.google.com.evil.example/file', 'weight_carats' => 0, 'certificate' => UploadedFile::fake()->create('file.txt', 1, 'text/plain')];

        $this->actingAs(User::factory()->create(['is_admin' => true]))->post(route('admin.products.store'), $data)->assertSessionHasErrors(['video_url', 'weight_carats', 'certificate']);
        $this->assertDatabaseMissing('products', ['name' => 'Gem']);
    }
}
