<?php

namespace App;

use App\User;
use App\Models\Augmentation;
use Laravel\Spark\CanJoinTeams;
use App\Models\TeamSubscription;
use Laravel\Passport\HasApiTokens;
use Illuminate\Support\Facades\Auth;
use Laravel\Spark\User as SparkUser;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Contracts\Auth\Authenticatable;

class User extends SparkUser
{
    use CanJoinTeams, HasApiTokens, Notifiable, HasRoles;

    const ADVERTISER_ROLE = 'advertiser';
    const AUDIENCE_ROLE = 'audience';
    const LICENSED_ROLE = 'licensed';
    const LICENSED_GOLD_ROLE = 'licensed-gold';
    const LICENSED_PLATINUM_ROLE = 'licensed-platinum';
    const EDITOR_ROLE = 'editor';
    const PUBLISHER_ROLE = 'publisher';
    const ADMIN_ROLE = 'admin';


    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
    ];

    /**
     * The attributes excluded from the model's JSON form.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
        'authy_id',
        'country_code',
        'phone',
        'card_brand',
        'card_last_four',
        'card_country',
        'billing_address',
        'billing_address_line_2',
        'billing_city',
        'billing_zip',
        'billing_country',
        'extra_billing_information',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'trial_ends_at' => 'datetime',
        'uses_two_factor_auth' => 'boolean',
    ];

    public function getId()
    {

        return $this->id;
    }

    function augmentation()
    {
        return $this->hasMany('App/Models/Augmentation', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function servedAds()
    {
        return $this->hasMany('App\Models\AdServe', 'user_id', 'id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function campaigns()
    {
        return $this->hasMany('App\Models\Campaign');
    }

    public function licensedUserStats()
    {
        return $this->hasOne('App\Licensed_User_Stats');
          //return $this->hasMany('App\Licensed_User_Stats');
    }

    public function licensed_experiences($user)
    {
      //return (config('enterprise-user-views.'.$user->roles->first()->name.'.experience'));
      return (config('enterprise-user-views.'.$user->roles->last()->name.'.experience'));
    }

    public function licensed_views($user)
    {
        //return (config('enterprise-user-views.'.$user->roles->first()->name.'.views'));
        return (config('enterprise-user-views.'.$user->roles->last()->name.'.views'));
    }

    public function licensed_exp_left($user)
    {
        if (isset($this->licensedUserStats->experiences)) {
            if ((config('enterprise-user-views.'.$user->roles->last()->name.'.experience')) - $this->licensedUserStats->experiences < 0) {
                return 0;
            } else {
                return (config('enterprise-user-views.'.$user->roles->last()->name.'.experience')) - $this->licensedUserStats->experiences;
            }
        } else {
            return 0;
        }


        // if (isset($this->licensedUserStats->experiences)) {
        //     if ((config('enterprise-user-views.'.$user->roles->first()->name.'.experience')) - $this->licensedUserStats->experiences < 0) {
        //         return 0;
        //     } else {
        //         return (config('enterprise-user-views.'.$user->roles->first()->name.'.experience')) - $this->licensedUserStats->experiences;
        //     }
        // } else {
        //     return 0;
        // }


    }

/// changing $user->roles->first()->   to $user->roles->last()->

    public function overageViews($user)
    {
        if (isset($this->licensedUserStats->views)) {
            if ($this->licensedUserStats->views - (config('enterprise-user-views.'.$user->roles->last()->name.'.views')) > 0) {
                return $this->licensedUserStats->views - (config('enterprise-user-views.'.$user->roles->last()->name.'.views'));
            } else {
                return 0;
            }
        } else {
            return 0;
        }
    }

    public function overageExperiences($user)
    {
        if (isset($this->licensedUserStats->experiences)) {
            if ($this->licensedUserStats->experiences - (config('enterprise-user-views.'.$user->roles->last()->name.'.experience')) > 0) {
                return $this->licensedUserStats->experiences - (config('enterprise-user-views.'.$user->roles->last()->name.'.experience'));
            } else {
                return 0;
            }
        } else {
            return 0;
        }
    }

    public function licensed_views_left($user)
    {
        if (isset($this->licensedUserStats->views)) {
            if ((config('enterprise-user-views.'.$user->roles->last()->name.'.views')) - $this->licensedUserStats->views < 0) {
                return 0;
            } else {
                return (config('enterprise-user-views.'.$user->roles->last()->name.'.views')) - $this->licensedUserStats->views;
            }
        } else {
            return 0;
        }
    }

    public function toArray()
    {
        $array = parent::toArray();
        $array['roles'] = $this->getRoleNames();

        return $array;
    }

    public function isEnterprise()
    {
        return $this->hasAnyRole([User::LICENSED_GOLD_ROLE, User::LICENSED_PLATINUM_ROLE]);
    }

    public function isViewable($team)
    {
      return $this->roleOn($team) === 'editor' || $this->roleOn($team) === 'publisher' || $this->ownsTeam($team);
    }


    public function isAdmin()
    {
        return $this->hasAnyRole([User::ADMIN_ROLE]);
    }
    public function teamsSubscription()
    {
        return $this->hasMany(TeamSubscription::class);
    }

    public function validateForPassportPasswordGrant($password)
    {
          if($this->provider === 'facebook' || $this->provider === 'guest' || $this->provider === 'linkedin' )
          {
            Log::info('This Provider- '.$this->provider);
            return true;
          }else{
            return Hash::check($password, $this->password);
          }

    }

}
