<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CampaignAdRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required',
            'type' => 'required|in:1,2',
            'video_url' => 'required',
            'call_to_action_url' => 'required|url'
        ];
    }

    /**
     * Get the request's data from the request.
     *
     * @return array
     */
    public function getData($campaignAdId = null)
    {
        $data = $this->only(['name', 'type', 'video_url', 'call_to_action_url']);

        if ($this->isMethod('POST')) {
            $remove[] = "/";
            $remove[] = "'";
            $remove[] = '"';
            $remove[] = '../';
            $remove[] =' ';
            $remove[] ='..//';
            $remove[] ='.';

            $title= str_replace($remove, '_',  $this->name);
            $uuid = Str::uuid()->toString();
            $uuid = str_replace('-', '', $uuid);
            $uuid = substr($uuid, 0,13);
            $title = $title . '-' . $uuid;
//            $data['name'] = $title;

        } else {
            $title= $this->name;
        }

        $fs = Storage::disk('s3');
        
        if ($this->has('video_url') && $fs->exists($data['video_url'])) {
            
            // $uploadedFile = new UploadedFile($fs->path($data['video_url']), basename($data['video_url']), null, null, true); FIXME: are we going to delete this?

            // Type: Transparent landscape Video (prepared for transparency)
            if ($data['type'] == 2) {
                $controller = app()->make('App\Http\Controllers\AlphaVideosController');

                // $array = array('video' => $uploadedFile, 'title' => $title); FIXME: are we going to delete this?

                $array = array(
                    'file_name' => basename($data['video_url']), 
                    's3_file_path' => $fs->path($data['video_url']),
                    'title' => $title,
                    'campaign_ad_id' => $campaignAdId
                );

                $localVideo = $controller->store($array);
                $data['video_url']=$localVideo['path'];
                $data['video_id'] =$localVideo['vidID'];
                $data['status'] ="processing";

                // Type: 16x9 Landscape HD Video
            } else {
                $controller = app()->make('App\Http\Controllers\VideosController');

                // $array = array('video' => $uploadedFile, 'title' => $title); FIXME: are we going to delete this?
                
                $array = array(
                    'file_name' => basename($data['video_url']), 
                    's3_file_path' => $fs->path($data['video_url']),
                    'title' => $title,
                    'campaign_ad_id' => $campaignAdId
                );
                
                $localVideo = $controller->store($array);
                $data['video_url']=$localVideo['path'];
                $data['video_id'] =$localVideo['vidID'];
                $data['status'] ="processing";
            }

        }

        if ($this->isMethod('PUT'))  {
            $data['video_url'] = str_replace(env('CLOUD_DISK'), "" , $data['video_url']);
        }

        $data['user_id'] = request()->user()->id;

        return $data;
    }
}
