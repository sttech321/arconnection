<?php

namespace App\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Http\Controllers\Api\ARViewController;
use Illuminate\Support\Facades\Log;
class LogSubscriptionUpdate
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
      Log::info('SubUpdate _ Ran');
   $controller = app()->make('App\Http\Controllers\Api\ARViewController');
   $controller-> LogTeamSubscriptionUpdate($event->team);
    }
}
