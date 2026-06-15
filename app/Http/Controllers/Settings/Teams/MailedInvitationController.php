<?php

namespace App\Http\Controllers\Settings\Teams;

use Laravel\Spark\Spark;
use Illuminate\Http\Response;
use App\Http\Requests\Settings\Teams\CreateBulkInvitationRequest;
use App\Interactions\Settings\Teams\BulkSendInvitation;
use Laravel\Spark\Http\Controllers\Settings\Teams\MailedInvitationController as BaseMailedInvitationController;

class MailedInvitationController extends BaseMailedInvitationController
{
    /**
     * Create a new invitation.
     *
     * @param  CreateBulkInvitationRequest  $request
     * @param  \Laravel\Spark\Team  $team
     * @return Response
     */
    public function bulkStore(CreateBulkInvitationRequest $request, $team)
    {
        $invitations = Spark::interact(BulkSendInvitation::class, [$team, $request->file]);
    }
}
