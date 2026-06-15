<?php

namespace App\Listeners;

use Laravel\Spark\Events\Auth\UserRegistered;
use Laravel\Spark\Contracts\Interactions\Settings\Teams\CreateTeam;
use Laravel\Spark\Spark;

class CreateTeamUserInvited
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
     * Create team for invited user
     *
     * @param  UserRegistered  $event
     * @return void
     */
    public function handle(UserRegistered $event)
    {
        $ownedTeams = $event->user->ownedTeams();

        if ($ownedTeams->doesntExist() && Spark::onlyTeamPlans()) {
            $team = Spark::interact(CreateTeam::class, [
                $event->user, ['name' => $event->user->name]
            ]);
        }
    }
}
