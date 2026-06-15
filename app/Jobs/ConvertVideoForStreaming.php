<?php

namespace App\Jobs;

use App\User;
use App\Models\Video;
use Carbon\Carbon;
use FFMpeg;
//use FFProbe;
use Auth;
use FFMpeg\Coordinate\Dimension;
use FFMpeg\Format\Video\X264;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Http\Requests\AugmentationsFormRequest;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;

class ConvertVideoForStreaming implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $video;
    public $user_id;
    public function __construct(Video $video, $user_id)
    {
        $this->video = $video;
        $this->user_id = $user_id;
    }

    public function handle()
    {

        // create some video formats...
        $lowBitrateFormat  = (new X264('libmp3lame', 'libx264'))->setKiloBitrate(500);
        $midBitrateFormat  = (new X264('libmp3lame', 'libx264'))->setKiloBitrate(1000);
        $highBitrateFormat = (new X264('libmp3lame', 'libx264'))->setKiloBitrate(3000);
      //  $ffprobe = FFProbe::create();
             // returns the duration property

        // open the uploaded video from the right disk...
      $vid =  FFMpeg::fromDisk($this->video->disk)
            ->open($this->video->path)

            ->addFilter(function ($filters) {
                $filters->resize(new Dimension(960, 540));
            })

        // call the 'exportForHLS' method and specify the disk to which we want to export...
            ->exportForHLS()

            //->toDisk('s3')
            ->toDisk($this->video->disk)

        // we'll add different formats so the stream will play smoothly
        // with all kinds of internet connections...
            ->addFormat($lowBitrateFormat)
            ->addFormat($midBitrateFormat)
            ->addFormat($highBitrateFormat);



        // call the 'save' method with a filename...

            $vidpath = $this->user_id .'_'. $this->video->title . '/' . 'stream' .'/' . $this->video->original_name .'_'. $this->user_id .  '_id_' . $this->video->id .  '.m3u8';
            $vidpath = str_replace(' ', '_', $vidpath);
            $vid->save($vidpath);

        // S3 not writting all files just one ---  need to copy folder after stream is saved
        // OFF for launch


        // update the database so we know the convertion is done!
          $this->video->update([
              'converted_for_streaming_at' => Carbon::now(),
          ]);

          $arID = Augmentation::where('video_id', $this->video->id);
          $arID->update([
              'live_video_url' => $vidpath,

          ]);
    }
}
