<?php

namespace App\Listeners;

use App\Events\BookSubmitted;
use App\Jobs\ModerateBookJob;
use Illuminate\Support\Facades\Log;

class ModerationListener
{
    public function handle(BookSubmitted $event): void
    {
        Log::info("ModerationListener: Dispatching moderation for Book #{$event->book->id}");
        ModerateBookJob::dispatch($event->book->id);
    }
}
