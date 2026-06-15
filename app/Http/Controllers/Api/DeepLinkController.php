<?php

namespace App\Http\Controllers\Api;
use App\User;
use App\Team;
use Auth;
use App\Models\Augmentation;
use Illuminate\Http\Request;
use App\Http\Resources\PullExpResource;
use App\Http\Resources\MyTeamsResource;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
//use function MongoDB\BSON\toJSON;

class DeepLinkController extends Controller
{

    public $deepid;
    /**
     * Display the specified resource.
     *
     * @param  \App\Augmentation  $augmentation
     * @param  \App\Augmentation->targetid  $deepid
     * @return \Illuminate\Http\Response
     */

    public function GetDeepExperience(Augmentation $augmentation, $deepid)
    {
      $data['deepid'] = $deepid;
      $augmentation = Augmentation::where('status','live')->where('active','true')->where('is_onReco', 1)->where('targetid',$data)->first();


      if ($augmentation === null){
         return response()->json(['message' => 'Deep Experience Not Found!'], 404);
      }else{
        //return response()->json(['message' => 'Deep Experience Reached'], 200);
        return new PullExpResource($augmentation);
      }


    }

    public function PullDeepLink(Augmentation $augmentation, $augmentation_name, Request $request)
    {
         //Log::info('Request- '.$request.' Name= '. $augmentation_name);

        $experience = Augmentation::where('name', $augmentation_name)->firstOrFail();
        if($experience->status == 'live' && $experience->is_onReco == 1 && $experience->active == 'true'){

          $status = ["success"=> "DeepLinkFound", "DeepLinkparam" => $experience->targetid];
          return $status;
                  
        }else{
          return response()->json(['message' => 'DeepLink Not Found!'], 404);
        }



        //$owner = $experience->team->owner;
        //$owner_id = $experience->user_id;
        //$data = $request->all();
      }



}
