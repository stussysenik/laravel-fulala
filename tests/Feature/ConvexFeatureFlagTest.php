<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConvexFeatureFlagTest extends TestCase
{
    use RefreshDatabase;

    public function test_convex_flag_defaults_to_false(): void
    {
        $this->assertFalse(config('convex.enabled'));
    }

    public function test_convex_flag_is_shared_to_frontend(): void
    {
        $response = $this->get('/admin/login');
        $response->assertInertia(fn ($page) => $page
            ->where('convex.enabled', false)
        );
    }

    public function test_convex_flag_returns_true_when_enabled(): void
    {
        config(['convex.enabled' => true]);
        $this->assertTrue(config('convex.enabled'));
    }

    public function test_menu_route_returns_menu_page(): void
    {
        $response = $this->get('/menu');
        $response->assertStatus(200);
    }
}
