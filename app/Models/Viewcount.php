<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Viewcount extends Model
{
  /**
   * The database table used by the model.
   *
   * @var string
   */
  protected $table = 'viewcounts';

  /**
  * The database primary key value.
  *
  * @var string
  */
  protected $primaryKey = 'id';



  public function augmentation()
  {
      return $this->hasOne('App\Models\Augmentation','id');
  }

  public function Team_count()
  {
      return $this->hasOne('App\Models\Team_count','id');
  }


  protected $fillable = [
        'augmentation_name',
        'augmentation_id',
        'team_counts_id',
        'augmentations_this_uuid',
        'augmentations_next_uuid',
        'targetid',
        'viewer_id',
        'viewer_role',
        'view_type',
        ];
}


// $table->increments('id');
// $table->timestamps();
// $table->integer('augmentation_id')->unsigned()->nullable()->index();
// //initialize  we have one record per augmentation -created when the AR is published or Pushed.
// // we fill in the needed data to check for -team, team counts, and log creator and sub state
// //these should be pulled and set at the beginning one record per AR updated - on view - on webhook - on edit- and on sub change event
// $table->integer('team_counts_id')->unsigned()->nullable()->index();
//
// $table->uuid('augmentations_this_uuid')->nullable();
// $table->uuid('augmentations_next_uuid')->nullable();
//
// $table->string('augmentation_name')->nullable();
// $table->string('targetid')->nullable();
//
// //overage spacific this should never be true at this hit level
// //$table->boolean('augmentation_deleted')->nullable();
//
// //$table->datetime('deleted_date')->nullable();
//
// $table->integer('viewer_id')->nullable();
// $table->string('viewer_role')->nullable();
// $table->string('view_type')->nullable();
