<?php

namespace Tests\Unit;

use App\Jobs\CheckWebsite;
use App\Jobs\DispatchWebsiteChecks;
use App\Models\Website;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class DispatchWebsiteChecksJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_dispatches_check_job_for_each_active_website(): void
    {
        Queue::fake();

        $activeWebsites = Website::factory()->count(3)->create(['is_active' => true]);
        Website::factory()->inactive()->create();

        (new DispatchWebsiteChecks)->handle();

        Queue::assertPushed(CheckWebsite::class, 3);
    }

    public function test_does_not_dispatch_checks_for_inactive_websites(): void
    {
        Queue::fake();

        Website::factory()->inactive()->count(5)->create();

        (new DispatchWebsiteChecks)->handle();

        Queue::assertNothingPushed();
    }

    public function test_dispatches_no_jobs_when_no_websites_exist(): void
    {
        Queue::fake();

        (new DispatchWebsiteChecks)->handle();

        Queue::assertNothingPushed();
    }

    public function test_dispatches_checks_on_checks_queue(): void
    {
        Queue::fake();

        Website::factory()->create(['is_active' => true]);

        (new DispatchWebsiteChecks)->handle();

        Queue::assertPushedOn('checks', CheckWebsite::class);
    }
}
