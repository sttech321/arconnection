<?php

namespace App\Services\AdServeService;

use App\Models\Campaign;
use App\Services\AdServeService\Types\AdServeType;
use Carbon\Carbon;

/**
 * Class AdServeService
 * @package App\Services\AdServeService
 */
class AdServeService
{
    /**
     * @var AdServeType
     */
    private $type;

    /**
     * AdServeService constructor.
     * @param AdServeType $type
     */
    public function __construct(AdServeType $type)
    {
        $this->type = $type;
    }

    /**
     * Get next ad up
     * @return AdServeType|null
     */
    public function getNextAd()
    {

        $ad = $this->getNextAdByCurrentCampaign() ?? $this->getNextAdByCurrentAdvertiser();

        if (!$ad) {

            $ad = $this->getNextAdByNearestAdvertiser() ?? $this->getRandomAd();

        }

        return $ad;
    }

    /**
     * Get next ad of the current campaign
     *
     * @return AdServeType|null
     */
    private function getNextAdByCurrentCampaign()
    {
        $campaignId = $this->type->getCampaignId();
        $adId = $this->type->getAdId();

        if ($campaignId && $adId) {
            $campaign = Campaign::where('id', $campaignId)->whereDate('end_date', '>=', Carbon::today()->toDateString())->first();

            if ($campaign) {

                $ad = $campaign->ads()->where('campaign_ads.id', '>', $adId)->first();

                if ($ad) {

                    return $this->getResponse($ad->id, $campaign->id, $this->type->getAdvertiserId());

                }
            }
        }

        return null;
    }

    /**
     * Get next ad by current advertiser
     *
     * @return AdServeType|null
     */
    private function getNextAdByCurrentAdvertiser()
    {
        $advertiserId = $this->type->getAdvertiserId();
        $campaignId = $this->type->getCampaignId();

        if ($advertiserId) {

            $advertiser = \App\User::find($advertiserId);

            if ($advertiser) {

                $campaigns = $advertiser->campaigns()->whereDate('end_date', '>=', Carbon::today()->toDateString())->where('campaigns.id', '>', $campaignId)->get();

                foreach ($campaigns as $campaign) {

                    $ad = $campaign->ads()->first();

                    if ($ad) {

                        return $this->getResponse($ad->id, $campaign->id, $advertiser->id);
                    }
                }
            }
        }

        return null;
    }

    /**
     * @return AdServeType|null
     */
    private function getNextAdByNearestAdvertiser()
    {
        $advertiserId = $this->type->getAdvertiserId();

        if ($advertiserId) {

            $advertisers = \App\User::whereHas("roles", function ($q) {
                $q->where("name", \App\User::ADVERTISER_ROLE);
            })->where('id', '<', $advertiserId)->get();

            foreach ($advertisers as $advertiser) {

                $campaign = $advertiser->campaigns()->whereDate('end_date', '>=', Carbon::today()->toDateString())->first();

                if ($campaign) {

                    $ad = $campaign->ads()->first();

                    if ($ad) {

                        return $this->getResponse($ad->id, $campaign->id, $advertiser->id);
                    }
                }

            }
        }

        return null;
    }

    /**
     * @return AdServeType|null
     */
    private function getRandomAd()
    {
        $advertisers = \App\User::whereHas("roles", function ($q) {
            $q->where("name", \App\User::ADVERTISER_ROLE);
        })->get();

        $shuffledAdvertisers = $advertisers->shuffle();

        $shuffledAdvertisers = $shuffledAdvertisers->all();
        
        foreach ($shuffledAdvertisers as $advertiser) {

            $campaigns = $advertiser->campaigns()->whereDate('end_date', '>=', Carbon::today()->toDateString())->get();

            foreach ($campaigns as $campaign) {

                $ad = $campaign->ads()->first();

                if ($ad) {

                    return $this->getResponse($ad->id, $campaign->id, $advertiser->id);

                }
            }
        }

        return null;
    }

    /**
     * @param int $adId
     * @param int $campaignId
     * @param int $advertiserId
     * @return AdServeType
     */
    private function getResponse(int $adId, int $campaignId, int $advertiserId)
    {
        $this->type->setAdId($adId);
        $this->type->setCampaignId($campaignId);
        $this->type->setAdvertiserId($advertiserId);

        return $this->type;
    }
}
