<?php

namespace App\Interactions\Settings\Teams;

use App\Jobs\SendInvitation;
use App\Mail\InvitationSent;
use App\Models\Team_count;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use League\Csv\Reader;
use Laravel\Spark\Spark;
use Laravel\Spark\Invitation;
use Illuminate\Support\Facades\Mail;
use Laravel\Spark\Events\Teams\UserInvitedToTeam;
use App\Contracts\Interactions\Settings\Teams\BulkSendInvitation as Contract;
use Illuminate\Support\Collection;
use Ramsey\Uuid\Uuid;

class BulkSendInvitation implements Contract
{
    /**
     * @inheritdoc
     */
    public function handle($team, $file)
    {
        $data = $this->parseCSV($file->openFile());
        $importEmails = $data->pluck('email');

        $validator = Validator::make($data->all(), [
            '*.email' => 'required|email|max:255',
        ]);
        $validator->validate();

        $today = today();
        $teamCount = Team_count::firstOrCreate(['team_id' => $team->id], ['invitation_sent' => 0, 'invitation_date' => $today]);
        if (!$teamCount->invitation_date || Carbon::parse($teamCount->invitation_date)->lessThan($today)) {
            $teamCount->invitation_sent = 0;
            $teamCount->invitation_date = $today;
            $teamCount->save();
        }

        $availableInvitationsToday = Contract::INVITATION_LIMIT - $teamCount->invitation_sent;
        if ($availableInvitationsToday < 0) $availableInvitationsToday = 0;

        if ($availableInvitationsToday) {
            /** @var Collection $alreadyOnTeamEmails */
            $alreadyOnTeamEmails = $team->users()
                ->whereIn('email', $importEmails)
                ->get(['email'])
                ->pluck('email');

            /** @var Collection $alreadyInvitedEmails */
            $alreadyInvitedEmails = $team->invitations()
                ->whereIn('email', $importEmails)
                ->get(['email'])
                ->pluck('email');

            $existingEmails = $alreadyOnTeamEmails->merge($alreadyInvitedEmails);

            if ($existingEmails) $importEmails = $importEmails->diff($existingEmails);
        }

        $isExceededLimit = $importEmails->count() > $availableInvitationsToday;
        $exceededLimit = $importEmails->count() - $availableInvitationsToday;

        $validator->after(function($validator) use ($isExceededLimit, $exceededLimit) {
            if ($isExceededLimit) {
                $validator->errors()->add('file', sprintf(
                    'You have exceeded your limit by %1$d invitation, the %1$d users from your CSV file were not invited. Please try again tomorrow.',
                    $exceededLimit
                ));
            }
        });

        if ($isExceededLimit) $importEmails = $importEmails->slice(0, $availableInvitationsToday);

        $invitations = collect();
        $now = now();

        foreach ($importEmails as $email) {
            $invitedUser = Spark::user()->where('email', $email)->first();
            
            if ($invitedUser->hasRole('audience')) {
                $invitationData = $this->createInvitation($team, $email, $invitedUser, $now);

                event(new UserInvitedToTeam($team, $invitedUser));

                $invitations->push($invitationData);
            }
        }
        $isInserted = Invitation::insert($invitations->all());

        foreach ($invitations as $invitationData) {
            $invitation = (new Invitation())->fill($invitationData);
            SendInvitation::dispatch($invitation)->onQueue('invitation_emails');
            // $this->emailInvitation($invitation);
        }

        $teamCount->invitation_sent += $invitations->count();
        $teamCount->save();

        $validator->validate();

        return $invitations;
    }

    /**
     * @param \SplFileObject $file
     *
     * @return Collection
     */
    protected function parseCSV(\SplFileObject $file)
    {
        $reader = Reader::createFromFileObject($file);
        $header = ['email'];
        $data = collect();
        foreach ($reader->getRecords($header) as $line) {
            $data->push($line);
        }

        return $data;
    }

    /**
     * E-mail the given invitation instance.
     *
     * @param  Invitation  $invitation
     * @return void
     */
    protected function emailInvitation($invitation)
    {
        $message = (new InvitationSent($invitation))
            ->onQueue('invitation_emails');

        Mail::to($invitation->email)
            ->queue($message);
    }

    /**
     * Create a new invitation instance.
     *
     * @param  \Laravel\Spark\Team $team
     * @param  string $email
     * @param  \Illuminate\Contracts\Auth\Authenticatable|null $invitedUser
     * @param  Carbon $date
     * @return array
     * @throws \Exception
     */
    protected function createInvitation($team, $email, $invitedUser, $date)
    {
        return [
            'id' => Uuid::uuid4(),
            'team_id' => $team->id,
            'user_id' => $invitedUser ? $invitedUser->id : null,
            'email' => $email,
            'token' => str_random(40),
            'created_at' => $date,
            'updated_at' => $date,
        ];

    }
}
