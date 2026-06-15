<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        Commands\TurnOffCampaignsCommand::class
    ];

    /**
     * Define the application's command schedule. Here we setup cron jobs for accounting
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('spark:kpi')->dailyAt('23:55');
        $schedule->command('campaigns:turn-off-expired')->daily();
        $schedule->command('command:OneHundredPercentOfSubscriptionsViewsReached')->hourly();
        $schedule->command('command:ExperiencesReactivation')->hourly();
        $schedule->command('command:EigthyPercentOfSubscriptionsViewsReached')->hourly();
        $schedule->command('command:CheckCanceledSubscriptions')->hourly();
        $schedule->command('command:MoveAugmentationContentAfter30daysSubCanceled')->daily();
        $schedule->command('command:ResetViewCounts')->everyFiveMinutes();
        $schedule->command('command:CheckInactiveTrialCloud')->daily();
        //$schedule->command('command:EigthyPercentOfExperiencesReached')->hourly();
        $schedule->command('command:ResetViewsLicensed')->daily();
        // $schedule->command('inspire')
        //          ->hourly();
      //  everyFiveMinutes
      //->everyMinute();
      //->everyFifteenMinutes();
      //https://laravel.com/docs/5.6/scheduling
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
