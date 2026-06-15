<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Audios extends Model
{
  protected $dates = [
      'converted_audio_for_upload',

  ];

  protected $guarded = [];

  protected $primaryKey = 'id';


  public function audios()
  {
      return $this->hasOne('App\Models\Augmentation','audio_id');
  }
}
