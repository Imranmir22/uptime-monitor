<?php

namespace Tests\Unit;

use App\Enums\WebsiteStatus;
use App\Jobs\CheckWebsite;
use App\Jobs\SendDowntimeAlert;
use App\Models\Website;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class CheckWebsiteJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_marks_website_as_up_on_successful_response(): void
    {
        Http::fake(['*' => Http::response('OK', 200)]);
        Queue::fake();

        $website = Website::factory()->create(['last_status' => WebsiteStatus::Unknown]);

        (new CheckWebsite($website->id))->handle();

        $this->assertEquals(WebsiteStatus::Up, $website->fresh()->last_status);
        $this->assertNotNull($website->fresh()->last_checked_at);
    }

    public function test_marks_website_as_down_on_server_error(): void
    {
        Http::fake(['*' => Http::response('Error', 500)]);
        Queue::fake();

        $website = Website::factory()->create(['last_status' => WebsiteStatus::Unknown]);

        (new CheckWebsite($website->id))->handle();

        $this->assertEquals(WebsiteStatus::Down, $website->fresh()->last_status);
    }

    public function test_marks_website_as_down_on_connection_failure(): void
    {
        Http::fake(['*' => fn() => throw new \Illuminate\Http\Client\ConnectionException('Connection refused')]);
        Queue::fake();

        $website = Website::factory()->create(['last_status' => WebsiteStatus::Unknown]);

        (new CheckWebsite($website->id))->handle();

        $this->assertEquals(WebsiteStatus::Down, $website->fresh()->last_status);
    }

    public function test_dispatches_alert_on_transition_from_non_down_to_down(): void
    {
        Http::fake(['*' => Http::response('Error', 503)]);
        Queue::fake();

        $website = Website::factory()->create(['last_status' => WebsiteStatus::Up]);

        (new CheckWebsite($website->id))->handle();

        Queue::assertPushed(SendDowntimeAlert::class, function ($job) use ($website) {
            return $job->websiteId === $website->id;
        });
    }

    public function test_does_not_dispatch_alert_when_already_down(): void
    {
        Http::fake(['*' => Http::response('Error', 503)]);
        Queue::fake();

        $website = Website::factory()->down()->create();

        (new CheckWebsite($website->id))->handle();

        Queue::assertNotPushed(SendDowntimeAlert::class);
    }

    public function test_does_not_dispatch_alert_when_site_recovers(): void
    {
        Http::fake(['*' => Http::response('OK', 200)]);
        Queue::fake();

        $website = Website::factory()->down()->create();

        (new CheckWebsite($website->id))->handle();

        Queue::assertNotPushed(SendDowntimeAlert::class);
        $this->assertEquals(WebsiteStatus::Up, $website->fresh()->last_status);
    }

    public function test_handles_head_method_not_allowed_by_falling_back_to_get(): void
    {
        Http::fake([
            '*' => Http::sequence()
                ->push('', 405)
                ->push('OK', 200),
        ]);
        Queue::fake();

        $website = Website::factory()->create(['last_status' => WebsiteStatus::Unknown]);

        (new CheckWebsite($website->id))->handle();

        $this->assertEquals(WebsiteStatus::Up, $website->fresh()->last_status);
    }

    public function test_does_nothing_when_website_does_not_exist(): void
    {
        Http::fake();
        Queue::fake();

        (new CheckWebsite(99999))->handle();

        Http::assertNothingSent();
        Queue::assertNothingPushed();
    }
}
