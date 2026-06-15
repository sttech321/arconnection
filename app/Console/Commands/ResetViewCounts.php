<?php

namespace App\Console\Commands;

use App\Team;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
class ResetViewCounts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:ResetViewCounts';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset view counts at the beginning of the team subscription';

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
        $teams = Team::whereHas('subscriptions', function($query) {
            $query->whereNull('ends_at');
        })->get();

        foreach ($teams as $team) {
            for ($i = 1; $i < 36; $i++) {
                $billing_day = date('Y-m-d', strtotime('+' . $i . ' months', strtotime($team->subscriptions[0]->created_at)));

                // Today is the billing day
                if ($billing_day == Carbon::now()->format('Y-m-d')) {
                    // i.e: ( 50 [available] + 0 viepack / 500 [plan views] = [0.1 left] )=>  (1 - left) = % consumed
                    if($team->metrics->plan_subscription_views > 0){
                    $team->metrics->percentage_views_consumed = (1 - (($team->metrics->available_subscription_views + $team->metrics->viewpack) / $team->metrics->plan_subscription_views));
                    }
                    // To set the available subscription views to the plan subscription max views (Not carrying subscription)
                    $team->metrics->plan_subscription_views = $team->currentPlan->subscription_views;
                    $team->metrics->available_subscription_views = $team->currentPlan->subscription_views;

                    $team->metrics->available_experiences = $team->currentPlan->subscription_experiences;

                    $team->metrics->save();

                    $this->info('Done for team ' . $team->name . '!');
                    Log::info('ResetViewCounts Ran' . $billing_day );
                }
            }

        }
    }
}
