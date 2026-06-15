<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class AdServe
 * @package App\Models
 */
class AdServe extends Model
{
    /**
     * @var array
     */
    protected $fillable = [
        'user_id',
        'ad_id',
        'campaign_id',
        'advertiser_id',
        'data'
    ];

    /**
     * @param $value
     */
    public function setDataAttribute($value)
    {
        if ($value) {
            $this->attributes['data'] = json_encode($value);
        }
    }

    /**
     * @param $value
     * @return mixed
     */
    public function getDataAttribute($value)
    {
        if ($value) {

            return json_decode($value);
        }

        return $value;
    }
}
