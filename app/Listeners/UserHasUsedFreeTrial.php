<?php

namespace App\Listeners;

use App\User;
use Laravel\Spark\Events\Auth\UserRegistered;

class UserHasUsedFreeTrial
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
     * @param  \App\Events\OrderShipped  $event
     * @return void
     */
    public function handle(UserRegistered $event)
    {
        $user = User::find($event->user->id);
        
        if ($user) {
            $user->has_used_free_trial = true;
            $user->save();
        }
        
    }
}