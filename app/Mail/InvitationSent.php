<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Laravel\Spark\Invitation;

class InvitationSent extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * The invitation instance.
     *
     * @var Invitation
     */
    public $invitation;

    /**
     * Create a new message instance.
     *
     * @param Invitation $invitation
     */
    public function __construct(Invitation $invitation)
    {
        $this->invitation = $invitation;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $view = $this->invitation->user_id
        ? 'spark::settings.teams.emails.invitation-to-existing-user'
        : 'spark::settings.teams.emails.invitation-to-new-user';

        return $this->view($view)->subject('New Invitation!');
    }
}
