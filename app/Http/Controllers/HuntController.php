<?php
namespace App\Http\Controllers;

use App\User;
use Auth;
use App\Models\Augmentation;
use App\Models\Viewcount;
//use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class HuntController extends Controller
{
  public function GetLeaderboardNY_A()
  {

  $views=ViewCount::all();
  $viewcounts=$views->where('augmentations_next_uuid' , '177' );
  $users=User::all();

$start='';
$finish='';
$name='';
$time='';
$viewerID='';
$playerID='';
$playerscores=collect([]);


          foreach($viewcounts as $viewcount){

              if($viewcount->augmentation_name == 'NY_City_Hunt_A__Starting_Line_Clue_c1f077c224374'){
                $viewerID = $viewcount->viewer_id;
                $name = $users->where('id', $viewerID)->pluck('name');
                $playerID= substr($name, 2,5);
                $start = $viewcount->created_at;
                $date = $viewcount->created_at->format('M d Y');
              }
              if($viewcount->augmentation_name == 'NY_City_Hunt_A__Finish_Line_2afb364e89014' && $viewcount->viewer_id == $viewerID){
                $finish = $viewcount->created_at;
                $time = Carbon::parse($start)->diff(Carbon::parse($finish))->format('%H:%I:%S');

                if(!$playerscores->contains('name',$playerID)){
                    $playerscores->push(['date'=>$date, 'name'=>$playerID,'time'=>$time]);
                  }
              }
          }

        $playerscores = collect($playerscores)->sortBy('time');

    return view('/hunt/leaderboard', compact('playerscores'));

  }
}
