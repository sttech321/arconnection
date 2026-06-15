<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
  protected $dates = [
      'converted_for_downloading_at',
      'converted_for_streaming_at',
  ];

  protected $guarded = [];

  protected $primaryKey = 'id';


  public function video()
  {
      return $this->hasOne('App\Models\Augmentation','video_id');
  }
}
