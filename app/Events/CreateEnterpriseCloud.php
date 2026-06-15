<?php

namespace App\Events;

use App\Team;
use Illuminate\Queue\SerializesModels;

class CreateEnterpriseCloud
{
    use SerializesModels;

    public $team;

    /**
     * Create a new event instance.
     *
     * @param  \App\Team  $team
     * @return void
     */
    public function __construct(Team $team)
    {
        $this->team = $team;
    }
}