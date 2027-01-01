<?php

use App\Models\Subscription;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('subscriptions:expire', function () {
    $count = Subscription::where('status', 'active')
        ->whereDate('end_date', '<', today())
        ->update(['status' => 'expired']);

    $this->info("Expired subscriptions: {$count}");
})->purpose('Mark ended subscriptions as expired');

Schedule::command('subscriptions:expire')->daily();
