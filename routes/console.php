<?php

use App\Models\Election;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/**
 * Reconcile election statuses based on configured schedule dates.
 * Automatically closes expired active elections and starts eligible draft elections.
 */
Artisan::command('elections:reconcile-schedules', function () {
    $now = now();
    $closedCount = 0;
    $startedCount = 0;

    // 1. Auto-close active elections whose end_date has elapsed
    $expiredElections = Election::where('status', 'active')
        ->whereNotNull('end_date')
        ->where('end_date', '<=', $now)
        ->get();

    foreach ($expiredElections as $election) {
        $election->update(['status' => 'closed']);
        $closedCount++;
        Log::info("Election #{$election->id} ('{$election->title}') automatically closed at {$now}.");
        $this->info("Closed election #{$election->id} ('{$election->title}').");
    }

    // 2. Auto-start eligible draft elections whose start_date has arrived
    $candidateDrafts = Election::where('status', 'draft')
        ->whereNotNull('start_date')
        ->where('start_date', '<=', $now)
        ->where(function ($q) use ($now) {
            $q->whereNull('end_date')->orWhere('end_date', '>', $now);
        })
        ->get();

    foreach ($candidateDrafts as $election) {
        if ($election->canAutoStart()) {
            $election->update(['status' => 'active']);
            $startedCount++;
            Log::info("Election #{$election->id} ('{$election->title}') automatically started at {$now}.");
            $this->info("Started election #{$election->id} ('{$election->title}').");
        }
    }

    $this->comment("Election reconciliation complete: {$closedCount} closed, {$startedCount} started.");
})->purpose('Reconcile election statuses (auto-start and auto-close) based on schedule dates');

// Register minute schedule for Laravel Cloud and server cron runners
Schedule::command('elections:reconcile-schedules')->everyMinute();
