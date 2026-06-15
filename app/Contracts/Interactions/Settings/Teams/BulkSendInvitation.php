<?php

namespace App\Contracts\Interactions\Settings\Teams;

use Illuminate\Http\UploadedFile;

interface BulkSendInvitation
{
    public const INVITATION_LIMIT = 1000;

    /**
     * Create and mail an invitation to the given e-mail addresses.
     *
     * @param  \Laravel\Spark\Team  $team
     * @param  UploadedFile  $file
     * @return \Laravel\Spark\Invitation
     */
    public function handle($team, $file);
}
