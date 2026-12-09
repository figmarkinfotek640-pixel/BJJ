<?php

namespace Tests\Feature;

use Database\Seeders\BjjContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BjjPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(BjjContentSeeder::class);
    }

    public function test_public_pages_render_successfully(): void
    {
        $routes = [
            '/',
            '/about',
            '/courses',
            '/courses?category=gi',
            '/trainers',
            '/gyms',
            '/gyms?region=west',
            '/competitions',
            '/competitions/national-bjj-open-2026',
            '/competitions/summer-grappling-open-2026',
            '/competitions/monsoon-coastal-classic-2026',
            '/competitions/spring-national-trials-2026',
            '/contact',
            '/sitemap.xml',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
        }
    }

    public function test_contact_form_saves_inquiry_to_database(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Test Athlete',
            'email' => 'athlete@example.com',
            'phone' => '+91 98110 00000',
            'subject' => 'Free Trial',
            'message' => 'I would like to book a Gi fundamentals trial class.',
        ]);

        $response->assertRedirect('/contact');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('inquiries', [
            'email' => 'athlete@example.com',
            'subject' => 'Free Trial',
        ]);
    }
}
