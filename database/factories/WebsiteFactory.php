<?php

namespace Database\Factories;

use App\Models\Website;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Website>
 */
class WebsiteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'client_id' => \App\Models\Client::factory(),
            'url' => $this->faker->url(),
            'is_active' => true,
            'last_status' => \App\Enums\WebsiteStatus::Unknown,
            'last_checked_at' => null,
        ];
    }

    public function down(): static
    {
        return $this->state(['last_status' => \App\Enums\WebsiteStatus::Down]);
    }

    public function up(): static
    {
        return $this->state(['last_status' => \App\Enums\WebsiteStatus::Up]);
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}
