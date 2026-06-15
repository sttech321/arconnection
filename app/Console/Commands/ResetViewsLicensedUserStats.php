<?php

namespace App\Console\Commands;

use App\Licensed_User_Stats;
use Illuminate\Console\Command;
use Carbon\Carbon;

class ResetViewsLicensedUserStats extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:ResetViewsLicensed';

    /**
     * The console command description.
     *
     * @var stringP
     */
    protected $description = 'Reset licensed user stats (views)';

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
        $userStats = Licensed_User_Stats::all();

        foreach ($userStats as $userStat) {
            for ($i = 1; $i < 36; $i++) {
                $billing_day = date('Y-m-d', strtotime('+' . $i . ' months', strtotime($userStat->created_at)));

                // Today is the billing day
                if ($billing_day == Carbon::now()->format('Y-m-d')) {
                    $this->info('Done for user '. $userStat->user_id);
                    $userStat->views = 0;
                    $userStat->save();
                }
            }
        }
    }
}
