<?php

namespace App\Console\Commands;

use App\Models\Augmentation;
use App\Team;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CheckInactiveTrialCloud extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:CheckInactiveTrialCloud';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Checks clouds that do not have a valid subscription and do not have augmentations after 30 days of end trial';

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
        $teams = Team::whereNotNull('trial_ends_at')->get();

        foreach ($teams as $team) {
            if (date('Y-m-d', strtotime('+1 months', strtotime($team->trial_ends_at))) == Carbon::now()->format('Y-m-d')) {
                if (count($team->augmentations) == 0) {
                    $this->info('Delete ' . $team->name);
                    $team->delete();
                }
            }
        }
    }
}
