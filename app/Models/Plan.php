<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'plans';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        "name",
        "stripe_plan",
        "price",
        "features",
        "trial_days",
        'subscription_views',
        'subscription_experiences',
        'members',
        "interval",
        "active"
    ];
}
