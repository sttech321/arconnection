<?php

namespace App\Providers;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\ServiceProvider;
use Illuminate\Queue\Events\JobProcessed;
use Illuminate\Queue\Events\JobProcessing;
use Illuminate\Support\Facades\URL;
use Config;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Passport/lcobucci/jwt emits E_USER_DEPRECATED on PHP 7.4+; Laravel converts it to 500.
        error_reporting(E_ALL & ~E_USER_DEPRECATED & ~E_DEPRECATED);

      Queue::before(function (JobProcessing $event) {
          // $event->connectionName
          // $event->job
          // $event->job->payload()
      });
      Queue::after(function (JobProcessed $event) {
           // $event->connectionName
           // $event->job
           // $event->job->payload()
       });

      if(strtolower(Config::get('app.env')) === 'production') {
          URL::forceScheme('https');
      }

      
      $socialite = $this->app->make('Laravel\Socialite\Contracts\Factory');
      $socialite->extend(
          'linkedin2',
          function ($app) use ($socialite) {
              $config = $app['config']['services.linkedin2'];
              return $socialite->buildProvider('App\Providers\LinkedInProvider2', $config);
          }
      );






    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }



}
