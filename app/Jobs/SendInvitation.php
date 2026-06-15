<?php

namespace App\Jobs;

use App\Mail\InvitationSent;
use App\Team;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Mail;
use Laravel\Spark\Invitation;
use Ramsey\Uuid\Uuid;

class SendInvitation implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * @var Invitation
     */
    protected $invitation;

    /**
     * Create a new job instance.
     *
     * @param Invitation $invitation
     */
    public function __construct(Invitation $invitation)
    {
        $this->invitation = $invitation;
//        $this->invitation = (new Invitation())->fill($invitation);
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        /** @var Team $team */
        $team = $this->invitation->team;

        $alreadyOnTeam = $team->users()->where('email', $this->invitation->email)->exists();
//        $alreadyInvited = $team->invitations()->where('email', $this->invitation->email)->exists();

        if ($alreadyOnTeam /* || $alreadyInvited */) return;

//        $this->saveInvitation();
        $this->emailInvitation();
    }

    /**
     * Create a new invitation instance.
     */
    protected function saveInvitation()
    {
        $this->invitation->id = Uuid::uuid4();
        $this->invitation->token = str_random(40);
        $this->invitation->save();
    }

    /**
     * E-mail the given invitation instance.
     */
    protected function emailInvitation()
    {
        $message = new InvitationSent($this->invitation);
        Mail::to($this->invitation->email)
            ->send($message);
    }
}
