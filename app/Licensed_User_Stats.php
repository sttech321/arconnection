<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Licensed_User_Stats extends Model
{
    protected $table='licensed_users_stats';

    protected $fillable = [
        'user_id',
        'experiences',
        'views'
    ];


    public function user()
    {
        return $this->belongTo(User::class, 'id');
    }
}
