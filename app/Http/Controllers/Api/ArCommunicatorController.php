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

class ArCommunicatorController extends Controller
{

public $myteam;
    /**
     * Display the specified resource.
     *
     * @param  \App\Augmentation  $augmentation
    * @param  \App\Team->id  $myteam
     * @return \Illuminate\Http\Response
     */
    public function PullPushedExperience(Augmentation $augmentation, $myteam)
    {
      $data['myteam'] = $myteam;
      $augmentation = Augmentation::where('deviceTestingToken','true')->where('team_id',$data)->first();


      if ($augmentation === null){
         return response()->json(['message' => 'Pushed Experience Not Found!'], 404);
      }else{

        return new PullExpResource($augmentation);
      }


    }



    /**
     * Display the specified resource.
     *
     * @param  \App\Augmentation  $augmentation
     * @return \Illuminate\Http\Response
     */

    public function PullCloudList()
    {

      $user= Auth::User();

return MyTeamsResource::collection($user->teams);
    }

    /**
     * List active AR experiences for a team the user belongs to.
     *
     * @param  \App\Team  $team
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function teamExperiences(Team $team)
    {
        $user = Auth::user();

        if (! $user->onTeam($team)) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $experiences = Augmentation::where('team_id', $team->id)
            ->where('active', 'true')
            ->orderBy('updated_at', 'DESC')
            ->get();

        return PullExpResource::collection($experiences);
    }
}
