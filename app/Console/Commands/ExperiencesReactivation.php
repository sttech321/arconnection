<?php

namespace App\Console\Commands;

use App\Team;
use Carbon\Carbon;
use Illuminate\Console\Command;
use VWS;
use App\Models\Augmentation;
use Illuminate\Support\Facades\Log;

class ExperiencesReactivation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:ExperiencesReactivation';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reactivates Vuforia team targets that were deactivated. Reactivation at the beginning of the billing cycle';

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
      Log::info('80% of available views Ran ');

        $config = config('vws');
        $vws = VWS::create($config);

        $teams = Team::whereHas('metrics', function ($query) {
            $query->whereDate('arcloud_sub_reactivate_date', Carbon::now()->format('Y-m-d'));
        })->get();

        foreach ($teams as $team) {
            // Activating Vuforia targets
            $targets_ids = Augmentation::where('team_id', $team->id)->pluck('targetid');

            foreach ($targets_ids as $vuforia_target_id) {
                $result = $vws->updateTarget(
                    $vuforia_target_id,
                    [
                        'active' => true
                    ]
                );

                $this->info('Target ' . $vuforia_target_id . ' activation status: ' . $result['status']);

                $response = json_decode($result['body']);

                if ($result['status'] == 200) {
                    $team->metrics->arcloud_reactivate_state_message = $response->result_code;
                } else {
                    $team->metrics->arcloud_reactivate_error = $response->result_code;
                }

            }

            $team->metrics->arcloud_active_state = true;
            $team->metrics->arcloud_force_inactive = null;
            $team->metrics->arcloud_forced_inactive_date = null;
            $team->metrics->arcloud_sub_reactivate_date = null;
            $team->metrics->save();

            // Activate team's experiences
            $controller = app()->make('App\Http\Controllers\Api\ARViewController');
            $controller->reactivateTeamExperiences($team);

            $this->info('Done for team ' . $team->name . '!');
        }
    }
}
