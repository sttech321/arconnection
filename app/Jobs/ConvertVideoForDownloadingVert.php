<?php

namespace App\Jobs;

use App\User;
use App\Models\Video;
use App\Models\Augmentation;
use Carbon\Carbon;
use FFMpeg;
use Auth;
use FFMpeg\Coordinate\Dimension;
use FFMpeg\Format\Video\X264;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Http\Requests\AugmentationsFormRequest;
use App\Models\CampaignAd;
use Illuminate\Http\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ConvertVideoForDownloadingVert implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $video;
    public $user_id;
    public $ARGroup;
    public $option;

    public function __construct(Video $video, $user_id, $ARGroup, $option = null)
    {
        $this->video = $video;
        $this->user_id = $user_id;
        $this->ARGroup = $ARGroup;
        $this->option = $option;
    }


    // function get_vid_dim($file)
    // {
    //   Log::info('I Ran');
    //     $command = '/usr/bin/ffmpeg -i ' . escapeshellarg($file) . ' 2>&1';
    //     $dimensions = array();
    //     exec($command,$output,$status);
    //     if (!preg_match('/Stream #(?:[0-9\.]+)(?:.*)\: Video: (?P<videocodec>.*) (?P<width>[0-9]*)x(?P<height>[0-9]*)/',implode('\n',$output),$matches))
    //     {
    //         preg_match('/Could not find codec parameters \(Video: (?P<videocodec>.*) (?P<width>[0-9]*)x(?P<height>[0-9]*)\)/',implode('\n',$output),$matches);
    //     }
    //     if(!empty($matches['width']) && !empty($matches['height']))
    //     {
    //         $dimensions['width'] = $matches['width'];
    //         $dimensions['height'] = $matches['height'];
    //     }
    //     Log::info($dimensions);
    //     return $dimensions;
    // }






    public function handle()
    {


        $lowBitrateFormat = (new X264())->setKiloBitrate(1200)
                                        ->setAudioChannels(2)
                                        ->setAudioKiloBitrate(128)
                                        ->setAudioCodec('aac')
                                        ->setAdditionalParameters(array('-profile:v', 'baseline'));




        // open the uploaded video from the right disk...
          $vid = FFMpeg::fromDisk($this->video->disk)
            ->open($this->video->path)
        // add the 'resize' filter...
            ->addFilter(function ($filters) {
                //$filters->resize(new Dimension(640, 360));
                $filters->resize(new Dimension(960, 540));
                //$filters->resize(new Dimension(1280, 720));
            })
        // call the 'export' method...
            ->export()
        // tell the MediaExporter to which disk and in which format we want to export...
            //->toDisk($this->video->disk)
            ->toDisk('s3')
            //->setAdditionalParameters(array('-profile:v', 'baseline'))

            ->inFormat($lowBitrateFormat);
        // call the 'save' method with a filename...

        $path_to_old_file = $this->video->path;
    //
    //     if ($this->option == 'ads') {
    //         // To get the subfolders i.e: array:4 [ 0 => "ads", 1 => "videos", 2 => "SaKbU9BLu8lx2cwsVj9RsqAl8V2dHhbE1c63on5j.mp4"]
    //         $folders = explode("/", $this->video->path);
    //
    //         // To get the filename  without extension
    //         $file_name = explode(".", $folders[2]);
    //
    //         // To save the converted file in the same folder that the original one
    //         $vidpath = 'ads/videos/' . $file_name[0] .'_transcoded_' . Str::random(5) . '.mp4';
    //
    //         $vidpath = str_replace(' ', '_', $vidpath);
    //     } elseif ($this->option == 'augmentations') {
    //         // call the 'save' method with a filename...
    //         $vidpath = 'augmentations/' . $this->user_id .'_'. $this->ARGroup  .'_'. $this->video->title . '/' .  md5($this->video->original_name) . '_' . $this->user_id .  '_id_' . $this->video->id . '.mp4';
    //         $vidpath = str_replace(' ', '_', $vidpath);
    //     }
    //
    //     $vid->save($vidpath);
    //
    //     // update the database so we know the convertion is done!
    //     $this->video->update([
    //         'path' => $vidpath,
    //         'converted_for_downloading_at' => Carbon::now()
    //     ]);
    //
    //     $disk = env('CLOUD_DISK');
    //     $arID = Augmentation::where('video_id', $this->video->id);
    //     $arID->update([
    //         'video_url' => $vidpath,
    //         'live_video_url' => $disk . $vidpath,
    //         'status' => 'staged',
    //     ]);
    //
    //     $campaignAd = CampaignAd::where('video_id', $this->video->id)->first();
    //
    //     if ($campaignAd) {
    //         $campaignAd->video_url = $vidpath;
    //         $campaignAd->save();
    //     }
    //
    //     FFMpeg::cleanupTemporaryFiles();
    //
    //     // To delete de old file (no transcoded)
    //     Storage::disk('s3')->delete($path_to_old_file);
     }



}
