<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use App\Events\BookCreated;
use App\Events\BookSubmitted;
use App\Events\BookPublished;
use App\Listeners\AnalyticsListener;
use App\Listeners\ModerationListener;
use App\Listeners\NotificationListener;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(BookCreated::class, AnalyticsListener::class);
        Event::listen(BookSubmitted::class, ModerationListener::class);
        Event::listen(BookPublished::class, NotificationListener::class);
    }
}
