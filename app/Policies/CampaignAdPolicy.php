<?php

namespace App\Policies;

use App\User;
use \App\Models\CampaignAd;
use Illuminate\Auth\Access\HandlesAuthorization;

class CampaignAdPolicy
{
    use HandlesAuthorization;

    public function index(User $user)
    {
        //
    }

    /**
     * Determine whether the user can view the campaign ad.
     *
     * @param  \App\User  $user
     * @param  \App\CampaignAd  $campaignAd
     * @return mixed
     */
    public function view(User $user, CampaignAd $campaignAd)
    {   
        return $campaignAd->user_id  == request()->user()->id;
    }

    /**
     * Determine whether the user can create campaign ads.
     *
     * @param  \App\User  $user
     * @return mixed
     */
    public function create(User $user)
    {
        //
    }

    /**
     * Determine whether the user can update the campaign ad.
     *
     * @param  \App\User  $user
     * @param  \App\CampaignAd  $campaignAd
     * @return mixed
     */
    public function update(User $user, CampaignAd $campaignAd)
    {
        return $campaignAd->user_id  == request()->user()->id;
    }

    /**
     * Determine whether the user can delete the campaign ad.
     *
     * @param  \App\User  $user
     * @param  \App\CampaignAd  $campaignAd
     * @return mixed
     */
    public function delete(User $user, CampaignAd $campaignAd)
    {
        return $campaignAd->user_id  == request()->user()->id;
    }

    /**
     * Determine whether the user can restore the campaign ad.
     *
     * @param  \App\User  $user
     * @param  \App\CampaignAd  $campaignAd
     * @return mixed
     */
    public function restore(User $user, CampaignAd $campaignAd)
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the campaign ad.
     *
     * @param  \App\User  $user
     * @param  \App\CampaignAd  $campaignAd
     * @return mixed
     */
    public function forceDelete(User $user, CampaignAd $campaignAd)
    {
        //
    }
}
