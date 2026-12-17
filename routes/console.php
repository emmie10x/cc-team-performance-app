<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| QA Live Audit Scheduling
|--------------------------------------------------------------------------
|
| Process scheduled reminders and escalate unanswered requests every minute.
|
*/

Schedule::command('qa:process-live-audit-schedules')
    ->everyMinute()
    ->withoutOverlapping(2);

/*
|--------------------------------------------------------------------------
| Support Centre - 72-hour private message cleanup
|--------------------------------------------------------------------------
|
| Messages are excluded from chat reads at their exact expires_at timestamp.
| This task hard-deletes expired rows and empty conversations once per minute.
|
*/

Schedule::command('support:purge-expired-chat-messages')
    ->everyMinute()
    ->withoutOverlapping(2);


/*
|--------------------------------------------------------------------------
| Support Centre - 72-hour assistance screenshot cleanup
|--------------------------------------------------------------------------
|
| Expired images are blocked by the attachment controller immediately at
| expiry. This task permanently removes the private files and metadata rows.
|
*/

Schedule::command('support:purge-expired-assistance-attachments')
    ->everyMinute()
    ->withoutOverlapping(2);
