<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Website;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebsitesApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_returns_active_websites_for_client(): void
    {
        $client = Client::factory()->create();
        Website::factory()->for($client)->count(3)->create(['is_active' => true]);

        $response = $this->getJson("/clients/{$client->id}/websites");

        $response->assertStatus(200)->assertJsonCount(3);
    }

    public function test_excludes_inactive_websites(): void
    {
        $client = Client::factory()->create();
        Website::factory()->for($client)->count(2)->create(['is_active' => true]);
        Website::factory()->for($client)->inactive()->count(3)->create();

        $response = $this->getJson("/clients/{$client->id}/websites");

        $response->assertStatus(200)->assertJsonCount(2);
    }

    public function test_returns_at_most_ten_websites(): void
    {
        $client = Client::factory()->create();
        Website::factory()->for($client)->count(15)->create(['is_active' => true]);

        $response = $this->getJson("/clients/{$client->id}/websites");

        $response->assertStatus(200)->assertJsonCount(10);
    }

    public function test_returns_404_for_unknown_client(): void
    {
        $response = $this->getJson('/clients/99999/websites');

        $response->assertStatus(404);
    }

    public function test_response_contains_id_and_url(): void
    {
        $client = Client::factory()->create();
        $website = Website::factory()->for($client)->create([
            'url' => 'https://example.com',
            'is_active' => true,
        ]);

        $response = $this->getJson("/clients/{$client->id}/websites");

        $response->assertStatus(200)
            ->assertJsonFragment(['id' => $website->id, 'url' => 'https://example.com']);
    }

    public function test_does_not_return_websites_of_other_clients(): void
    {
        $clientA = Client::factory()->create();
        $clientB = Client::factory()->create();
        Website::factory()->for($clientA)->create(['url' => 'https://client-a.com', 'is_active' => true]);
        Website::factory()->for($clientB)->create(['url' => 'https://client-b.com', 'is_active' => true]);

        $response = $this->getJson("/clients/{$clientA->id}/websites");

        $response->assertStatus(200)
            ->assertJsonCount(1)
            ->assertJsonFragment(['url' => 'https://client-a.com'])
            ->assertJsonMissing(['url' => 'https://client-b.com']);
    }
}
