<?php

namespace App\Console\Commands;

use App\Models\Message;
use App\Models\Snap;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PurgeExpiredMessages extends Command
{
    protected $signature = 'vault:purge-expired';

    protected $description = 'Delete expired disappearing messages and snaps';

    public function handle(): int
    {
        $messages = Message::query()
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->get();

        foreach ($messages as $message) {
            if ($message->media_path) {
                Storage::disk('local')->delete($message->media_path);
            }
            $message->delete();
        }

        $snaps = Snap::query()
            ->where('expires_at', '<=', now())
            ->get();

        foreach ($snaps as $snap) {
            Storage::disk('local')->delete($snap->media_path);
            $snap->delete();
        }

        $this->info("Purged {$messages->count()} messages and {$snaps->count()} snaps.");

        return self::SUCCESS;
    }
}
