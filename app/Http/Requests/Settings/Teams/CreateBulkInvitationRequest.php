<?php

namespace App\Http\Requests\Settings\Teams;

use Illuminate\Support\Facades\Validator;
use Laravel\Spark\Http\Requests\Settings\Teams\CreateInvitationRequest;

class CreateBulkInvitationRequest extends CreateInvitationRequest
{
    /**
     * @inheritdoc
     */
    public function validator()
    {
        $validator = Validator::make($this->all(), [
            'file' => 'required|file|mimetypes:text/csv,text/plain|max:10240',
        ]);

        $validator->after(function ($validator) {
            $this->validateMaxTeamMembersNotExceeded($validator);
        });

        return $validator;
    }

    /**
     * Verify the team member limit hasn't been exceeded for the given plan.
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @param  \Laravel\Spark\Plan  $plan
     * @return void
     */
    protected function validateMaxTeamMembersNotExceededForPlan($validator, $plan)
    {
        if (is_null($plan->teamMembers) && is_null($plan->collaborators)) {
            return;
        }

        if ($this->exceedsMaxTeamMembers($plan) || $this->exceedsMaxCollaborators($plan)) {
            $validator->errors()->add('file', 'Please upgrade your subscription to add more team members.');
        }
    }
}
