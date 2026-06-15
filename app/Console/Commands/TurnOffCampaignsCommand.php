<?php

namespace App\Console\Commands;

use App\Models\Campaign;
use Carbon\Carbon;
use Illuminate\Console\Command;

class TurnOffCampaignsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'campaigns:turn-off-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'turn off campaigns';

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
        Campaign::where(function($q){
            $q->where('status', Campaign::STATUS_ACTIVE);
            $q->where('end_date', '<', Carbon::now());
        })->update([
            'status' => Campaign::STATUS_EXPIRED
        ]);

        $this->info('Expired campaigns have been  turned off');
    }
}
