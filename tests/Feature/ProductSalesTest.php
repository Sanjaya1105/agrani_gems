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

class ProductSalesTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_upload_media_and_set_a_bidding_deadline(): void
    {
        Storage::fake('public');
        $this->travelTo(now()->startOfSecond());
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::factory()->create(['name' => 'Ruby']);
        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Red Ruby', 'category_id' => $category->id, 'description' => 'Red gem', 'price' => 500, 'stock' => 1,
            'selling_type' => 'bidding', 'bidding_hours' => 24, 'main_image' => UploadedFile::fake()->image('one.jpg'), 'additional_images' => [UploadedFile::fake()->image('two.jpg')],
            'video' => UploadedFile::fake()->create('gem.mp4', 10, 'video/mp4'),
        ])->assertSessionHasNoErrors();
        $product = Product::where('name', 'Red Ruby')->firstOrFail();
        $this->assertSame('Ruby', $product->gem_type);
        $this->assertTrue($product->bidding_ends_at->equalTo(now()->addDay()));
        $this->assertCount(2, $product->images);
        Storage::disk('public')->assertExists([...$product->images, $product->video_path]);
        $this->assertStringContainsString('red-ruby-', $product->images[0]);
        $this->get(route('products.show', $product))->assertOk()->assertSeeInOrder([$product->images[0], $product->images[1]]);
    }

    public function test_product_requires_a_main_image_and_limits_additional_images(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::factory()->create();
        $data = ['name' => 'Ruby', 'category_id' => $category->id, 'description' => 'Red gem', 'price' => 500, 'stock' => 1, 'selling_type' => 'fixed'];

        $this->actingAs($admin)->post(route('admin.products.store'), $data)->assertSessionHasErrors('main_image');
        $data['main_image'] = UploadedFile::fake()->image('main.jpg');
        $data['additional_images'] = array_map(fn (int $index) => UploadedFile::fake()->image("extra{$index}.jpg"), range(1, 5));
        $this->actingAs($admin)->post(route('admin.products.store'), $data)->assertSessionHasErrors('additional_images');
        $this->assertDatabaseMissing('products', ['name' => 'Ruby']);
    }

    public function test_product_video_must_not_exceed_ten_megabytes(): void
    {
        Storage::fake('public');
        $category = Category::factory()->create();
        $data = ['name' => 'Ruby', 'category_id' => $category->id, 'description' => 'Red gem', 'price' => 500, 'stock' => 1, 'selling_type' => 'fixed', 'main_image' => UploadedFile::fake()->image('gem.jpg'), 'video' => UploadedFile::fake()->create('large.mp4', 10241, 'video/mp4')];

        $this->actingAs(User::factory()->create(['is_admin' => true]))->post(route('admin.products.store'), $data)->assertSessionHasErrors('video');
        $this->assertDatabaseMissing('products', ['name' => 'Ruby']);
    }

    public function test_product_video_can_be_ten_megabytes(): void
    {
        Storage::fake('public');
        $category = Category::factory()->create();
        $data = ['name' => 'Ruby', 'category_id' => $category->id, 'description' => 'Red gem', 'price' => 500, 'stock' => 1, 'selling_type' => 'fixed', 'main_image' => UploadedFile::fake()->image('gem.jpg'), 'video' => UploadedFile::fake()->create('gem.mp4', 10240, 'video/mp4')];

        $this->actingAs(User::factory()->create(['is_admin' => true]))->post(route('admin.products.store'), $data)->assertSessionHasNoErrors();
        $product = Product::where('name', 'Ruby')->firstOrFail();
        Storage::disk('public')->assertExists($product->video_path);
    }

    public function test_order_saves_customer_details_and_reduces_stock(): void
    {
        $product = Product::factory()->create(['stock' => 2, 'selling_type' => 'fixed']);
        $payload = ['customer_name' => 'Sam', 'email' => 'sam@example.com', 'phone' => '12345', 'address' => 'Colombo', 'quantity' => 2];
        $this->post(route('orders.store', $product), $payload)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('orders', ['product_id' => $product->id, 'customer_name' => 'Sam', 'quantity' => 2]);
        $this->assertSame(0, $product->fresh()->stock);
        $this->post(route('orders.store', $product), $payload)->assertSessionHasErrors('quantity');
        $this->assertDatabaseCount('orders', 1);
    }

    public function test_whatsapp_inquiry_includes_product_and_rejects_expired_bids(): void
    {
        $product = Product::factory()->create(['selling_type' => 'bidding', 'bidding_ends_at' => now()->addHour()]);
        $response = $this->post(route('products.inquiry', $product), ['amount' => '1000', 'currency' => 'LKR']);
        $response->assertRedirect();
        $this->assertStringContainsString('94769992646', $response->headers->get('Location'));
        $this->assertStringContainsString(rawurlencode(route('products.show', $product)), $response->headers->get('Location'));
        $product->update(['bidding_ends_at' => now()->subMinute()]);
        $this->post(route('products.inquiry', $product), ['amount' => '1000', 'currency' => 'LKR'])->assertStatus(410);
    }

    public function test_bid_inquiry_uses_selected_currency_and_rejects_invalid_currencies(): void
    {
        $product = Product::factory()->create(['selling_type' => 'bidding', 'bidding_ends_at' => now()->addHour()]);

        $this->get(route('products.show', $product))->assertOk()->assertSee('Bid currency')->assertSee('USD')->assertSee('LKR');
        $response = $this->post(route('products.inquiry', $product), ['amount' => '1000.50', 'currency' => 'USD']);
        $response->assertRedirect();
        $this->assertStringContainsString(rawurlencode('bid of USD 1000.50'), $response->headers->get('Location'));
        $response = $this->post(route('products.inquiry', $product), ['amount' => '1000', 'currency' => 'LKR']);
        $this->assertStringContainsString(rawurlencode('bid of LKR 1000'), $response->headers->get('Location'));
        $this->post(route('products.inquiry', $product), ['amount' => '1000'])->assertSessionHasErrors('currency');
        $this->post(route('products.inquiry', $product), ['amount' => '1000', 'currency' => 'EUR'])->assertSessionHasErrors('currency');
    }

    public function test_offer_inquiry_remains_in_lkr(): void
    {
        $product = Product::factory()->create(['selling_type' => 'offer']);
        $response = $this->post(route('products.inquiry', $product), ['amount' => '500', 'currency' => 'USD']);

        $response->assertRedirect();
        $this->assertStringContainsString(rawurlencode('offer of LKR 500'), $response->headers->get('Location'));
    }

    public function test_existing_bidding_deadline_is_converted_to_sri_lanka_time(): void
    {
        $product = Product::factory()->create(['selling_type' => 'bidding']);
        DB::table('products')->where('id', $product->id)->update(['bidding_ends_at' => '2026-12-15 12:00:00']);
        $migration = require database_path('migrations/2026_12_14_154417_convert_existing_bidding_deadlines_to_sri_lanka_time.php');

        $migration->up();

        $this->assertDatabaseHas('products', ['id' => $product->id, 'bidding_ends_at' => '2026-12-15 17:30:00']);
        $this->get(route('products.show', $product))->assertOk()->assertSee('15 Dec 2026, 17:30 Sri Lanka time')->assertSee('2026-12-15T17:30:00+05:30');
    }
}
