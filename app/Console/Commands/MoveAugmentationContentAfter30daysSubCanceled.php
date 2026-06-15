<?php

namespace App\Console\Commands;

use VWS;
use App\Team;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MoveAugmentationContentAfter30daysSubCanceled extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:MoveAugmentationContentAfter30daysSubCanceled';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Moves to a long term bucket the augmentation content 30days after subscription was canceled and deletes team records';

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
        // Getting all the teams subscriptions that were canceled a month ago
        $teams = Team::whereHas('subscriptions', function ($query) {
            $query->whereDate('ends_at', date('Y-m-d', strtotime('-1 months', strtotime(Carbon::now()))));
        })->get();

        foreach ($teams as $team) {
            if (count($team->augmentations) > 0) {
                foreach ($team->augmentations as $augmentation) {
                    // Deleting Vuforia records
                    $this->deleteVuforiaTeamRecords($augmentation);

                    // Moving AWS files
                    $this->moveTeamAugmentationFilesToLongTermBucket($team, $augmentation);

                    $augmentation->delete();
                }
            }

            // DB::table('team_users')->insertOrIgnore([
            //     ['team_id' => 1, 'user_id' => $team->owner_id],
            // ]);

            // Deleting team/cloud
            $team->metrics->delete();
            $team->subscriptions[0]->delete();
            $team->delete();
        }
    }

    /**
     * Moves the team augmentations files to a long term bucket
     *
     * @param  Team  $team
     * @param  Augmentation  $augmentation
     * @return boolean
     */
    public function moveTeamAugmentationFilesToLongTermBucket($team, $augmentation)
    {
        // Name of the team folder where will be located the augmentations sub folders
        $trash_cloud_folder = $team->id . '_' . str_replace(" ", "_", $team->name) . '/';

        // Handling the name of the subfolder to get the files. i.e: augmentations/82_90_team_augmentation-eb3d9b0aa73c4
        $fullpath = explode('/', $augmentation->target_image_url);
        $folder = $fullpath[0] . '/' . $fullpath[1];

        // Handling the files of the augmentation folder
        $files = Storage::disk('s3')->allFiles($folder);

        foreach ($files as $file) {
            $this->info($file);

            try {
                $fs = Storage::disk('s3')->getDriver();
                $stream = $fs->readStream($file);

                $new_fs = Storage::disk('trash')->getDriver();

                $file = str_replace("augmentations/", "", $file);

                $new_fs->writeStream($trash_cloud_folder . $file, $stream);
            } catch (\Exception $e) {
                $this->info($e->getMessage());
            }
        }

        Storage::disk('s3')->deleteDirectory($folder);
    }

    /**
     * Deletes Vuforia records
     *
     * @param  Team_count  $team_count
     * @return boolean
     */
    public function deleteVuforiaTeamRecords($augmentation)
    {
        $config = config('vws');
        $vws = VWS::create($config);

        $result = $vws->deleteTarget($augmentation->targetid);

        $this->info($result['status']);
    }
}
