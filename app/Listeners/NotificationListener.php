<?php

namespace App\Listeners;

use App\Events\BookPublished;
use Illuminate\Support\Facades\Log;

class NotificationListener
{
    public function handle(BookPublished $event): void
    {
        Log::info("NotificationListener: Book '{$event->book->title}' has been published. Sending notifications...");
        // In a real app we would send email/push notifications here
    }
}
