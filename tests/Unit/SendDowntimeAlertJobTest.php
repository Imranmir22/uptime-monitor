<?php

namespace Tests\Unit;

use App\Jobs\SendDowntimeAlert;
use App\Mail\WebsiteDownMail;
use App\Models\Client;
use App\Models\Website;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SendDowntimeAlertJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_sends_down_mail_to_client(): void
    {
        Mail::fake();

        $client = Client::factory()->create(['email' => 'owner@example.com']);
        $website = Website::factory()->for($client)->create(['url' => 'https://example.com']);

        (new SendDowntimeAlert($website->id))->handle();

        Mail::assertSent(WebsiteDownMail::class, function ($mail) use ($client, $website) {
            return $mail->hasTo($client->email)
                && $mail->website->id === $website->id;
        });
    }

    public function test_does_nothing_when_website_does_not_exist(): void
    {
        Mail::fake();

        (new SendDowntimeAlert(99999))->handle();

        Mail::assertNothingSent();
    }

    public function test_does_nothing_when_website_has_no_client(): void
    {
        Mail::fake();

        // Create website without client relationship
        $website = Website::factory()->create();
        $website->client()->delete();

        (new SendDowntimeAlert($website->id))->handle();

        Mail::assertNothingSent();
    }
}
