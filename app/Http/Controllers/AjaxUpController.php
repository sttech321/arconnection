<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Intervention\Image\ImageManagerStatic as Image;
use Laravel\Spark\Spark;

class AjaxUpController extends Controller {

//Process temp images, resize local, push to s3Storage- pull s3 url - cleanup temp image

  public function Imageview(Request $request)  {

    if($_FILES["file"]["name"] != '')   {
       $test = explode('.', $_FILES["file"]["name"]);
       $ext = end($test);
       $name = 'ARArt' . rand(000000001, 999999999) . '.' . $ext;
       //save path
       $path = 'storage/uploads/' . $name;
       move_uploaded_file($_FILES["file"]["tmp_name"], $path);
       //makethumb
       $resizedTarget = Image::make($path)->resize(275,275, function ($constraint) { $constraint->aspectRatio(); $constraint->upsize(); });
       $resizedTarget->encode('jpg', 30);
       //stream to storage/upload
       $resource = $resizedTarget->stream()->detach();
       $image = Storage::disk('s3Storage')->put($path, $resource);
       //GetURL
       $url = Storage::url($path);
       // deliverimage
       echo '<img style="display:block;text-align:center;   border: 2px solid #cccccc; " src="'.$url.'" width="275px"/>';
       //remove local work file
       Storage::disk(env('FILESYSTEM_DRIVER', 'public'))->delete('/uploads/'. $name);
       //will clean up the s3Storage nightly via shelduled job.
      }
    }

    public function ImageEdit(Request $request)  {

      if($_FILES["file"]["name"] != '')   {
         $test = explode('.', $_FILES["file"]["name"]);
         $ext = end($test);
         $name = 'ARArt' . rand(000000001, 999999999) . '.' . $ext;
         //save path
         $path = 'storage/uploads/' . $name;
         move_uploaded_file($_FILES["file"]["tmp_name"], $path);
         //makethumb
         $resizedTarget = Image::make($path)->resize(275,275, function ($constraint) { $constraint->aspectRatio(); $constraint->upsize(); });
         $resizedTarget->encode('jpg', 30);
         //stream to storage/upload
         $resource = $resizedTarget->stream()->detach();
         $image = Storage::disk('s3Storage')->put($path, $resource);
         //GetURL
         $url = Storage::url($path);
         // deliverimage
         echo '<img style="display:block;text-align:center;   border: 2px solid #ccc; " src="'.$url.'" width="275px"/>';
         //remove local work file
         Storage::disk(env('FILESYSTEM_DRIVER', 'public'))->delete('/uploads/'. $name);
         //will clean up the s3Storage nightly via shelduled job.
        }
      }

    public function ArImageview(Request $request)  {

      if($_FILES["file"]["name"] != '')    {
         $test = explode('.', $_FILES["file"]["name"]);
         $ext = end($test);
         $name = 'brand' . rand(000000001, 999999999) . '.' . $ext;
         $path = 'storage/uploads/' . $name;
         move_uploaded_file($_FILES["file"]["tmp_name"], $path);
         $resizedTarget = Image::make($path)->resize(100,100, function ($constraint) { $constraint->aspectRatio(); $constraint->upsize(); });
         $resizedTarget->encode('jpg', 30);
         $resource = $resizedTarget->stream()->detach();
         $image = Storage::disk('s3Storage')->put($path, $resource);
         $url = Storage::url($path);
         echo '<img style="max-width:50px;border:1px solid rgb(231, 231, 231);" src="'.$url.'" height="50" width="50"/>';
         Storage::disk(env('FILESYSTEM_DRIVER', 'public'))->delete('/uploads/'. $name);
        }
      }

      public function EditArImageview(Request $request)  {

        if($_FILES["file"]["name"] != '')    {
           $test = explode('.', $_FILES["file"]["name"]);
           $ext = end($test);
           $name = 'brand' . rand(000000001, 999999999) . '.' . $ext;
           $path = 'storage/uploads/' . $name;
           move_uploaded_file($_FILES["file"]["tmp_name"], $path);
           $resizedTarget = Image::make($path)->resize(100,100, function ($constraint) { $constraint->aspectRatio(); $constraint->upsize(); });
           $resizedTarget->encode('jpg', 30);
           $resource = $resizedTarget->stream()->detach();
           $image = Storage::disk('s3Storage')->put($path, $resource);
           $url = Storage::url($path);
           echo '<img style="max-width:50px;border:1px solid rgb(231, 231, 231);" src="'.$url.'" height="50" width="50"/>';
           Storage::disk(env('FILESYSTEM_DRIVER', 'public'))->delete('/uploads/'. $name);
          }
        }

      public function BtnImageview(Request $request)  {

        if($_FILES["file"]["name"] != '')    {
           $test = explode('.', $_FILES["file"]["name"]);
           $ext = end($test);
           $name = 'cta' . rand(000000001, 999999999) . '.' . $ext;
           $path = 'storage/uploads/' . $name;
           move_uploaded_file($_FILES["file"]["tmp_name"], $path);
           $resizedTarget = Image::make($path)->resize(100,100, function ($constraint) { $constraint->aspectRatio(); $constraint->upsize(); });
           $resizedTarget->encode('jpg', 30);
           $resource = $resizedTarget->stream()->detach();
           $image = Storage::disk('s3Storage')->put($path, $resource);
           $url = Storage::url($path);
           echo '<img style="border:1px solid rgb(231, 231, 231);" src="'.$url.'" height="40" width="120"/>';
           Storage::disk(env('FILESYSTEM_DRIVER', 'public'))->delete('/uploads/'. $name);
          }
      }
      public function EditBtnImageview(Request $request)  {

        if($_FILES["file"]["name"] != '')    {
           $test = explode('.', $_FILES["file"]["name"]);
           $ext = end($test);
           $name = 'cta' . rand(000000001, 999999999) . '.' . $ext;
           $path = 'storage/uploads/' . $name;
           move_uploaded_file($_FILES["file"]["tmp_name"], $path);
           $resizedTarget = Image::make($path)->resize(100,100, function ($constraint) { $constraint->aspectRatio(); $constraint->upsize(); });
           $resizedTarget->encode('jpg', 30);
           $resource = $resizedTarget->stream()->detach();
           $image = Storage::disk('s3Storage')->put($path, $resource);
           $url = Storage::url($path);
           echo '<img style="border:1px solid rgb(231, 231, 231);" src="'.$url.'" height="40" width="120"/>';
           Storage::disk(env('FILESYSTEM_DRIVER', 'public'))->delete('/uploads/'. $name);
          }
      }
}
