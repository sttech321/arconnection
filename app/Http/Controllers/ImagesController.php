<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Http\Requests;
use App\Jobs\ConvertTargetImageforAR;
use App\Models\Images;
use Laravel\Spark\Spark;

use Auth;

use Intervention\Image\ImageManagerStatic as Image;

class ImagesController extends Controller{

public $file;
public $title;


    public function storeTarget($file , $title)    {
      $this->file=$file;
      $this->title=$title;
      $owner_id = Auth::user()->currentTeam->owner_id;
      $ARGroup = Auth::user()->currentTeam->id;

      $image = Images::create([
            'disk'          => 'public',
            'original_name' => $this->file->getClientOriginalName(),
            'path'          => $this->file->store('tempimages' , 'public'),
            'title'         => $this->title,
        ]);

    $v_id =  $image->id;
    $targetname = $v_id  . '_' . $owner_id . '_' .  $this->title . '.jpg';
    $targetpath = $owner_id . '_' . $ARGroup . '_'. $this->title . '/';
    $targetname = str_replace(' ', '_', $targetname);
    $targetpath = str_replace(' ', '_', $targetpath);
    $targetpath = 'augmentations/' . $targetpath;

    $target = Image::make($this->file)->resize(1024,1024, function ($constraint) {
       $constraint->aspectRatio(); $constraint->upsize();
     });
    $target->encode('jpg', 95);

    //FOR S3 STORAGE
    $resource = $target->stream()->detach();
    $path = Storage::disk('s3')->put( $targetpath . $targetname, $resource);

    $targetthumb = Image::make($this->file)->resize(256,256, function ($constraint) {
       $constraint->aspectRatio(); $constraint->upsize();
     });
    $targetthumb->encode('jpg', 50);

    //FOR S3 STORAGE
    $resource = $targetthumb->stream()->detach();
    $path = Storage::disk('s3')->put($targetpath .'t'. $targetname, $resource);


    //FOR LOCAL STORAGE // should not be needed on staging or production
    // if (!File::isDirectory( $targetpath)) {
    //     Storage::makeDirectory($targetpath);
    //  };
    //  $target->save('storage/'. $targetpath . $targetname);
    // should not be needed on staging or production

    //cleanup the original uploaded image
    Storage::disk(env('FILESYSTEM_DRIVER', 'public'))->delete($image->path);
    // Storage::delete($image->path);

     $image->update([
         'path'   => $targetpath . $targetname,
          ]);

     $data=[
      'path'      =>  $targetpath . $targetname,
      'targetID'  =>  $v_id
          ];

     return($data);

    }





    public function storeLogo($file , $title)
    {
      $this->file=$file;
      $this->title=$title;
      $owner_id = Auth::user()->currentTeam->owner_id;
      $ARGroup = Auth::user()->currentTeam->id;

      $image = Images::create([
            'disk'          => 'public',
            'original_name' => $this->file->getClientOriginalName(),
            'path'          => $this->file->store('tempimages' , 'public'),
            'title'         => $this->title,
        ]);

    $v_id = $image->id;
    $targetname = $v_id  . '_' . $owner_id . '_' .  $this->title . '_logo' . '.' . $this->file->getClientOriginalExtension();
    $targetpath = $owner_id . '_' . $ARGroup  . '_' . $this->title . '/';
    $targetpath = 'augmentations/' . $targetpath;

    $target = Image::make($this->file)->resize(256,256, function ($constraint) { $constraint->aspectRatio(); $constraint->upsize(); });

    //FOR Cloud STORAGE
    $resource = $target->stream()->detach();
    $path = Storage::disk('s3')->put($targetpath . $targetname, $resource);


    //FOR LOCAL STORAGE  // should not be needed on staging or production
    // if (!File::isDirectory( $targetpath)) {
    //     Storage::makeDirectory($targetpath);
    //  };
    //  $target->save('storage/'. $targetpath . $targetname);
  // should not be needed on staging or production


     Storage::delete($image->path);

     $image->update([
         'path'          => $targetpath . $targetname,
          ]);

      $data=[
         'path'      =>  $targetpath . $targetname,
         'targetID'  =>  $v_id
               ];

          return($data);
    }


//Process and store CTA

    public function storeCTA($file , $title)
    {
      $this->file=$file;
      $this->title=$title;
      $owner_id = Auth::user()->currentTeam->owner_id;
      $ARGroup = Auth::user()->currentTeam->id;
        $image = Images::create([
            'disk'          => 'public',
            'original_name' => $this->file->getClientOriginalName(),
            'path'          => $this->file->store('tempimages' , 'public'),
            'title'         => $this->title,
        ]);

    $v_id =  $image->id;
    $targetname = $v_id  . '_' . $owner_id . '_' .  $this->title . '_CTA' . '.' . $this->file->getClientOriginalExtension();
    $targetpath = $owner_id . '_' . $ARGroup  . '_' . $this->title . '/';
    $targetname = str_replace(' ', '_', $targetname);
    $targetpath = str_replace(' ', '_', $targetpath);
    $targetpath = 'augmentations/' . $targetpath;


    $target = Image::make($this->file)->resize(300,100, function ($constraint) { $constraint->aspectRatio(); $constraint->upsize(); });
    //$target->encode('jpg', 95);

    //FOR LOCAL STORAGE
    $resource = $target->stream()->detach();
    $path = Storage::disk('s3')->put($targetpath . $targetname, $resource);

    //FOR LOCAL STORAGE  // should not be needed on staging or production
    // if (!File::isDirectory( $targetpath)) {
    //     Storage::makeDirectory($targetpath);
    //  };
    //  $target->save('storage/'. $targetpath . $targetname);
  // should not be needed on staging or production



     Storage::delete($image->path);

     $image->update([
         'path'          => $targetpath . $targetname,
          ]);

          $data=[
           'path'      =>  $targetpath . $targetname,
           'targetID'  =>  $v_id
               ];

          return($data);
    }






    public function storeiOSBundle($file , $title)
    {
      $this->file=$file;
      $this->title=$title;
      $owner_id = Auth::user()->currentTeam->owner_id;
      $ARGroup = Auth::user()->currentTeam->id;
        $image = Images::create([
            'disk'          => 'public',
            'original_name' => $this->file->getClientOriginalName(),
            'path'          => $this->file->store('tempimages' , 'public'),
            'title'         => $this->title,
        ]);

    //$v_id =  $image->id;
    $bundlename =  $this->file->getClientOriginalName();
    $bundlepath = 'augmentations/'. $owner_id . '_' . $ARGroup  . '_' . $this->title  . '/3d/AssetBundles/iOS' . '/';
    $bundlename = str_replace(' ', '_', $bundlename);
    $bundlepath = str_replace(' ', '_', $bundlepath);

    //FOR LOCAL STORAGE
    $resource = $this->file;
    $path = Storage::disk('s3')->putFileAs($bundlepath, $resource, $bundlename);

    //Copy storage/app/public/masterPlatformBundles/Android to $bundlepath
    Storage::disk('s3')->put($bundlepath. 'iOS', file_get_contents('../public/masterPlatformBundles/iOS'));

    //FOR LOCAL STORAGE
    // if (!File::isDirectory( $bundlepath)) {
    //     Storage::makeDirectory($bundlepath);
    //  };
    // $lpath = Storage::disk('public')->putFileAs($bundlepath, $resource, $bundlename);
    // $this->file->save('storage/'. $bundlepath . $bundlename);

     $image->update([ 'path'          => $bundlepath . $bundlename,  ]);

     $data=[
      'path'      =>  $bundlepath . $bundlename,
      'iosB_ID'  =>  $image->id
          ];

     Storage::disk(env('FILESYSTEM_DRIVER', 'public'))->delete($image->path);

     return($data);
   }


    public function storeAndBundle($file , $title)
        {

      $this->file=$file;
      $this->title=$title;
      $owner_id = Auth::user()->currentTeam->owner_id;
      $ARGroup = Auth::user()->currentTeam->id;
        $image = Images::create([
            'disk'          => 'public',
            'original_name' => $this->file->getClientOriginalName(),
            'path'          => $this->file->store('tempimages' , 'public'),
            'title'         => $this->title,
        ]);

    //$v_id =  $image->id;
    $bundlename =  $this->file->getClientOriginalName();
    $bundlepath = 'augmentations/'. $owner_id . '_' . $ARGroup  . '_' . $this->title  . '/3d/AssetBundles/Android' . '/';
    $bundlename = str_replace(' ', '_', $bundlename);
    $bundlepath = str_replace(' ', '_', $bundlepath);

    //FOR S3 STORAGE
    $resource = $this->file;
    $path = Storage::disk('s3')->putFileAs($bundlepath, $resource, $bundlename);

    Storage::disk('s3')->put($bundlepath. 'Android', file_get_contents('../public/masterPlatformBundles/Android'));

    //FOR LOCAL STORAGE
    // if (!File::isDirectory( $bundlepath)) {
    //     Storage::makeDirectory($bundlepath);
    //  };
     //$lpath = Storage::disk('public')->putFileAs($bundlepath, $resource, $bundlename);



     $image->update(['path'  => $bundlepath . $bundlename, ]);

     $data=[
      'path'      =>  $bundlepath . $bundlename,
      'andB_ID'  =>  $image->id
          ];

     Storage::disk(env('FILESYSTEM_DRIVER', 'public'))->delete($image->path);

     return($data);
    }


//$this->file->getClientOriginalExtension()
//$name = str_replace(' ', '_', $name);
      //  function ($constraint) {
      // $constraint->aspectRatio();
      // $constraint->upsize();
      // })->
      //save($output_path);
      //  $location = Storage::disk('public')->put($output_path, $target);
        //$location = Storage::disk("public")->put(str_replace('-', ' ', $output_path), $target);
        //$location = Storage::disk("public")->put($output_path, $target);
        //return(dd($array['image']->getFile()));
//return(dd($image['path']));
      //$this->dispatch(new ConvertTargetImageforAR($image, $owner_id));
//return(dd($video));
// return response()->json([
//     'id' => $video->id,
// ], 201);


}
