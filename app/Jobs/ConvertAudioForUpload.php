<?php

namespace App\Jobs;

use App\User;
use App\Models\Audio;
use Carbon\Carbon;
use FFMpeg;
use Auth;
use App\Models\Augmentation;
use FFMpeg\Format\Audio\Mp3;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Http\Requests\AugmentationsFormRequest;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;

class ConvertAudioForUpload implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $audio;
    public $user_id;
    public $ARGroup;
    public function __construct($audio, $user_id, $ARGroup)
    {
        $this->audio = $audio;
        $this->user_id = $user_id;
        $this->ARGroup = $ARGroup;
        // Auth::check() ;
        // $userid=AugmentationsFormRequest\user_id;


    }

    public function handle()
    {
        sleep (6);
        // create a video format...

        $codec = (new Mp3('libmp3lame', 'libx264'));
        //$codec = new Mp3();
        //$codec-> setAudioKiloBitrate(256);
        // open the uploaded video from the right disk...

        $audclip = FFMpeg::fromDisk($this->audio->disk)
            ->open($this->audio->path)

        // add the 'resize' filter...
        // ->addFilter(function ($filters) {
        //     $filters->resize(new Dimension(960, 540));
        // })
        //->resample(200)
        //->setAudioKiloBitrate(256)
        // call the 'export' method...
            ->export()

        // tell the MediaExporter to which disk and in which format we want to export...

         //->toDisk('public')
         ->toDisk('s3')
         ->inFormat($codec);

        // call the 'save' method with a filename...

        $audclip_path = 'augmentations/' . $this->user_id .'_'.  $this->ARGroup .'_'.  $this->audio->title . '/' . $this->audio->original_name . '_' . $this->user_id .  '_a-id_' . $this->audio->id . '.mp3';
        $audclip_path = str_replace(' ', '_', $audclip_path);
        $audclip->save($audclip_path);
            // . '_' .  Carbon::now()->format('jS_F_Y_h:i:s A')


        // update the database so we know the convertion is done!
        $this->audio->update([
            'converted_audio_for_upload' => Carbon::now(),
        ]);

        $disk = env('CLOUD_DISK');
        $arID = Augmentation::where('audio_id', $this->audio->id);
        $arID->update([
            'live_audio_url' =>$disk . $audclip_path,
            'status' => 'staged',
        ]);

        FFMpeg::cleanupTemporaryFiles();
        //delete($this->video->path);
        //Storage::disk('s3Storage')->delete($this->video->path);
        Storage::disk(env('FILESYSTEM_DRIVER', 'public'))->delete($this->audio->path);



    }
}
