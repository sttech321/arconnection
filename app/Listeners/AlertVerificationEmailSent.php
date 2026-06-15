<?php

namespace App\Listeners;

use Jrean\UserVerification\Events\VerificationEmailSent;

class AlertVerificationEmailSent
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
     * @param  VerificationEmailSent  $event
     * @return void
     */
    public function handle(VerificationEmailSent $event)
    {
        return redirect('/login')->with('status', 'An activation email has been sent to your email address, please follow the instructions to verify your address! If you cannot find it, try checking your \'Junk\' folder.');
    }
}
