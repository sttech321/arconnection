<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Augmentation;
use App\Http\Controllers\Controller;
use App\Jobs\RemoveVuforiaTarget;
use App\User;
use Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Panoscape\Vuforia\VuforiaWebService;
use VWS;
use Laravel\Spark\Spark;
use Laravel\Spark\Team;

class RecoController extends Controller
{
    function __construct(VuforiaWebService $vws)
    {
        $this->middleware('auth', ['except' => ['search', 'list']]);
        $this->middleware('teamSubscribed');
    }

    // Here we make metadata and update create delete AR cloud databases and media writes or cleanups.
    //status =  processing -- staged-- submiting  -- live
    //status =  processing - video audio image transcoding
    //status =  staged -- Transcode complete --ready to push live
    //status =  submitting -- Pushlive - waiting for responce result(check similarity of target if good submitt)
    //status =  live -- responce result == LIVE or post error/

    public function makemetadata($id)
    {

        $selectable = [
            'name',
            'armode',
            'target_image_url',
            'live_video_url',
            'live_audio_url',
            'bundle_name',
            'live_bundle_ios',
            'live_bundle_android',
            'live_arlogo',
            'landing_page_url',
            'live_cta',
            'flip',
            'alpha_vid',
            'touch_action',
            'discription',
            'active',
            'ad'
        ];

        for ($i = 1; $i < 11; $i++) {
            $selectable[] = 'f' . $i;
        }

        $user = Auth::user();
        $ARGroup = \Auth::user()->currentTeam->id;
        $augmentationMeta = Augmentation::select($selectable)->findOrFail($id);

        $cloudPath = Config::get('clouds.CLOUD_DISK');
        $path = 'augmentations/' . $user->id . '_' . $ARGroup . '_' . $augmentationMeta->name . '/' . $user->id . '_' . $ARGroup . '_' . $augmentationMeta->name . '.txt';
        //$meta = Storage::disk('s3')->put($path, stripslashes($augmentationMeta)); // Root folder
        $meta = Storage::disk('s3')->put($path, $augmentationMeta); // Root folder
        //Storage::disk('private')->put($path, stripslashes($augmentationMeta));
        Storage::disk('private')->put($path, $augmentationMeta);

        Augmentation::whereId($id)->update([
            'metafilepath' => $cloudPath . $path,
            'status' => 'submitting'
        ]);

        //prep vuforia headers and class
        $config = config('vws');
        $vws = VWS::create($config);
        //if on reco is null its a createAR
        $tid = Augmentation::select('targetid')->findOrFail($id);
        $activebool = ($augmentationMeta->active === 'true');
        if ($tid->targetid === null) {
            $result = $vws->addTarget([
                'name' => $augmentationMeta->name,
                'width' => 1,
                'path' => $cloudPath . $augmentationMeta->target_image_url,
                'metadata' => Storage::disk('s3')->get($path),
                'active' => $activebool
            ]);

            if ($result['status'] == 201) {
                $body = json_decode($result['body']);
                $cloud_id = $body->target_id;
                Augmentation::whereId($id)->update([
                    'status' => 'live',
                    'targetid' => $cloud_id,
                    'is_onReco' => 1,
                ]);
            }
            return $this->dupecheck($cloud_id, $id);
            // else its an UPDATE AR (targetid)
        } else {
            $cloud_id = Augmentation::select('targetid')->findOrFail($id);
            $result = $vws->updateTarget($cloud_id->targetid, [
                'name' => $augmentationMeta->name,
                'width' => 1,
                'path' => $cloudPath . $augmentationMeta->target_image_url,
                'metadata' => file_get_contents($cloudPath . $path),
                'active' => $activebool
            ]);
            if ($result['status'] == 200) {
                Augmentation::whereId($id)->update([
                    'status' => 'live',
                    'is_onReco' => 1,
                ]);
                return $this->dupecheck($cloud_id->targetid, $id);
            } else {
                return back()->withErrors(['unexpected_error' => 'Unexpected error occurred while trying to process your request! Please try again later. Thank You']);
            }
        }
    }

    //END CREATE OR UPDATE AN AR
    private function dupecheck($cid, $id)
    {
        $config = config('vws');
        $vws = VWS::create($config);
        $result = $vws->getDuplicates($cid);

        $augmentation = Augmentation::findOrFail($id);

        if ($result['status'] === 404) {
            $body = json_decode($result['body']);
            return redirect()->route('augmentations.augmentation.index')->withErrors(['unexpected_error' => 'unexpected_error 404 checking for duplicates']);
        } elseif ($result['status'] === 200) {
            $body = json_decode($result['body']);
            $dupes = $body->similar_targets;
            if ($dupes != null) {
                $augmentation->is_onReco = null;
                $augmentation->status = 'processing';
                $augmentation->vuforia_duplicated = 1;
                
                // Storage::disk('s3')->delete($augmentation->target_image_url);
                // $augmentation->target_image_url = '';

                $augmentation->save();
                
                RemoveVuforiaTarget::dispatch($augmentation)->delay(now()->addMinutes(1));
                $augmentation->team->metrics->increment('redundancy_fails');

                return redirect()->route(
                    'augmentations.augmentation.edit',
                    $id
                )->withErrors(['unexpected_error' => '  Another Target Image in the cloud matches your image, Please use a different target image.']);
            }
            return redirect()->route('augmentations.augmentation.index')
                ->with('success_message', 'Augmentation was successfully added!');
        }
    }

    // private function removeIfRedundant($id){
    //   $tid = Augmentation::select('targetid')->findOrFail($id);
    //   $config = config('vws');
    //   $vws = VWS::create($config);
    //   //  removed from reco
    //   $result = $vws->deleteTarget($tid);
    //   //$result = $vws->deleteTarget($cloud_id);
    //
    // }


    // private function dupecheckupdate($cid, $id)
    // {
    //     $config = config('vws');
    //     $vws = VWS::create($config);
    //     $result = $vws->getDuplicates($cid);
    //     if ($result['status'] === 404) {
    //         $body = json_decode($result['body']);
    //         return redirect()->route('augmentations.augmentation.index')->withErrors(['unexpected_error' => 'unexpected_error 404 checking for duplicates']);
    //     } elseif ($result['status'] === 200) {
    //         $body = json_decode($result['body']);
    //         $dupes = $body->similar_targets;
    //         if ($dupes != null) {
    //           Augmentation::whereId($id)->update([
    //               'status' => 'processing',
    //           ]);
    //             return redirect()->route(
    //                 'augmentations.augmentation.edit',
    //                 $id
    //             )->withErrors(['unexpected_error' => '  Another Target Image in the cloud matches your image, Please use a different target image.']);
    //         }
    //         return redirect()->route('augmentations.augmentation.index')
    //             ->with('success_message', 'Augmentation was successfully added!');
    //     }
    // }

    //DELETE AND REMOVE AN AR

    public function removear($id)
    {
        $user = Auth::user();
        $augmentation = Augmentation::findOrFail($id);
        $team = Team::findOrFail($augmentation->team_id);

        if ($user->onTeam($team->id) && ($user->roleOn($team) === User::EDITOR_ROLE || $user->roleOn($team) === User::PUBLISHER_ROLE || $user->roleOn($team) === 'owner')) {
            $ARGroup = Auth::user()->currentTeam->id;
            $onreco = Augmentation::select('is_onReco')->findOrFail($id);
            $cloud_id = Augmentation::select('targetid')->findOrFail($id);
            $ar_status = Augmentation::select('status')->findOrFail($id);
            $cloud_path = Augmentation::select('as3folder')->findOrFail($id);
            $userid = Augmentation::select('user_id')->findOrFail($id);
            $arname = Augmentation::select('name')->findOrFail($id);

            $directory = 'augmentations/' . $user->currentTeam->owner_id . '_' . $ARGroup . '_' . $arname->name;
            $deldirectory = 'deleted_' . $userid->user_id . '_' . $ARGroup . '_' . $arname->name;

            if ($onreco->is_onReco === 1) {
                $config = config('vws');
                $vws = VWS::create($config);
                //  removed from reco
                $result = $vws->deleteTarget($cloud_id->targetid);
                if ($result['status'] == 200) {
                    // Remove the cloud Storage
                    Storage::disk('s3Storage')->deleteDirectory($directory);
                    Storage::disk('s3')->deleteDirectory($directory);

                    // Rename the cloud Storage  incase of compliance
                    //Storage::disk('s3')->move($directory,$deldirectory);

                    //Clean Database
                    $controller = app()->make('App\Http\Controllers\AugmentationsController');
                    $controller->destroy($id, $user);
                    return redirect()->route('augmentations.augmentation.index')
                        ->with('success_message', 'Augmentation was successfully deleted!');
                } else {
                    return redirect()->route('augmentations.augmentation.index')
                        ->withErrors(['unexpected_error' => 'Error processing the request. Please set to inactive and/or try in a few minutes.']);
                }
            } else {
                Storage::disk('s3Storage')->deleteDirectory($directory);
                Storage::disk('s3')->deleteDirectory($directory);

                // Rename the cloud Storage  incase of compliance
                //Storage::disk('s3')->move($directory,$deldirectory);

                //Clean Database
                $controller = app()->make('App\Http\Controllers\AugmentationsController');
                $controller->destroy($id, $user);
                return redirect()->route('augmentations.augmentation.index')
                    ->with('success_message', 'Augmentation was successfully removed!');
            }
        } else {
            return redirect()->route('augmentations.augmentation.index')
                    ->withErrors(['Unauthorized' => 'You don\'t have permissions']);
        }
    }
}
