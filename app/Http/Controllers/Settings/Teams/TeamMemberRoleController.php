<?php

namespace App\Http\Controllers\Settings\Teams;

use App\User;
use Laravel\Spark\Spark;
use Laravel\Spark\Http\Controllers\Settings\Teams\TeamMemberRoleController as SparkTeamMemberRoleController;

class TeamMemberRoleController extends SparkTeamMemberRoleController
{
    /**
     * Get the available team member roles.
     *
     * @return Response
     */
    public function all()
    {
        $excluded = [User::ADVERTISER_ROLE, User::LICENSED_ROLE, User::LICENSED_GOLD_ROLE, User::LICENSED_PLATINUM_ROLE, User::ADMIN_ROLE];

        $roles = [];

        foreach (Spark::roles() as $key => $value) {
            if (!in_array($key, $excluded)) {
                $roles[] = ['value' => $key, 'text' => $value];
            }
        }

        return response()->json($roles);
    }
}
