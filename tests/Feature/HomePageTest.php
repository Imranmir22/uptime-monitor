<?php

namespace Tests\Feature;

use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_returns_200(): void
    {
        $response = $this->withoutVite()->get('/');

        $response->assertStatus(200);
    }

    public function test_home_page_renders_inertia_component(): void
    {
        $response = $this->withoutVite()->get('/');

        $response->assertInertia(fn ($page) => $page->component('HomePage'));
    }

    public function test_home_page_includes_clients_prop(): void
    {
        $clients = Client::factory()->count(3)->create();

        $response = $this->withoutVite()->get('/');

        $response->assertInertia(fn ($page) =>
            $page->component('HomePage')
                ->has('clients', 3)
        );
    }

    public function test_clients_prop_only_includes_id_and_email(): void
    {
        Client::factory()->create(['name' => 'Test Client', 'email' => 'test@example.com']);

        $response = $this->withoutVite()->get('/');

        $response->assertInertia(fn ($page) =>
            $page->component('HomePage')
                ->has('clients.0', fn ($client) =>
                    $client->has('id')
                           ->has('email')
                           ->missing('name')
                )
        );
    }

    public function test_clients_are_ordered_by_email(): void
    {
        Client::factory()->create(['email' => 'z@example.com']);
        Client::factory()->create(['email' => 'a@example.com']);
        Client::factory()->create(['email' => 'm@example.com']);

        $response = $this->withoutVite()->get('/');

        $response->assertInertia(fn ($page) =>
            $page->component('HomePage')
                ->where('clients.0.email', 'a@example.com')
                ->where('clients.1.email', 'm@example.com')
                ->where('clients.2.email', 'z@example.com')
        );
    }
}
