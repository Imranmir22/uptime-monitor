<?php

namespace App\Jobs;

use App\Enums\WebsiteStatus;
use App\Models\Website;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CheckWebsite implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public function __construct(public readonly int $websiteId)
    {
        $this->onQueue('checks');
    }

    public function handle(): void
    {
        $website = Website::find($this->websiteId);

        if (!$website) {
            return;
        }

        $previousStatus = $website->last_status;
        $newStatus = $this->performCheck($website->url);

        $website->update([
            'last_status' => $newStatus,
            'last_checked_at' => now(),
        ]);

        // Only alert on transition to down (not repeated failures)
        if ($newStatus === WebsiteStatus::Down && $previousStatus !== WebsiteStatus::Down) {
            SendDowntimeAlert::dispatch($website->id)->onQueue('alerts');
        }
    }

    private function performCheck(string $url): WebsiteStatus
    {
        try {
            $response = Http::timeout(10)
                ->withOptions(['allow_redirects' => true])
                ->head($url);

            if ($response->successful() || $response->redirect()) {
                return WebsiteStatus::Up;
            }

            // HEAD not supported by some servers, fall back to GET
            if ($response->status() === 405) {
                $response = Http::timeout(10)
                    ->withOptions(['allow_redirects' => true])
                    ->get($url);

                return $response->successful() || $response->redirect()
                    ? WebsiteStatus::Up
                    : WebsiteStatus::Down;
            }

            return WebsiteStatus::Down;
        } catch (\Throwable $e) {
            Log::warning("Website check failed for {$url}: {$e->getMessage()}");

            return WebsiteStatus::Down;
        }
    }
}
