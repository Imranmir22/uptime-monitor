<?php

namespace Tests\Feature;

use App\Mail\WebsiteDownMail;
use App\Models\Client;
use App\Models\Website;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebsiteDownMailTest extends TestCase
{
    use RefreshDatabase;

    public function test_mail_has_correct_subject(): void
    {
        $website = Website::factory()->for(Client::factory())->create([
            'url' => 'https://example.com',
        ]);

        $mail = new WebsiteDownMail($website);

        $this->assertEquals('https://example.com is down!', $mail->envelope()->subject);
    }

    public function test_mail_is_sent_from_do_not_reply_address(): void
    {
        $website = Website::factory()->for(Client::factory())->create();

        $mail = new WebsiteDownMail($website);
        $envelope = $mail->envelope();

        $this->assertEquals('do-not-reply@example.com', $envelope->from->address);
    }

    public function test_mail_body_contains_website_url(): void
    {
        $website = Website::factory()->for(Client::factory())->create([
            'url' => 'https://example.com',
        ]);

        $mail = new WebsiteDownMail($website);
        $rendered = $mail->render();

        $this->assertStringContainsString('https://example.com is down!', $rendered);
    }

    public function test_mail_uses_markdown_content(): void
    {
        $website = Website::factory()->for(Client::factory())->create();

        $mail = new WebsiteDownMail($website);
        $content = $mail->content();

        $this->assertEquals('emails.website-down', $content->markdown);
    }
}
