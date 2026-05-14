<?php

namespace App\Jobs;

use App\Mail\WebsiteDownMail;
use App\Models\Website;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendDowntimeAlert implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $backoff = 60;

    public function __construct(public readonly int $websiteId)
    {
        $this->onQueue('alerts');
    }

    public function handle(): void
    {
        $website = Website::with('client')->find($this->websiteId);

        if (!$website || !$website->client) {
            return;
        }

        Mail::to($website->client->email)->send(new WebsiteDownMail($website));
    }
}
