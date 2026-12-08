<?php

namespace App\Console\Commands;

use App\Models\PrivateConversation;
use App\Models\PrivateMessage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PurgeExpiredPrivateMessages extends Command
{
    protected $signature = 'support:purge-expired-chat-messages';

    protected $description = 'Hard-delete private chat messages that have reached their 72-hour expiry.';

    public function handle(): int
    {
        [$deletedMessages, $deletedConversations] = DB::transaction(function (): array {
            $deletedMessages = PrivateMessage::query()
                ->where('expires_at', '<=', now())
                ->delete();

            $deletedConversations = PrivateConversation::query()
                ->whereNotNull('last_message_at')
                ->where('last_message_at', '<=', now()->subHours(72))
                ->whereDoesntHave('messages')
                ->delete();

            return [$deletedMessages, $deletedConversations];
        });

        $this->info("Deleted {$deletedMessages} expired messages and {$deletedConversations} empty conversations.");

        return self::SUCCESS;
    }
}
