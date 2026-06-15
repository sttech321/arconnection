<?php

namespace App\Http\Controllers\Api;

use App\User;
use DateTime;
use DatePeriod;
use DateInterval;
use Carbon\Carbon;
use App\Models\Plan;
use App\Models\Viewcount;
use App\Models\Team_count;
use Illuminate\Support\Str;
use App\Licensed_User_Stats;
use App\Models\Augmentation;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Notifications\CanceledSubscriptions;
use Laravel\Spark\Contracts\Repositories\TeamRepository;
use Illuminate\Support\Facades\Log;
//use Illuminate\Queue\InteractsWithQueue;
//use Illuminate\Contracts\Queue\ShouldQueue;


// Track Team Counts as ViewCount are recorded
//-- created at team creation which begins at account created
//   updated on view count- sub change - limit event - invoice date - reset.
// carry over views




class ARViewController extends Controller
{


    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        //$this->middleware('auth', ['except' => ['ExperienceView']]);


        //Friends and Family Extended Views', 'plan_ETaC4Ryu1DeAKZ'
    }

    /*
     |--------------------------------------------------------------------------
     | Experience View Controller
     |--------------------------------------------------------------------------
     |
     | This API controller handles the views as well as the management of Team_Counts
     | validation and loging.
     |
     |
     */
    //public function ExperienceView(Augmentation $augmentation, $augmentation_name, $viewerID, $viewtype)
    public function ExperienceView(Augmentation $augmentation, $augmentation_name, Request $request)
    {
         //Log::info('Request- '.$request.' Name= '. $augmentation_name);

        $experience = Augmentation::where('name', $augmentation_name)->firstOrFail();
        $owner = $experience->team->owner;
        $owner_id = $experience->user_id;
        $data = $request->all();

        // Checking if the team has available views
        if ($owner->isEnterprise()) {
            Licensed_User_Stats::where('user_id', $owner_id)->increment('views');
//write to team count to viewcount table
            $data['augmentation_name'] = $augmentation_name;
            if (Augmentation::where('name', '=', $data['augmentation_name'])->exists()) {
                $data['augmentation_id'] = Augmentation::where('name', $data['augmentation_name'])->first()->id;
            } else {
                return response()->json(['message' => 'rock paper scissor error'], 404);
            }
            $augmentation_id =  $data['augmentation_id'];
            $team_id = Augmentation::where('id', '=', $augmentation_id)->first()->team_id;
            //Way to store the ID of the ARCloud hit
            $data['augmentations_next_uuid']= $team_id;

            //$data['team_counts_id'] = Team_count::where('team_id', '=', $team_id)->first()->id;

//this check happens after a view so it should trigger a vuforia deactivation so that it is not live.
        } else {
            if (!$experience->team->hasAvailableViews()) {
                return response()->json(['message' => 'The team does not have available views'], 404);
            }
        }

        $data['augmentation_name'] = $augmentation_name;
        $data['augmentation_id'] = null;

        if (Augmentation::where('name', '=', $data['augmentation_name'])->exists()) {
            $data['augmentation_id'] = Augmentation::where('name', $data['augmentation_name'])->first()->id;
        } else {
            return response()->json(['message' => 'rock paper scissor error'], 404);
        }

        $augmentation_id =  $data['augmentation_id'];

        $team_id = Augmentation::where('id', '=', $augmentation_id)->first()->team_id;
        //Log::info('TeamID '.$team_id);
        if (!$owner->isEnterprise()) {
            $data['team_counts_id'] = Team_count::where('team_id', '=', $team_id)->first()->id;
        }


        //$data['team_counts_id'] = Team_count::where('team_id', '=', $team_id)->first()->id;
        //$data['viewer_id']=$viewerID;
        //$data['view_type']=$viewertype;

        // these Should be genrated on the mobile side - too do
        //$data['augmentations_next_uuid'] = Str::uuid();
        //$data['augmentations_this_uuid'] = Str::uuid();
        //$data['augmentations_next_uuid'] = null;
        //$data['augmentations_this_uuid'] = null;

        $data['targetid'] = Augmentation::where('id', $data['augmentation_id'])->first()->targetid;
        $controller = app()->make('App\Http\Controllers\ViewcountController');
        $controller->store($data);

        if (!$owner->isEnterprise()) {
            ARViewController::LogTeamExperienceView($data['team_counts_id'], $augmentation_id);
        }

        if ($owner->isEnterprise()) {

            ARViewController::LogEntARView($augmentation_id);
        }



        return response()->json(['message' => 'Success', 'HitData' => $data], 200);
    }





    /*
    |--------------------------------------------------------------------------
    | TeamCounts Controller
    |--------------------------------------------------------------------------
    |
    | This API controller handles the state of Team_Counts incrimented via views.
    | validation,loging and Tracking Team Counts as ViewCount are recorded
    | created at team creation  - which begins at account created
    | updated on view count- sub change - limit event - invoice date - reset.
    | carry over views //prepped for overage logic but not yet implimenting
    |
    |
    */

    //$data['team_subscribed'] KEY //for cancelation creation and update triggers.
    //  'team_subscribed' = null or 0  // no subscriptions
    //  'team_subscribed' = 1  // subscription active
    //  'team_subscribed' = 2  // subscriptions Canceled - Que 30days from start for    arcloud_forced_inactive_date

    //  'team_subscribed' = 3  // usable record     //    ARGroup_forced_inactive_date ran and ARGroup team data is now removable by clean up sceduler.  //


    public function LogTeamCreated($team)
    {
        $owner = User::find($team->owner->id);

        // To avoid showing up the subscription page to new clouds created by enterprise users
        if ($owner->isEnterprise()) {
            $team->trial_ends_at = Carbon::today()->addMonths(48);
            $team->save();

            return false;
        }

        $data['team_id'] = $team->id;
        $data['team_subscribed'] = !$team->onGenericTrial();

        // To set trial_ends_at to today to new clouds (Only the first cloud will have the free trial)
        if ($owner) {
            if ($owner->has_used_free_trial && !$owner->isEnterprise()) {
                $team->trial_ends_at = Carbon::now();
                $team->save();
            }
        }

        if ($team->onGenericTrial()) {
            $data['plan_subscription_views'] = 100;
            $data['available_subscription_views'] = 100;
            $data['subscription_experiences_limit'] = 2;
            $data['subscription_invitations_limit'] = 1;
            $data['available_experiences'] = 2;
            $data['available_invitations'] = 1;
        }

        $data['total_subscription_views_counted'] = 0;
        $data['total_subscription_views_weektodate'] = 0;

        //incriment from edit - proccess or update ar
        $data['augmentation_times_updated'] = 0;

        $controller = app()->make('App\Http\Controllers\TeamCountController');
        $controller->store($data);

        return response()->json(['message' => 'Success', 'TeamCreated' => $team], 200);
    }

    /**
     * New team subscription. Team count fields are filled up with the plan information
     *
     * @param Team $team
     *
     */
    public function LogTeamSubscribed($team)
    {
        $plan = Plan::where('stripe_plan', $team->current_billing_plan)->first();
        $counts_id = Team_count::where('team_id', '=', $team->id)->first()->id;

        if ($plan) {
            $data['team_subscribed'] = 1;
            $data['plan_subscription_views'] = $plan->subscription_views;
            $data['available_subscription_views'] = $plan->subscription_views;
            $data['total_subscription_views_counted'] = 0;
            $data['total_subscription_views_weektodate'] = 0;
            $data['team_sub_changed'] = 1;
            $data['subscription_experiences_limit'] = $plan->subscription_experiences;
            $data['available_experiences'] = $plan->subscription_experiences;
            $data['subscription_invitations_limit'] = $plan->members;
            $data['available_invitations'] = $plan->members;
            //$data['subscribed_view_cost'] = $plan->price / $plan->subscription_views;

            $controller = app()->make('App\Http\Controllers\TeamCountController');
            $controller->update($counts_id, $data);
            //Log::info('LogTeamSubscribed Ran' . $data );
            return response()->json(['message' => 'Success'], 200);
        }

        return response()->json(['message' => 'Something went wrong!'], 400);
    }

    /**
     * Team subscription. Team count fields are filled up with the plan information
     *
     * @param Team $team
     *
     */
    public function LogTeamSubscriptionUpdate($team)
    {
        $plan = Plan::where('stripe_plan', $team->current_billing_plan)->first();
        $counts_id = Team_count::where('team_id', '=', $team->id)->first()->id;

        if ($plan) {
            $data['team_subscribed'] = 1;
            $data['plan_subscription_views'] = $plan->subscription_views;
            $data['available_subscription_views'] = $plan->subscription_views;
            $data['total_subscription_views_counted'] = 0;
            $data['total_subscription_views_weektodate'] = 0;
            $data['team_sub_changed'] = 1;
            $data['subscription_experiences_limit'] = $plan->subscription_experiences;
            $data['available_experiences'] = $plan->subscription_experiences;
            $data['subscription_invitations_limit'] = $plan->members;
            $data['available_invitations'] = $plan->members;
            //$data['subscribed_view_cost'] = $plan->price / $plan->subscription_views;

            $controller = app()->make('App\Http\Controllers\TeamCountController');
            $controller->update($counts_id, $data);
            //Log::info('LogTeamSubscriptionUpdate Ran' . implode($data) );

            return response()->json(['message' => 'Success'], 200);
        }

        return response()->json(['message' => 'Something went wrong!'], 400);
    }

    /*
       |--------------------------------------------------------------------------
       |  Subscription Canceled
       |--------------------------------------------------------------------------
       |
       |
       |
       */
    public function LogTeamSubscriptionCancelled($team)
    {

        // get renew date and store
        //if reengaged the above will be reset during update
        // to do... run a hrly sheduled job to process all dates IF in Range
        // KEY //for cancelation creation and update triggers.
        //  'team_subscribed' = null or 0  // no subscription
        //  'team_subscribed' = 1  // subscription active
        //  'team_subscribed' = 2  // subscriptions Canceled -Set end date to 'arcloud_forced_inactive_date'
        //  'team_subscribed' = 3  //CANCEL Completed     //    arcloud_forced_inactive_date ran and ARCloud team data is now removable by clean up Job.  //

        //$data['team_id'] = $team->id;
        $counts_id = Team_count::where('team_id', '=', $team->id)->first()->id;
        $data['team_subscribed'] = 2;
        $data['arcloud_forced_inactive_date'] = $team->subscriptions[0]->ends_at;
        $controller = app()->make('App\Http\Controllers\TeamCountController');
        $controller->InitARCloudCancel($data, $counts_id);

        if ($team->owner) {
            $team->owner->notify(new CanceledSubscriptions($team));
        }

        return response()->json(['message' => 'Success', 'SubscriptionCancelled' => $team], 200);
    }



    public function LogUserInvitedToTeam($team)
    {
        $data['team_id'] = $team->id;
        //
        $controller = app()->make('App\Http\Controllers\TeamCountController');
        //           $controller->updateInvites($data);

        return response()->json(['message' => 'Success', 'UserInvitedToTeam' => $team], 200);
    }

    /*
         |--------------------------------------------------------------------------
         | Hit Counter
         |--------------------------------------------------------------------------
         |
         | Team_Counts incrimented via viewcount.
         |
         */

    public function LogTeamExperienceView($id, $augmentation_id)
    {

        $controller = app()->make('App\Http\Controllers\TeamCountController');
        $controller->UpdateHitCounter($id, $augmentation_id);
    }
    public function LogEntARView($augmentation_id)
    {

        $controller = app()->make('App\Http\Controllers\TeamCountController');
        $controller->UpdateEntARHitCounter($augmentation_id);
    }


    protected function thisDayNextMonth($date)
    {
        $begin = new DateTime($date);

        $lastDayInterval = DateInterval::createFromDateString('last day of next month');

        $monthInterval = new DateInterval('P1M');

        $lastDays = new DatePeriod(
            clone $begin,
            $lastDayInterval,
            12,
            DatePeriod::EXCLUDE_START_DATE
        );

        $addedMonthDays = new DatePeriod(
            clone $begin,
            $monthInterval,
            12,
            DatePeriod::EXCLUDE_START_DATE
        );

        $lastDaysArray = array();

        foreach ($lastDays as $lastDay) {
            $lastDaysArray[] = $lastDay;
        }

        $addedMonthDaysArray = array();

        foreach ($addedMonthDays as $addedMonthDay) {
            $addedMonthDaysArray[] = $addedMonthDay;
        }

        for ($i = 0; $i < 12; $i++) {
            if ($addedMonthDaysArray[$i] > $lastDaysArray[$i]) {
                return $lastDaysArray[$i]->format('Y-m-d H:i:s') . PHP_EOL;
            } else {
                return $addedMonthDaysArray[$i]->format('Y-m-d H:i:s') . PHP_EOL;
            }
        }
    }

    public function getNextMonthBilling($created_at)
    {
        for ($i = 0; $i < 35; $i++) {
            $next_month_from_creation = date('Y-m-d H:i:s', strtotime('+' . $i . ' months', strtotime($created_at)));

            $next_billing_date_next_month = $this->thisDayNextMonth($next_month_from_creation);

            if ($next_billing_date_next_month >= date('Y-m-d H:i:s')) {
                return $next_billing_date_next_month;
            }
        }

        return false;
    }

    /**
     * Deactivate temporarily the team counts
     *
     * @param  Team  $team
     * @return none
     */
    public function deactivateTeamCount($team)
    {
        if (count($team->subscriptions) > 0) {
            $next_month_billing = $this->getNextMonthBilling($team->subscriptions[0]->created_at);

            $data['arcloud_sub_reactivate_date'] = $next_month_billing;
            $data['arcloud_active_state'] = false;
            $data['arcloud_reactivate_state_message'] = 'This subscription has been temporarily deactivated because it has reached the 100% of available subscriptions views';

            $team->metrics->update($data);
        }
    }

    /**
     * Deactivate team experiences (augmentations)
     *
     * @param  Team  $team
     * @return none
     */
    public function deactivateTeamExperiences($team)
    {
        Augmentation::where('team_id', $team->id)->update(['active' => 'false']);
    }

    /**
     * Reactivate team experiences (augmentations)
     *
     * @param  Team  $team
     * @return none
     */
    public function reactivateTeamExperiences($team)
    {
        Augmentation::where('team_id', $team->id)->update(['active' => 'true']);
    }


    /**
     * Log 80% Email sent to sub_overage_change_date (for now) to only send once - we check and clean up date in a reset 80%email function
     *
     * @param  Team  $team
     * @return none
     */
    public function log80PercentEmailSent($team)
    {
        if (count($team->subscriptions) > 0) {
            $next_month_billing = $this->getNextMonthBilling($team->subscriptions[0]->created_at);
            $data['sub_overage_change_date'] = $next_month_billing;
            $team->metrics->update($data);
        }
    }

        /**
         * we check if current date is => the set date  and set sub_overage_change_date to null
         *
         * @param  Team  $team
         * @return none
         */
        public function reset80PercentEmailSent($team, $date)
        {
                $date = date('Y-m-d H:i:s', strtotime($date));

                if ($date <= date('Y-m-d H:i:s')) {
                  $data['sub_overage_change_date'] = null;
                  $team->metrics->update($data);
                }

            }








}
