<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_are_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
        $this->post('/admin/products', [])->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_access_admin_or_create_products(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($user)->post('/admin/products', [])->assertForbidden();
    }

    public function test_seeded_admin_can_sign_in_and_invalid_credentials_are_rejected(): void
    {
        $this->seed();
        $this->post('/slogin', ['email' => 'admin@agranigems.com', 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/slogin', ['email' => 'admin@agranigems.com', 'password' => 'Admin@12345'])->assertRedirect(route('admin.index'));
        $this->assertAuthenticated();
        $this->get('/admin')->assertOk();
    }

    public function test_admin_can_add_a_product_and_it_appears_in_the_storefront(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@agranigems.com')->firstOrFail();
        Storage::fake('public');
        $category = Category::factory()->create(['name' => 'Sapphire']);
        $this->actingAs($admin)->post('/admin/products', ['name' => 'Blue Sapphire', 'category_id' => $category->id, 'description' => 'A vivid blue gem.', 'price' => '1200.50', 'stock' => 2, 'selling_type' => 'fixed', 'main_image' => UploadedFile::fake()->image('gem.jpg')])->assertRedirect(route('admin.products.create'))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('products', ['name' => 'Blue Sapphire', 'stock' => 2]);
        $this->get('/')->assertOk()->assertSee('Blue Sapphire')->assertSee('1,200.50');
    }

    public function test_invalid_products_are_not_saved(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@agranigems.com')->firstOrFail();
        $this->actingAs($admin)->post('/admin/products', ['price' => -1, 'stock' => -1])->assertSessionHasErrors(['name', 'category_id', 'description', 'price', 'stock', 'selling_type', 'main_image']);
        $this->assertDatabaseCount('products', 0);
    }

    public function test_storefront_escapes_product_content(): void
    {
        Product::factory()->create(['name' => '<script>alert(1)</script>']);
        $this->get('/')->assertOk()->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_public_pages_are_available_and_do_not_link_to_admin_login(): void
    {
        foreach (['/', '/products', '/about', '/contact', '/heritage'] as $path) {
            $this->get($path)->assertOk()->assertDontSee('href="'.route('login').'"', false);
        }

        $this->get('/slogin')->assertOk();
    }

    public function test_product_links_lead_to_a_detail_page(): void
    {
        $product = Product::factory()->create(['name' => 'Ceylon Sapphire', 'description' => 'A deep blue stone.', 'price' => '3200.00']);

        $this->get('/products')->assertOk()->assertSee(route('products.show', $product), false);
        $this->get(route('products.show', $product))->assertOk()->assertSee('Ceylon Sapphire')->assertSee('A deep blue stone.')->assertSee('3,200.00');
        $this->get('/products/999999')->assertNotFound();
    }
}
