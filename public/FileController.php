<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Image;

class FileController extends Controller {
    public function getResizeImage()
    {
        return view('files.resizeimage');
    }
    public function postResizeImage(Request $request)
    {
        $this->validate($request, [
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:10048',
        ]);

        $photo = $request->file('photo');
        $imagename = time().'.'.$photo->getClientOriginalExtension();


        $destinationPath = public_path('/images/thumbnail_images');
        $thumb_img = Image::make($photo->getRealPath())->resize(null, 200, function ($constraint) {
          $constraint->aspectRatio();
          $constraint->upsize();
        });

        $thumb_img->save($destinationPath.'/'.$imagename,80);

        $destinationPath = public_path('/images/normal_images');
        $photo->move($destinationPath, $imagename);
        return back()
            ->with('success','Image Upload successful')
            ->with('imagename',$imagename);
    }
}
