<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class PurgeExpiredAssistanceAttachments extends Command
{
    protected $signature = 'support:purge-expired-assistance-attachments';

    protected $description = 'Permanently delete assistance screenshots and metadata after their 72-hour retention period.';

    public function handle(): int
    {
        $disk = Storage::disk('local');
        $cutoff = now();
        $deletedFiles = 0;
        $deletedRecords = 0;
        $failures = 0;

        DB::table('admin_assistance_attachments')
            ->where('expires_at', '<=', $cutoff)
            ->orderBy('id')
            ->chunkById(100, function ($attachments) use ($disk, $cutoff, &$deletedFiles, &$deletedRecords, &$failures): void {
                foreach ($attachments as $attachment) {
                    try {
                        $path = (string) $attachment->stored_path;

                        // Treat an already-missing file as cleaned up; never leave stale metadata.
                        if ($disk->exists($path)) {
                            $deleted = $disk->delete($path);

                            if (! $deleted && $disk->exists($path)) {
                                $failures++;
                                Log::warning('Assistance screenshot cleanup could not delete a private file.', [
                                    'attachment_id' => $attachment->id,
                                    'path' => $path,
                                ]);
                                continue;
                            }

                            $deletedFiles++;
                        }

                        $deletedRecords += DB::table('admin_assistance_attachments')
                            ->where('id', $attachment->id)
                            ->where('expires_at', '<=', $cutoff)
                            ->delete();
                    } catch (Throwable $exception) {
                        $failures++;
                        Log::error('Assistance screenshot cleanup failed for an attachment.', [
                            'attachment_id' => $attachment->id,
                            'exception' => $exception->getMessage(),
                        ]);
                    }
                }
            });

        $this->info("Deleted {$deletedFiles} screenshot files and {$deletedRecords} attachment records; {$failures} failures.");

        return $failures === 0 ? self::SUCCESS : self::FAILURE;
    }
}
