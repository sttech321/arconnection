<?php

namespace App\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Http\Controllers\Api\ARViewController;

class LogSubscriptionCancelled
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle($event)
    {
   $controller = app()->make('App\Http\Controllers\Api\ARViewController');
   $controller-> LogTeamSubscriptionCancelled($event->team);
    }
}
