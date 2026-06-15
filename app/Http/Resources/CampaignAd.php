<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class CampaignAd extends JsonResource
{
    private $types = [
        1 => '16x9 Landscape HD Video',
        2 => 'Transparent landscape Video (prepared for transparency)'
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
            'type' => $this->type,
            'typeName' => $this->types[$this->type],
            'hasCampaigns' => (bool) $this->campaigns_count,
            'video_url' => Storage::disk('s3')->url($this->video_url),
            'call_to_action_url' => $this->call_to_action_url,
        ];
    }
}
