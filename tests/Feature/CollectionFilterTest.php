<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CollectionFilterTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_category_name_and_price_filters_can_be_combined(): void
    {
        $sapphire = Category::factory()->create(['name' => 'Sapphire']);
        $ruby = Category::factory()->create(['name' => 'Ruby']);
        Product::factory()->create(['name' => 'Blue Star', 'category_id' => $sapphire->id, 'price' => 75000]);
        Product::factory()->create(['name' => 'Blue Moon', 'category_id' => $sapphire->id, 'price' => 120000]);
        Product::factory()->create(['name' => 'Red Star', 'category_id' => $ruby->id, 'price' => 75000]);
        Product::factory()->create(['name' => 'Yellow Sun', 'category_id' => $sapphire->id, 'price' => 75000]);

        $this->get(route('products.index', ['category' => $sapphire->id, 'name' => 'Blue', 'price' => '50000-100000']))
            ->assertOk()->assertSee('Blue Star')->assertDontSee('Blue Moon')->assertDontSee('Red Star')->assertDontSee('Yellow Sun');
    }

    public function test_price_ranges_include_their_boundary_without_overlap(): void
    {
        Product::factory()->create(['name' => 'Below', 'price' => 49999.99]);
        Product::factory()->create(['name' => 'Boundary', 'price' => 50000]);
        Product::factory()->create(['name' => 'High', 'price' => 500000]);

        $this->get(route('products.index', ['price' => 'under-50000']))->assertOk()->assertSee('Below')->assertDontSee('Boundary');
        $this->get(route('products.index', ['price' => '50000-100000']))->assertOk()->assertSee('Boundary')->assertDontSee('Below');
        $this->get(route('products.index', ['price' => 'over-500000']))->assertOk()->assertSee('High')->assertDontSee('Boundary');
    }

    public function test_filters_are_preserved_on_pagination_links_and_empty_results_are_clear(): void
    {
        $category = Category::factory()->create();
        Product::factory()->count(13)->create(['name' => 'Blue Sapphire', 'category_id' => $category->id, 'price' => 1000]);

        $this->get(route('products.index', ['category' => $category->id, 'name' => 'Blue', 'price' => 'under-50000']))
            ->assertOk()->assertSee('name=Blue', false)->assertSee('price=under-50000', false)->assertSee('page=2', false);
        $this->get(route('products.index', ['name' => 'Not found']))->assertOk()->assertSee('No gemstones match your filters');
    }

    public function test_name_search_treats_wildcards_and_zero_as_literal_text(): void
    {
        Product::factory()->create(['name' => 'Gem 100%']);
        Product::factory()->create(['name' => 'Gem 5']);

        $this->get(route('products.index', ['name' => '%']))->assertOk()->assertSee('Gem 100%')->assertDontSee('Gem 5');
        $this->get(route('products.index', ['name' => '0']))->assertOk()->assertSee('Gem 100%')->assertDontSee('Gem 5');
    }
}
