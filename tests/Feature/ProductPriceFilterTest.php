<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductPriceFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_shop_filters_products_by_a_price_range(): void
    {
        $category = $this->createCategory();
        $this->createProduct($category, 'Budget Lipstick', 'budget-lipstick', 9.99);
        $this->createProduct($category, 'Everyday Lipstick', 'everyday-lipstick', 15);
        $this->createProduct($category, 'Luxury Lipstick', 'luxury-lipstick', 35);

        $this->get(route('shop', ['min_price' => 10, 'max_price' => 20]))
            ->assertOk()
            ->assertSee('Everyday Lipstick')
            ->assertDontSee('Budget Lipstick')
            ->assertDontSee('Luxury Lipstick')
            ->assertSee('value="10"', false)
            ->assertSee('value="20"', false);
    }

    public function test_category_filters_products_by_a_price_range(): void
    {
        $category = $this->createCategory();
        $this->createProduct($category, 'Low Price Cream', 'low-price-cream', 12);
        $this->createProduct($category, 'Mid Price Cream', 'mid-price-cream', 24);
        $this->createProduct($category, 'High Price Cream', 'high-price-cream', 50);

        $this->get(route('category', [
            'category' => $category->slug,
            'min_price' => 20,
        ]))
            ->assertOk()
            ->assertSee('Mid Price Cream')
            ->assertSee('High Price Cream')
            ->assertDontSee('Low Price Cream');
    }

    public function test_maximum_price_must_not_be_below_minimum_price(): void
    {
        $this->get(route('shop', ['min_price' => 20, 'max_price' => 10]))
            ->assertRedirect();
    }

    private function createCategory(): Category
    {
        return Category::create([
            'title' => 'Makeup',
            'slug' => 'makeup',
        ]);
    }

    private function createProduct(Category $category, string $title, string $slug, float $price): Product
    {
        return Product::create([
            'title' => $title,
            'slug' => $slug,
            'price' => $price,
            'category_id' => $category->id,
            'main_image' => 'products/test.jpg',
        ]);
    }
}
