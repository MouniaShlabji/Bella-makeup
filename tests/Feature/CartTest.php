<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_add_product_to_cart(): void
    {
        $user = User::factory()->create();
        $product = $this->createProduct();

        $this->actingAs($user)
            ->post(route('cart.store', $product))
            ->assertRedirect();

        $this->assertDatabaseHas('card', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);
    }

    public function test_adding_same_product_increments_cart_quantity(): void
    {
        $user = User::factory()->create();
        $product = $this->createProduct();

        $this->actingAs($user)
            ->post(route('cart.store', $product))
            ->assertRedirect();
        $this->post(route('cart.store', $product))
            ->assertRedirect();

        $this->assertDatabaseCount('card', 1);
        $this->assertDatabaseHas('card', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
    }

    public function test_guest_must_log_in_before_adding_product_to_cart(): void
    {
        $product = $this->createProduct();

        $this->post(route('cart.store', $product))
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('card', 0);
    }

    public function test_authenticated_user_can_view_cart_items_and_total(): void
    {
        $user = User::factory()->create();
        $product = $this->createProduct();
        $user->cards()->create([
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $this->actingAs($user)
            ->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Daily Face Cream')
            ->assertSee('$24.50')
            ->assertSee('$49.00');
    }

    public function test_guest_must_log_in_to_view_cart(): void
    {
        $this->get(route('cart.index'))
            ->assertRedirect(route('login'));
    }

    private function createProduct(): Product
    {
        $category = Category::create([
            'title' => 'Skincare',
            'slug' => 'skincare',
        ]);

        return Product::create([
            'title' => 'Daily Face Cream',
            'slug' => 'daily-face-cream',
            'price' => 24.50,
            'category_id' => $category->id,
            'main_image' => 'products/face-cream.jpg',
        ]);
    }
}
