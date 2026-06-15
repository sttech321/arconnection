<?php

namespace App\Console\Commands;

use App\Models\Team_count;
use Laravel\Spark\Team;
use Illuminate\Console\Command;
use App\Notifications\EigthyPercentOfAvailableSubscriptionsViewsReached;
use Illuminate\Support\Facades\Log;
use App\Team as AppTeam;

class EigthyPercentOfSubscriptionsViewsReached extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:EigthyPercentOfSubscriptionsViewsReached';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Notification when the team has reached 80% of available subscriptions views';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $teams = AppTeam::whereHas('metrics')->get();
        Log::info('80% of available subscriptions views Ran ');


        foreach ($teams as $team) {
          // if($team->metrics->sub_overage_change_date == null){
            // Log::info('date is Null ');
            // Log::info('reached80 '. $this->hasReachedEigthyPercentOfAvailableSubscriptionViews($team->metrics));
            // Log::info('has not reached100 '. !$this->hasReachedOneHundredPercentOfAvailableSubscriptionViews($team->metrics));
          // }

            if ($this->hasReachedEigthyPercentOfAvailableSubscriptionViews($team->metrics)
            && !$this->hasReachedOneHundredPercentOfAvailableSubscriptionViews($team->metrics)
            && $team->metrics->sub_overage_change_date == null) {

                if ($team->owner) {
                    $team->owner->notify(new EigthyPercentOfAvailableSubscriptionsViewsReached($team));
                }

                $this->info('Done for team ' . $team->name . '!');
                $controller = app()->make('App\Http\Controllers\Api\ARViewController');
                $controller->log80PercentEmailSent($team);
            }else{
              // check if non null sub_overage_change_date is +> current date
              if(!$team->metrics->sub_overage_change_date == null){
                $date = $team->metrics->sub_overage_change_date;
                $controller = app()->make('App\Http\Controllers\Api\ARViewController');
                $controller->reset80PercentEmailSent($team, $date);
              }

            }
        }
    }

    /**
     * Check if the team has reached 80% of available subscriptions views
     *
     * @param  Team_count  $team_count
     * @return boolean
     */
    public function hasReachedEigthyPercentOfAvailableSubscriptionViews($team_count)
    {
        if (!isset($team_count->available_subscription_views) || !isset($team_count->plan_subscription_views)) {
            return false;
        }
    //  if (($team_count->plan_subscription_views == 0 && $team_count->viewpack == 0) || ($team_count->available_subscription_views + $team_count->viewpack) == 0)
        if($team_count->plan_subscription_views != 0){
        return (($team_count->available_subscription_views + $team_count->viewpack) / $team_count->plan_subscription_views) <= 0.20  ? true : false;
       }

    }

    /**
     * Check if the team has reached 100% of available subscriptions views
     *
     * @param  Team_count  $team_count
     * @return boolean
     */
    public function hasReachedOneHundredPercentOfAvailableSubscriptionViews($team_count)
    {
      if (!isset($team_count->available_subscription_views) || !isset($team_count->plan_subscription_views)) {
          return false;
      }
      if (($team_count->plan_subscription_views ==0 && $team_count->viewpack == 0) || ($team_count->available_subscription_views + $team_count->viewpack) == 0) {
          return true;
      }
        // if (!isset($team_count->available_subscription_views) || !isset($team_count->plan_subscription_views)) {
        //     return false;
        // }
        //
        // return (($team_count->available_subscription_views + $team_count->viewpack) / $team_count->plan_subscription_views) == 0 ? true : false;
    }
}
