<?php

namespace App\Console\Commands;

use App\Models\Augmentation;
use App\Team;
use Carbon\Carbon;
use Illuminate\Console\Command;
use VWS;

class CheckCanceledSubscriptions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:CheckCanceledSubscriptions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Checks for cancelled subscriptions to run the deactivation on all AR targets but not until on the subscription end date';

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
        
        $controller = app()->make('App\Http\Controllers\Api\ARViewController');

        $teams = Team::wherehas('subscriptions', function ($query) {
            $query->whereDate('ends_at', Carbon::today());
        })->get();

        foreach ($teams as $team) {
            // Deactivate team's experiences
            $controller->deactivateTeamExperiences($team);

            // Deactivating Vuforia
            $targets_ids = Augmentation::where('team_id', $team->id)->pluck('targetid');

            foreach ($targets_ids as $vuforia_target_id) {
                $result = $vws->updateTarget(
                    $vuforia_target_id,
                    [
                        'active' => false
                    ]
                );

                $this->info('Target ' . $vuforia_target_id . ' activation status: ' . $result['status']);
            }

            // Set the Reactivation Date to one month for today
            $team->metrics->arcloud_sub_reactivate_date = Carbon::today()->addMonths(1);
            $team->metrics->save();

            $this->info('Done for team ' . $team->name . '!');
        }
    }
}
