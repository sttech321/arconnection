<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignAd extends Model
{
    protected $fillable = [
        'name', 'type', 'video_url', 'call_to_action_url', 'video_id', 'user_id'
    ];

    protected $withCount = [
        'campaigns'
    ];

    public function campaigns()
    {
        return $this->belongsToMany(Campaign::class, 'campaigns_ads');
    }

    public function video()
    {
        return $this->hasOne(Video::class);
    }
}
