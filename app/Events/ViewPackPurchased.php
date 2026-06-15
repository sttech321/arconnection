<?php

namespace App\Events;

use App\Team;
use Illuminate\Queue\SerializesModels;

class ViewPackPurchased
{
    use SerializesModels;

    public $team;
    public $quantity;

    /**
     * Create a new event instance.
     *
     * @param  \App\Team_count  $team
     * @return void
     */
    public function __construct(Team $team, $quantity)
    {
        $this->team = $team;
        $this->quantity = $quantity;
    }
}
