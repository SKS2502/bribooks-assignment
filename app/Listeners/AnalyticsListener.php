<?php

namespace App\Listeners;

use App\Events\BookCreated;
use Illuminate\Support\Facades\Log;

class AnalyticsListener
{
    public function handle(BookCreated $event): void
    {
        Log::info("AnalyticsListener: New book created - '{$event->book->title}' by User #{$event->book->user_id}");
        // In production, this would push data to an analytics service
    }
}
