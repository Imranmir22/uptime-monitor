<?php

namespace Tests\Feature;

use App\Jobs\DispatchWebsiteChecks;
use Illuminate\Console\Scheduling\Schedule;
use Tests\TestCase;

class SchedulerTest extends TestCase
{
    public function test_dispatch_website_checks_is_scheduled_every_fifteen_minutes(): void
    {
        $schedule = $this->app->make(Schedule::class);
        $events = $schedule->events();

        $matchingEvent = collect($events)->first(function ($event) {
            $description = $event->description ?? '';
            return str_contains($description, 'DispatchWebsiteChecks')
                || str_contains($description, class_basename(DispatchWebsiteChecks::class));
        });

        $this->assertNotNull($matchingEvent, 'DispatchWebsiteChecks is not registered in the scheduler');
        $this->assertEquals('*/15 * * * *', $matchingEvent->expression);
        $this->assertTrue($matchingEvent->withoutOverlapping);
    }
}
