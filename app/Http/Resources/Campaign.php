<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class Campaign extends JsonResource
{
	private $campaignTypes = [
		1 => 'CPM Only - $20.00 cpm (Cost per 1000 experience views)',
		2 => 'CPM w Aquisition Control - $30 cpm'
	];

	private $licensedDiscounts = [
		1 => '12% Gold - $1518',
		2 => '20% Platinum - $2530'
	];
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'campaign_type' => $this->campaign_type,
	        'campaignTypes' => $this->getCampaignTypes(),
            'daily_budget' => $this->daily_budget,
            'active' => $this->active,
            'licensed_discount' => $this->licensed_discount,
	        'licensedDiscounts' => $this->getLicensedDiscounts(),
            'total_amount' => $this->total_amount,
            'cta_btn' => $this->cta_btn ? Storage::disk(env('FILESYSTEM_DRIVER', 'public'))->url($this->cta_btn) : $this->cta_btn,
            'landing_page_url' => $this->landing_page_url,
            'brand_logo' => $this->brand_logo ? Storage::disk(env('FILESYSTEM_DRIVER', 'public'))->url($this->brand_logo) : $this->brand_logo,
            'hasAds' => (bool) $this->ads->count(),
            'ads' => $this->whenLoaded('ads', CampaignAd::collection($this->ads), []),
            'status' => $this->status
        ];
    }

    private function getCampaignTypes() {
    	$types = [];
    	foreach($this->campaign_type as $type) {
			if (isset($this->campaignTypes[$type]))
				$types[] = $this->campaignTypes[$type];
	    }

	    return $types;
    }

    private function getLicensedDiscounts() {
	    $discounts = [];
	    foreach($this->licensed_discount as $discount) {
		    if (isset($this->licensedDiscounts[$discount]))
			    $discounts[] = $this->licensedDiscounts[$discount];
	    }

	    return $discounts;
    }
}
