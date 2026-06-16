<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Intervention\Image\ImageManagerStatic as Image;

class AjaxUpController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Process temp images, resize locally, push to s3Storage, return preview HTML.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $prefix
     * @param  int  $width
     * @param  int  $height
     * @param  string  $imgStyle
     * @param  string|null  $imgSizeAttrs
     * @return void
     */
    protected function processPreviewUpload(Request $request, $prefix, $width, $height, $imgStyle, $imgSizeAttrs = null)
    {
        if (! $request->hasFile('file') || ! $request->file('file')->isValid()) {
            return;
        }

        $uploadedFile = $request->file('file');
        $ext = strtolower($uploadedFile->getClientOriginalExtension());
        $name = $prefix.rand(100000001, 999999999).'.'.$ext;
        $storagePath = 'storage/uploads/'.$name;

        $workDir = storage_path('app/temp');
        if (! File::isDirectory($workDir)) {
            File::makeDirectory($workDir, 0755, true);
        }

        $localPath = $workDir.DIRECTORY_SEPARATOR.$name;
        $uploadedFile->move($workDir, $name);

        $resizedTarget = Image::make($localPath)->resize($width, $height, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });
        $resizedTarget->encode('jpg', 30);

        Storage::disk('s3Storage')->put($storagePath, $resizedTarget->stream()->detach());

        $url = Storage::disk('s3Storage')->url($storagePath);

        echo '<img style="'.$imgStyle.'" src="'.$url.'"'.($imgSizeAttrs ? ' '.$imgSizeAttrs : '').'/>';

        File::delete($localPath);
    }

    public function Imageview(Request $request)
    {
        $this->processPreviewUpload(
            $request,
            'ARArt',
            275,
            275,
            'display:block;text-align:center; border: 2px solid #cccccc;',
            'width="275px"'
        );
    }

    public function ImageEdit(Request $request)
    {
        $this->processPreviewUpload(
            $request,
            'ARArt',
            275,
            275,
            'display:block;text-align:center; border: 2px solid #ccc;',
            'width="275px"'
        );
    }

    public function ArImageview(Request $request)
    {
        $this->processPreviewUpload(
            $request,
            'brand',
            100,
            100,
            'max-width:50px;border:1px solid rgb(231, 231, 231);',
            'height="50" width="50"'
        );
    }

    public function EditArImageview(Request $request)
    {
        $this->processPreviewUpload(
            $request,
            'brand',
            100,
            100,
            'max-width:50px;border:1px solid rgb(231, 231, 231);',
            'height="50" width="50"'
        );
    }

    public function BtnImageview(Request $request)
    {
        $this->processPreviewUpload(
            $request,
            'cta',
            100,
            100,
            'border:1px solid rgb(231, 231, 231);',
            'height="40" width="120"'
        );
    }

    public function EditBtnImageview(Request $request)
    {
        $this->processPreviewUpload(
            $request,
            'cta',
            100,
            100,
            'border:1px solid rgb(231, 231, 231);',
            'height="40" width="120"'
        );
    }
}
