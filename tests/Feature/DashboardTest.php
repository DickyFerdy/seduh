<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_customers_are_redirected_to_home(): void
    {
        $user = User::factory()->customer()->create();
        $this->actingAs($user);

        $response = $this->get('/dashboard');
        $response->assertRedirect(route('home'));
    }

    public function test_authenticated_admins_are_redirected_to_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $response = $this->get('/dashboard');
        $response->assertRedirect(route('admin.dashboard'));
    }
}
