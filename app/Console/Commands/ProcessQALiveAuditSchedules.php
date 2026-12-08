<?php

namespace App\Console\Commands;

use App\Services\QALiveAuditScheduleProcessor;
use Illuminate\Console\Command;

class ProcessQALiveAuditSchedules extends Command
{
    protected $signature = 'qa:process-live-audit-schedules';

    protected $description = 'Send scheduled Live Audit reminders and escalate unanswered requests.';

    public function handle(QALiveAuditScheduleProcessor $processor): int
    {
        $result = $processor->processDue();

        $this->info(sprintf(
            'Processed Live Audit schedules: %d status updates, %d reminders, %d escalations.',
            $result['acknowledged_synced'],
            $result['reminders_sent'],
            $result['escalations_created']
        ));

        return self::SUCCESS;
    }
}
