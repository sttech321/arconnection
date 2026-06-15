<?php

namespace App\Providers;

use App\Models\CampaignAd;
use App\Policies\CampaignAdPolicy;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Laravel\Passport\Passport;
use Illuminate\Support\Facades\Storage;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        'App\Model' => 'App\Policies\ModelPolicy',
        CampaignAd::class => CampaignAdPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {


        $this->registerPolicies();



        Passport::routes();
        Passport::pruneRevokedTokens();
        Passport::tokensExpireIn(Carbon::now()->addDays(150));
        Passport::refreshTokensExpireIn(Carbon::now()->addDays(300));


    //  Passport::loadKeysFrom($filesystem->getAdapter()->getClient()->getObjectUrl('arartisan-auth', $key));


    }
}
