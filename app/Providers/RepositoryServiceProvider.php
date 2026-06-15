<?php

namespace App\Providers;


use App\Repositories\Concretes\CampaignAdsRepository;
use App\Repositories\Concretes\CampaignRepository;
use App\Repositories\Contracts\CampaignAdsRepositoryInterface;
use App\Repositories\Contracts\CampaignRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * The Model Repository mappings for the application.
     * NOTE: Leave these as a strings so that all classes aren't loaded unless needed.
     *
     * @var array
     */
    protected $repoBindings = [
        CampaignRepositoryInterface::class => CampaignRepository::class,
        CampaignAdsRepositoryInterface::class => CampaignAdsRepository::class
    ];

    protected $defer = true;

    public function register()
    {
        foreach($this->repoBindings as $abstract => $concrete) {
            $this->app->bind($abstract, $concrete);
        }
    }

    public function provides()
    {
        return array_keys($this->repoBindings);
    }
}