<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Augmentation;
use App\Models\Team_count;
use Auth;
use Carbon\Carbon;
class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');

        $this->middleware('teamSubscribed');
    }

    /**
     * Show the application dashboard.
     *
     * @return Response
     */
    public function show()
    {
        $ARcreator = Auth::user()->id;
        $ARGroup = Auth::user()->currentTeam->id;


        $teamnames = Auth::user()->teams;
        $augmentations = Augmentation::where('team_id',$ARGroup)->with('category')->orderBy('augmentations.updated_at','DESC')->get(); // ->paginate(20);
        $allaugmentations = Augmentation::where('user_id',$ARcreator)->with('category')->orderBy('augmentations.team_id','ASC')->get(); // ->paginate(20);

        if ($teamcount = Team_count::where('team_id',$ARGroup)->exists()){
          $teamcount = Team_count::where('team_id',$ARGroup)->first();
        } else {
            $teamcount = null;
        }

        $thisCloudsViews = Augmentation::where('team_id',$ARGroup)->where('user_id',$ARcreator)->get()->sum('reco_view_count');
         
    //  $createdDate=
    //  $updatedDate=

    //  $createdDate= Carbon::parse($created->updated_at)->diffForHumans();
    //  $updatedDate= Carbon::parse($updatedAR->updated_at)->diffForHumans();





      // if ($rights)
      // $rights=(Auth::user()->roleOn(Auth::user()->currentTeam) === 'publish' || Auth::user()->roleOn(Auth::user()->currentTeam) === 'owner');

    //  $data['augmentations']=$augmentations;
    //  $data['allaugmentations']=$allaugmentations;

    //  return view('home', compact('augmentations'));
    //  return view('home', ['data'=>$data]);
      return view('home', compact('augmentations','allaugmentations','teamnames','teamcount','thisCloudsViews'));
    }
}
