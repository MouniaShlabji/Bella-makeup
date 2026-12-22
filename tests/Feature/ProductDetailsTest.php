<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductDetailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_details_are_available_by_slug(): void
    {
        $category = Category::create([
            'title' => 'Skincare',
            'slug' => 'skincare',
        ]);

        $product = Product::create([
            'title' => 'Daily Face Cream',
            'slug' => 'daily-face-cream',
            'short_description' => 'A lightweight daily moisturizer.',
            'description' => 'Made for everyday use.',
            'price' => 24.50,
            'category_id' => $category->id,
            'main_image' => 'products/face-cream.jpg',
        ]);

        Product::create([
            'title' => 'Gentle Cleanser',
            'slug' => 'gentle-cleanser',
            'price' => 18,
            'category_id' => $category->id,
            'main_image' => 'products/cleanser.jpg',
        ]);

        $this->get(route('products.show', ['product' => $product->slug]))
            ->assertOk()
            ->assertSee('Daily Face Cream')
            ->assertSee('A lightweight daily moisturizer.')
            ->assertSee('Made for everyday use.')
            ->assertSee('$24.50')
            ->assertSee('Gentle Cleanser');
    }
}
