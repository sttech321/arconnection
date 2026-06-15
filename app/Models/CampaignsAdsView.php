<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignsAdsView extends Model
{

    protected $fillable = [
        'parent_user', 'campaign_id', 'campaign_ad_id'
    ];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function ads()
    {
        return $this->belongsToMany(CampaignAd::class, 'campaigns_ads');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function campaigns() {
        return $this->belongsToMany(Campaign::class, 'campaigns');
    }

    /**
     * @param int $user_id
     * @param int $campaign_id
     * @param int $campaign_ad_id
     * @return App\Models\CampaignsAdsView
     */
    public static function recordAdView(int $user_id, int $campaign_id, int $campaign_ad_id) {
        return CampaignsAdsView::create([
            'user_id'        => $user_id,
            'campaign_id'    => $campaign_id,
            'campaign_ad_id' => $campaign_ad_id
        ]);
    }
}
