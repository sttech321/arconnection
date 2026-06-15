<?php

namespace App;

use App\Models\Augmentation;
use App\Models\Plan;
use App\Models\Team_count;
use Laravel\Spark\Team as SparkTeam;

class Team extends SparkTeam
{
    /**
     * Get all of the count metrics for the team.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function metrics()
    {
        return $this->hasOne(Team_count::class, 'team_id');
    }

    /**
     * Get the current plan of the team.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function currentPlan()
    {
        return $this->hasOne(Plan::class, 'stripe_plan', 'current_billing_plan');
    }

    /**
     * Get team augmentations
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function augmentations()
    {
        return $this->hasMany(Augmentation::class, 'team_id', 'id');
    }

    /**
     * Checks if the team has available views
     *
     */
    public function hasAvailableViews()
    {
        return ($this->metrics->available_subscription_views + $this->metrics->viewpack > 0) ? true : false;
    }
}
