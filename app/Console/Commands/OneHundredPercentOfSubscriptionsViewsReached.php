<?php

namespace App\Console\Commands;

use App\Models\Augmentation;
use App\Models\Team_count;
use Laravel\Spark\Team;
use Illuminate\Console\Command;
use App\Notifications\OneHundredPercentOfAvailableSubscriptionsViewsReached;
use App\Team as AppTeam;
use VWS;

class OneHundredPercentOfSubscriptionsViewsReached extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:OneHundredPercentOfSubscriptionsViewsReached';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Notification and experiences deactivation when the team has reached 100% of available subscriptions views';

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
        $config = config('vws');
        $vws = VWS::create($config);

        $teams = AppTeam::whereHas('metrics')->get();

        foreach ($teams as $team) {
            //check for any actives
            if (count($team->augmentations) > 0) {

                $active_ids = Augmentation::where('team_id', $team->id && 'active' == 'true')->pluck('targetid');
              if (count($active_ids) > 0){

              if ($this->hasReachedOneHundredPercentOfAvailableSubscriptionViews($team->metrics)) {


                  $this->info('The team ' . $team->name . ' has reached 100% of available subscription views');

                  if ($team->owner) {
                      $team->owner->notify(new OneHundredPercentOfAvailableSubscriptionsViewsReached($team));
                  }
                  sleep(5);

                  // Deactivating Vuforia targets
                  if (count($team->augmentations) > 0) {
                      $targets_ids = Augmentation::where('team_id', $team->id)->pluck('targetid');

                      foreach ($targets_ids as $vuforia_target_id) {
                          if (isset($vuforia_target_id)) {
                              $result = $vws->updateTarget(
                                  $vuforia_target_id,
                                  [
                                      'active' => false
                                  ]
                              );

                              $this->info('Target ' . $vuforia_target_id . ' deactivation status: ' . $result['status']);
                          }
                      }
                  }

                  // Deactivate team counts
                  $controller = app()->make('App\Http\Controllers\Api\ARViewController');
                  $controller->deactivateTeamCount($team);

                  // Deactivate team's experiences
                  $controller->deactivateTeamExperiences($team);

                  // we need to add a table that stores an array of the active experiences IDs at time of deactivation
                  //and use that array in the reactivate Cron Job so ONLY the exsperiences that we initially active experiences
                  // this insures brands that have manually deactivate experiences are restored to that state.
              }
            }

          }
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

        //return (($team_count->available_subscription_views + $team_count->viewpack) / $team_count->plan_subscription_views) == 0 ? true : false;
    }
}
