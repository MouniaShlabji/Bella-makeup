<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_admin_pages_to_login(): void
    {
        $this->get(route('categories.index'))
            ->assertRedirectToRoute('login');
    }

    public function test_non_admin_user_is_forbidden_from_admin_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        foreach (['categories.index', 'tags.index', 'products.index'] as $routeName) {
            $this->get(route($routeName))->assertForbidden();
        }
    }

    public function test_admin_user_can_access_admin_pages(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $this->actingAs($admin)
            ->get(route('categories.index'))
            ->assertOk();
    }
}
