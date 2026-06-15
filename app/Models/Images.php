<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Images extends Model
{
  protected $dates = [

      'converted_image_for_upload',
  ];

  protected $guarded = [];

  protected $primaryKey = 'id';


  public function images()
  {
      return $this->hasOne('App\Models\Augmentation','image_id');
  }
}
