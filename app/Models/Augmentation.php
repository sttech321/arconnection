<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Spark\Spark;
class Augmentation extends Model
{


    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'augmentations';

    /**
    * The database primary key value.
    *
    * @var string
    */
    protected $primaryKey = 'id';

    /**
     * Attributes that should be mass-assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'armode',
        'user_id',
        'team_id',
        'target_image_url',
        'target_image_orig',
        'video_url',
        'audio_url',
        'bundle_name',
        'ios_package_url',
        'android_package_url',
        'ar_logo_url',
        'landing_page_url',
        'cta_btn_url',
        'searchable',
        'flip',
        'active',
        'alpha_vid',
        'touch_action',
        'discription',
        'category_id',
        'targetid',
        'rating',
        'size',
        'added_date',
        'updated_date',
        'vname',
        'metafilepath',
        'live_video_url',
        'live_bundle_ios',
        'live_bundle_android',
        'live_arlogo',
        'live_cta',
        'live_target_display',
        'as3folder',
        'video_id',
        'target_id',
        'audio_id',
        'bundle_id',
        'image_id',
        'count_id',
        'search_id',
        'logo_id',
        'cta_id',
        'iosbundle_id',
        'andBundle_id',
        'live_audio_url',
        'status',
        'is_onReco',
        'reco_view_count',
        'ad',
        'f1',
        'f2',
        'f3',
        'f4',
        'f5',
        'f6',
        'f7',
        'f8',
        'f9',
        'f10',
        // 'team_id',
        // 'team_ARcreator_id',
        // 'is_subscribed',
        // 'live_target_thumb',
        // 'live_video_length',
        // 'live_video_thumb',
        // 'vertical_video',
        // 'flaggedContent',
        // 'banned',
        // 'actual_gps_long',
        // 'actual_gps_lat',
        // 'ar_gps_long',
        // 'ar_gps_lat',
        // 'virtual_gps_long',
        // 'virtual_gps_lat',
        'showcase_active',
        'showcase_rank',
        // 'showcase_view_count',
        // 'device_test_view_count',
        // 'deviceTestingToken',
        // 'support_id',
        // 'whitelabel_creator_id'
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = ['created_at', 'updated_at'];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [];

    /**
     * Get the user for this model.
     */
    public function user()
    {
        return $this->hasOne('App\User','user_id');
    }

    public function video()
    {
        return $this->belongsTo('App\Models\Video','video_id');
    }

    public function audio()
    {
        return $this->belongsTo('App\Models\Audios','audio_id');
    }

    public function images()
    {
        return $this->belongsTo('App\Models\Images','image_id');
    }

    public function viewcount()
    {
        return $this->belongsTo('App\Models\ViewCount','reco_view_count');
    }

    public function team()
    {
        return $this->belongsTo(Spark::teamModel(), 'team_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    // public function support()
    // {
    //     return $this->belongsTo('App\Models\Support','support_id');
    // }
    // public function whitelabel_creator()
    // {
    //     return $this->belongsTo('App\Models\Whitelabel_creator','whitelabel_creator_id');
    // }
    //

     /**
      * Get the  team.
      */
     // public function team()
     // {
     //     return $this->hasOne(Spark::userModel(), 'team_id');
     // }





    /**
     * Set the added_date.
     *
     * @param  string  $value
     * @return void
     */
    // public function setAddedDateAttribute($value)
    // {
    //     $this->attributes['added_date'] = !empty($value) ? date($this->getDateFormat(), strtotime($value)) : null;
    // }

    /**
     * Set the updated_date.
     *
     * @param  string  $value
     * @return void
     */
    // public function setUpdatedDateAttribute($value)
    // {
    //     $this->attributes['updated_date'] = !empty($value) ? date($this->getDateFormat(), strtotime($value)) : null;
    // }

    /**
     * Get catagory in array format
     *
     * @param  string  $value
     * @return array
     */
      public function getCatagoryAttribute($value)
      {
         return json_decode($value) ?: [];
      }

    /**
     * Get added_date in array format
     *
     * @param  string  $value
     * @return array
     */
    // public function getAddedDateAttribute($value)
    // {
    //     return date('j/n/Y', strtotime($value));
    // }

    /**
     * Get updated_date in array format
     *
     * @param  string  $value
     * @return array
     */
  //  public function getUpdatedDateAttribute($value)
  // {
  //      return date('j/n/Y', strtotime($value));
  // }

}
