<?php

namespace App\Console\Commands;

use App\Notifications\EigthyPercentOfExperiencesReached as EigthyPercentOfExperiencesReachedNotification;
use App\Team;
use Carbon\Carbon;
use Illuminate\Console\Command;

class EigthyPercentOfExperiencesReached extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:EigthyPercentOfExperiencesReached';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Notification when the team has reached 80% of available experiences';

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
        // Handling active subscriptions or active free trial period
        $teams = Team::whereHas('metrics')
            ->where(function ($query) {
                $query->whereHas('subscriptions', function($query) {
                    $query->whereNull('ends_at');
                })
                    ->orWhere('trial_ends_at', '>=', Carbon::now());
            })
            ->get();

        foreach ($teams as $team) {
            if ($this->hasReachedEigthyPercentOfAvailableExperiences($team->metrics)) {
                if ($team->owner) {
                    $team->owner->notify(new EigthyPercentOfExperiencesReachedNotification($team));
                }

                $this->info('Done for team ' . $team->name . '!');
            }
        }
    }

    /**
     * Check if the team has reached 80% of available experiences
     *
     * @param  Team_count  $team_count
     * @return boolean
     */
    public function hasReachedEigthyPercentOfAvailableExperiences($team_count)
    {
        if (!isset($team_count->available_experiences) || !isset($team_count->subscription_experiences_limit)) {
            return false;
        }

        $percentage = $team_count->available_experiences / $team_count->subscription_experiences_limit;

        return ($percentage <= 0.20) ? true : false;
    }
}
