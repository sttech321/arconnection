<?php

namespace App\Http\Controllers;
use App\Jobs\ConvertVideoForDownloadingVert;
use App\Jobs\ConvertVideoForDownloading;
use App\Jobs\ConvertVideoForStreaming;
use App\Models\Video;
use Auth;
use Laravel\Spark\Spark;
use FFMpeg;
use FFMpeg\Coordinate\Dimension;
use Illuminate\Support\Facades\Log;

class VideosController extends Controller {

    //Write video enrty to DB for converion
    public function store(Array $array) {

        $user_id =Auth::user()->id;
        $ARGroup=Auth::user()->currentTeam->id;

    if (isset($array['video'])) {

            if ($array['video']->getPath() == '/tmp') {
                $path = $array['video']->store('augmentations/videos', 's3');
            } else {
                $path = strstr($array['video']->getRealPath(), 'ads/video/');
            }

            $video = Video::create(
                [
                    'disk'          => 's3',
                    'original_name' => $array['video']->getClientOriginalName(),
                    'path'          => $path,
                    'title'         => $array['title'],
                ]
            );
        } else {

            $video = Video::create(
                [
                    'disk'          => 's3',
                    'original_name' => $array['file_name'],
                    'path'          => $array['s3_file_path'],
                    'title'         => $array['title'],
                ]
            );
        }

        if (strpos(request()->url(), 'ads') !== false) {
            $option = "ads";
        } elseif (strpos(request()->url(), 'augmentations') !== false) {
            $option = "augmentations";
        }




        //$this->dispatch(new ConvertVideoForDownloadingVert($video, $user_id, $ARGroup, $option));
      $this->dispatch(new ConvertVideoForDownloading($video, $user_id, $ARGroup, $option));

    

          $vidreturn= [
          'path' =>  $video->path,
          'vidID' => $video->id
        ];

        return ($vidreturn);
    }



}
