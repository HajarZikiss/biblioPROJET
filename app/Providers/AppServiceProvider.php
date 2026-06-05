<?php

namespace App\Providers;

use App\Events\BookCreated;
use App\Events\BookUpdated;
use App\Events\BookDeleted;
use App\Listeners\LogBookActivity;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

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
        Event::listen(BookCreated::class, [LogBookActivity::class, 'handleCreated']);
        Event::listen(BookUpdated::class, [LogBookActivity::class, 'handleUpdated']);
        Event::listen(BookDeleted::class, [LogBookActivity::class, 'handleDeleted']);
    }
}
