<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    CONST STATUS_ACTIVE = 1;
    CONST STATUS_EXPIRED = 2;

    protected $fillable = [
        'name', 'start_date', 'end_date', 'campaign_type', 'daily_budget','licensed_discount', 'total_amount',
	    'cta_btn', 'landing_page_url', 'brand_logo', 'status', 'user_id'
    ];

    protected $casts = [
        'campaign_type' => 'json',
        'licensed_discount' => 'json',
        'video_type' => 'boolean'
    ];

    /**
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query) {
        return $query->where('status', '=', 'active');
    }

    public function ads()
    {
        return $this->belongsToMany(CampaignAd::class, 'campaigns_ads');
    }


    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function AdsViewsLog() {
        return $this->hasMany('\App\Models\CampaignsAdsView','campaign_id','id');
    }
}
