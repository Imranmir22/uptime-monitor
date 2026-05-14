<?php

namespace App\Jobs;

use App\Models\Website;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class DispatchWebsiteChecks implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct()
    {
        $this->onQueue('default');
    }

    public function handle(): void
    {
        Website::query()
            ->where('is_active', true)
            ->select(['id'])
            ->chunk(100, function ($websites) {
                foreach ($websites as $website) {
                    CheckWebsite::dispatch($website->id)->onQueue('checks');
                }
            });
    }
}
