<?php

use App\Jobs\DispatchWebsiteChecks;
use Illuminate\Support\Facades\Schedule;

Schedule::job(new DispatchWebsiteChecks)
    ->everyFifteenMinutes()
    ->withoutOverlapping()
    ->onOneServer();
