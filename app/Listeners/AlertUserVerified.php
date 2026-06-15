<?php

namespace App\Listeners;

use Jrean\UserVerification\Events\UserVerified;

class AlertUserVerified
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
     * @param  UserVerified  $event
     * @return void
     */
    public function handle(UserVerified $event)
    {
        // NOTE: Access the user using $event->user...
        return redirect('/login')->with('status', 'Your account has been verified successfully');
    }
}
