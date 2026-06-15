<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\Resource;
use App\Http\Requests;
class PullExpResource extends Resource
{
  /**
   * Transform the resource into an array.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return array
   */
  public function toArray($request)
  {
      return [


          // 'id' => $this->id,
          // 'name'=> $this->name,
          // 'metafilepath' => $this->metafilepath,
          // 'discription' => $this->discription,
          // 'armode' => $this->armode,
          // 'target_image_url' => $this->live_target_display,

          'name' => $this->name,
          'armode' => $this->armode,
          'target_image_url' => $this->target_image_url,
          'live_video_url' => $this->live_video_url,
          'live_audio_url' => $this->live_audio_url,
          'bundle_name' => $this->bundle_name,
          'live_bundle_ios' => $this->live_bundle_ios,
          'live_bundle_android' => $this->live_bundle_android,
          'live_arlogo' => $this->live_arlogo,
          'landing_page_url' => $this->landing_page_url,
          'live_cta' => $this->live_cta,
          'flip' => $this->flip,
          'alpha_vid' => $this->alpha_vid,
          'touch_action' => $this->touch_action,
          'discription' => $this->discription,
          'active' => $this->active,
          'ad'=> $this->ad,
          'f1'=> $this->f1,
          'f2'=> $this->f2,
          'f3'=> $this->f3,
          'f4'=> $this->f4,
          'f5'=> $this->f5,
          'f6'=> $this->f6,
          'f7'=> $this->f7,
          'f8'=> $this->f8,
          'f9'=> $this->f9,
          'f10'=> $this->f10,


      ];
  }
}
