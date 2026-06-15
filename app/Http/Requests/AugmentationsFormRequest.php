<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Controllers\VideosController as VideoConverter;
use App\Http\Controllers\AudioController as AudioConverter;
use Auth;
use Illuminate\Validation\Rule;
use Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\File;
use App\Models\Augmentation;
use App\Models\Video;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;
use Laravel\Spark\Spark;

class AugmentationsFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $fFields = [];
        for ($i = 1; $i < 11; $i++) {
            $fFields['f' . $i] = 'string|nullable';
        }

        switch ($this->method()) {
            case 'GET':
            case 'DELETE':
            {
                return [];
            }
            case 'POST':
            {
                $rules = [
                    'ad' => ['required', 'string', Rule::in(['free', 'subscription'])],
                    // 'user_id' =>'required',
                    // 'team_id' =>'required',
                    'target_image_url' => 'required|file|mimes:jpeg,png,jpg',
                    //'name' => 'required|string|min:1|max:150|regex:/^[\pL\-]+\s?[\pL\-]*$',
                    'name' => 'required|string|min:1|max:150',
                    //'name' => 'required|string|min:1|max:150|alpha_dash',
                    'armode' => 'required',
                    // 'video_url' => 'nullable|file',
                    'video_url' => 'nullable|file|mimetypes:video/mp4,video/mpeg,video/x-matroska,video/quicktime,video/mov',
                    'audio_url' => ['file', 'nullable'],
                    'bundle_name' => 'string|min:1|nullable',
                    'ios_package_url' => ['file', 'nullable'],
                    'android_package_url' => ['file', 'nullable'],
                    'ar_logo_url' => ['file', 'nullable'],
                    'landing_page_url' => 'string|min:1|nullable',
                    'cta_btn_url' => ['file', 'nullable'],
                    'searchable' => 'string|nullable',
                    'flip' => 'string|nullable',
                    'active' => 'string|nullable',
                    'alpha_vid' => 'nullable',
                    'touch_action' => 'string|min:1|nullable',
                    'discription' => 'string|min:1|nullable',
                    'category' => 'array|nullable'
                ];

                return array_merge($rules, $fFields);
            }
            case 'PATCH':
            case 'PUT':
            {
                $rules = [
                    // 'ad' => ['required', 'string', Rule::in(['free', 'subscription'])],
                    // 'user_id' =>'required',
                    // 'team_id' =>'required',
                    'target_image_url' => 'nullable',
                    'target_image_orig' => 'nullable',
                    'name' => 'required|string|min:1|max:150',
                    'armode' => 'required',
                    'video_url' => ['file', 'nullable'],
                    'audio_url' => ['file', 'nullable'],
                    'bundle_name' => 'string|min:1|nullable',
                    'ios_package_url' => ['file', 'nullable'],
                    'android_package_url' => ['file', 'nullable'],
                    'ar_logo_url' => ['file', 'nullable'],
                    'landing_page_url' => 'string|min:1|nullable',
                    'cta_btn_url' => ['file', 'nullable'],
                    'searchable' => 'string|nullable',
                    'flip' => 'string|nullable',
                    'active' => 'string|nullable',
                    'alpha_vid' => 'string|nullable',
                    'touch_action' => 'string|min:1|nullable',
                    'discription' => 'string|min:1|nullable'
                    // 'catagory' => 'array|nullable'

                ];

                return array_merge($rules, $fFields);
                }
            default:
                break;
        }

    }

    /**
     * Get the request's data from the request.
     *
     *
     * @return array
     */
    public function getData()
    {


        // $data = $this->only(
        //   ['name','armode','bundle_name','landing_page_url','searchable','flip','active','alpha_vid','touch_action','discription','whitelableid','whitelable_logo_url']);

        $data = $this->only(
            [
                'ad',
                'name',
                'user_id',
                'team_id',
                'armode',
                'bundle_name',
                'landing_page_url',
                'searchable',
                'flip',
                'active',
                'alpha_vid',
                'touch_action',
                'discription',
                'whitelableid',
                'whitelable_logo_url',
                'reco_view_count',
                'category_id',
                'f1'
            ]);

        $data['user_id'] = \Auth::user()->id;
        $data['team_id'] = \Auth::user()->currentTeam->id;

        if (!$data['category_id']) {
            $data['category_id'] = null;
        }

        if ($this->isMethod('POST')) {
            if ($data['ad'] === 'free') {
                $data['ar_logo_url'] = null;
                $data['landing_page_url'] = null;
                $data['cta_btn_url'] = null;
            }
        }

        //$data['reco_view_count']=0;

        $imageData = $this->only(
            [
                'target_image_url',
                'target_image_orig',
                'ar_logo_url',
                'cta_btn_url',
                'ios_package_url',
                'android_package_url',
                'live_target_display',
                'as3folder',
                'audio_id',
                'live_video_url',
                'live_bundle_ios',
                'live_bundle_android',
                'live_arlogo',
                'live_cta',
                'video_id',
                'target_id',
                'logo_id',
                'cta_id',
                'live_audio_url',
                'iosbundle_id',
                'andBundle_id'
            ]);
        //21

        $data['status'] = "staged";

        // process the form Data Object via sub Comtrollers - Audio Image Video and Q Jobs

// NAME

        if ($this->isMethod('POST')) {
            $data['reco_view_count'] = 0;
            // $string = $this->name;
            // $string= str_replace(' ', '_',  $string);
            // $this->replace('name' => $string);


            $remove[] = "/";
            $remove[] = "'";
            $remove[] = '"';
            $remove[] = '../';
            $remove[] = ' ';
            $remove[] = '..//';
            $remove[] = '.';

            $title = str_replace($remove, '_', $this->name);
            $uuid = Str::uuid()->toString();
            $uuid = str_replace('-', '', $uuid);
            $uuid = substr($uuid, 0, 13);
            $title = $title . '_' . $uuid;
            $title = str_replace(' ', '_', $title);
            $title = preg_replace('/[^A-Za-z0-9\_]/', '', $title);
            $data['name'] = $title;
          //  $data['name'] = $title;

        } else {

            $title = $this->name;

        }


// AR Target
        $data['as3folder'] = Config::get('clouds.CLOUD_DISK');
        if ($this->has('custom_delete_target_image_url')) {
            $data['target_image_url'] = null;
        }
        if ($this->hasFile('target_image_url')) {
            $controller = app()->make('App\Http\Controllers\ImagesController');

            $localtarget = $controller->storeTarget($this->file('target_image_url'), $title);
            $data['target_image_url'] = $localtarget['path'];
            $data['target_id'] = $localtarget['targetID'];
            $data['live_target_display'] = $data['as3folder'] . $localtarget['path'];
            $data['target_image_orig'] = 'null';
            //$this->file->getClientOriginalName()
        }


// Video
        if ($this->has('custom_delete_video_url')) {
            $data['video_url'] = null;
        }
        if ($this->hasFile('video_url')) {

            if ($data['alpha_vid'] == 'true') {
                $controller = app()->make('App\Http\Controllers\AlphaVideosController');

                $array = array('video' => $this->file('video_url'), 'title' => $title);
                $localVideo = $controller->store($array);
                $data['video_url'] = $localVideo['path'];
                $data['video_id'] = $localVideo['vidID'];
                $data['status'] = "processing";

            } else {

                $controller = app()->make('App\Http\Controllers\VideosController');

                $array = array('video' => $this->file('video_url'), 'title' => $title);
                $localVideo = $controller->store($array);
                $data['video_url'] = $localVideo['path'];
                $data['video_id'] = $localVideo['vidID'];
                $data['status'] = "processing";
            }

        }


//  Audio
        // if ($this->has('custom_delete_audio_url')) {
        //     $data['audio_url'] = null;
        // }
        // if ($this->hasFile('audio_url')) {
        //     $controller = app()->make('App\Http\Controllers\AudioController');
        //
        //     $array = array('audio' => $this->file('audio_url'), 'title' => $title);
        //     $data['status'] = "processing";
        //     $liveAudio = $controller->store($array);
        //     $data['audio_url'] = $liveAudio['path'];
        //     $data['audio_id'] = $liveAudio['audID'];
        //     //$data['live_audio_url'] = $data['as3folder'] . $liveAudio['path'];
        //     //$data['status'] = "processing";
        // }

//   iOS 3d Bundle

        if ($this->has('custom_delete_ios_package_url')) {
            $data['ios_package_url'] = null;
        }
        if ($this->hasFile('ios_package_url')) {
            $controller = app()->make('App\Http\Controllers\ImagesController');

            $iOSBund = $controller->storeiOSBundle($this->file('ios_package_url'), $title);
            $data['ios_package_url'] = $iOSBund['path'];
            //Store / validate size / move /store
            $data['live_bundle_ios'] = $data['as3folder'] . $iOSBund['path'];
            $data['iosbundle_id'] = $iOSBund['iosB_ID'];
        }


//   android 3d Bundle
        if ($this->has('custom_delete_android_package_url')) {
            $data['android_package_url'] = null;
        }
        if ($this->hasFile('android_package_url')) {
            $controller = app()->make('App\Http\Controllers\ImagesController');

            $androidBund = $controller->storeAndBundle($this->file('android_package_url'), $title);
            $data['android_package_url'] = $androidBund['path'];
            //Store / validate size / move /store
            $data['live_bundle_android'] = $data['as3folder'] . $androidBund['path'];
            $data['andBundle_id'] = $androidBund['andB_ID'];

        }


//AR Logo
        if ($this->has('custom_delete_ar_logo_url')) {
            $data['ar_logo_url'] = null;
        }
        if ($this->hasFile('ar_logo_url')) {
            $controller = app()->make('App\Http\Controllers\ImagesController');
            $locallogo = $controller->storeLogo($this->file('ar_logo_url'), $title);
            $data['ar_logo_url'] = $locallogo['path'];
            $data['logo_id'] = $locallogo['targetID'];
            $data['live_arlogo'] = $data['as3folder'] . $locallogo['path'];
            //Store / validate size / move /store
        }


//AR CTA
        if ($this->has('custom_delete_cta_btn_url')) {
            $data['cta_btn_url'] = null;
        }
        if ($this->hasFile('cta_btn_url')) {
            $controller = app()->make('App\Http\Controllers\ImagesController');

            $localcta = $controller->storeCTA($this->file('cta_btn_url'), $title);
            $data['cta_btn_url'] = $localcta['path'];
            $data['cta_id'] = $localcta['targetID'];
            $data['live_cta'] = $data['as3folder'] . $localcta['path'];
        }


        //  Audio
                if ($this->has('custom_delete_audio_url')) {
                    $data['audio_url'] = null;
                }
                if ($this->hasFile('audio_url')) {
                    $controller = app()->make('App\Http\Controllers\AudioController');

                    $array = array('audio' => $this->file('audio_url'), 'title' => $title);
                    $data['status'] = "processing";
                    $liveAudio = $controller->store($array);
                    $data['audio_url'] = $liveAudio['path'];
                    $data['audio_id'] = $liveAudio['audID'];
                    //$data['live_audio_url'] = $data['as3folder'] . $liveAudio['path'];
                    //$data['status'] = "processing";
                }

        //not used atm
        // if ($this->has('custom_delete_whitelable_logo_url')) {
        //     $data['whitelable_logo_url'] = null;
        // }
        //  if ($this->hasFile('whitelable_logo_url')) {
        //     $data['whitelable_logo_url'] = $this->moveFile($this->file('whitelable_logo_url'));
        // }

        // if ($this->has('catagory')) {
        //       $data['catagory'] = $this->getCatagoryAttribute('catagory');
        //  }

        // data now has triggered all sub jobs needed and has placeholder id for Job processing
        //It is returned to the AugmentationsController

        return $data;
    }


    /**
     * Moves the attached files to the server as needed
     *
     * @param Symfony\Component\HttpFoundation\File\UploadedFile $file
     *
     * @return string
     */
    protected function moveFile($file)
    {
        if (!$file->isValid()) {
            return '';
        }
        return $file->store('uploads', config('filesystems.default'));
    }









    /**
     * Moves the attached files to the server as needed
     *
     * @param @inputstring from who knowss
     *
     * @return string
     */

//     function clean($string) {
//    $string = str_replace(' ', '-', $string); // Replaces all spaces with hyphens.
//    $string = preg_replace('/[^A-Za-z0-9\-]/', '', $string); // Removes special chars.
//
//    return preg_replace('/-+/', '-', $string); // Replaces multiple hyphens with single one.
// }

// $targetname = str_replace(' ', '_', $targetname);
// $targetpath = str_replace(' ', '_', $targetpath);
// $targetname = str_replace('../ ', '', $targetname);
// $targetpath = str_replace('../ ', '', $targetpath);
// $targetname = str_replace("'", '_', $targetname);
// $targetpath = str_replace("'", '_', $targetpath);

}
