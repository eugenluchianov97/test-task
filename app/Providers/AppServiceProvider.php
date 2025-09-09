<?php

namespace App\Providers;

use App\Events\OrderUpdate;
use App\Listeners\LogOrderUpdate;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{

    public function register(): void
    {
        //
    }


    public function boot(): void
    {
        Paginator::useBootstrap(); // Use Bootstrap for pagination styling

        Event::listen(
            OrderUpdate::class,
            LogOrderUpdate::class,
        );
    }
}
