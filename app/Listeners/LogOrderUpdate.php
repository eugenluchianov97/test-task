<?php

namespace App\Listeners;

use App\Events\OrderUpdate;
use App\Jobs\OrderUpdateJob;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class LogOrderUpdate
{

    public function handle(OrderUpdate $event)
    {
        OrderUpdateJob::dispatch($event->order->id);
    }
}
