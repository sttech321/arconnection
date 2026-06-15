<?php

namespace App\Jobs;

use App\User;

use App\Models\Images;
use Image;
use Carbon\Carbon;
//use FFMpeg;
use Auth;
//use FFMpeg\Coordinate\Dimension;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Http\Requests\AugmentationsFormRequest;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;

class ConvertTargetImageforAR implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $image;
    public $user_id;
    public function __construct($image, $user_id)
    {
        $this->image = $image;
        $this->user_id = $user_id;
        // Auth::check() ;
        // $userid=AugmentationsFormRequest\user_id;


    }

    public function handle()
    {



        $target = Image::make($this->image->path)->resize(600, 600, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });

          //  $photo->toDisk('s3')
            //$photo->toDisk("public");

            $target->toDisk("public");
            $target->save($this->user_id .'_'. $this->image->title .'/'. $this->video->original_name . '_' . $this->user_id .  '_id=' . $this->video->id . '.jpg', 90);

        // return $img->response('jpg');
        //
        //   $photo = $this->image->file('photo');
        //   $imagename = time().'.'.$photo->getClientOriginalExtension();
        //
        //
        //   $destinationPath = public_path('/images/thumbnail_images');
        //
        //   $thumb_img = Image::make($photo->getRealPath())->resize(null, 200, function ($constraint) {
        //     $constraint->aspectRatio();
        //     $constraint->upsize();
        //   });
        //
        //   $thumb_img->save($destinationPath.'/'.$imagename,80);
        //
        //   $destinationPath = public_path('/images/normal_images');
        //
        //   $photo->move($destinationPath, $imagename);
        //
        //   return back()
        //       ->with('success','Image Upload successful')
        //       ->with('imagename',$imagename);



        // update the database so we know the convertion is done!
        $this->image->update([
            'converted_image_for_upload' => Carbon::now(),

        ]);


    }
}
