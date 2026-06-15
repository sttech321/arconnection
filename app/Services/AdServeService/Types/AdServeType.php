<?php

namespace App\Services\AdServeService\Types;

class AdServeType
{
    /**
     * @var int|null
     */
    private $campaignId;
    /**
     * @var int|null
     */
    private $advertiserId;
    /**
     * @var int|null
     */
    private $adId;

    /**
     * @return int
     */
    public function getCampaignId()
    {
        return $this->campaignId;
    }

    /**
     * @param int $campaignId
     */
    public function setCampaignId(int $campaignId)
    {
        $this->campaignId = $campaignId;
    }

    /**
     * @return int|null
     */
    public function getAdvertiserId()
    {
        return $this->advertiserId;
    }

    /**
     * @param int $advertiserId
     */
    public function setAdvertiserId(int $advertiserId)
    {
        $this->advertiserId = $advertiserId;
    }

    /**
     * @return int|null
     */
    public function getAdId()
    {
        return $this->adId;
    }

    /**
     * @param int $adId
     */
    public function setAdId(int $adId)
    {
        $this->adId = $adId;
    }

    /**
     * @param object $data
     */
    public function setData(object $data)
    {
        if (isset($data->campaign_id)) $this->setCampaignId($data->campaign_id);
        if (isset($data->ad_id)) $this->setAdId($data->ad_id);
        if (isset($data->advertiser_id)) $this->setAdvertiserId($data->advertiser_id);
    }
}
