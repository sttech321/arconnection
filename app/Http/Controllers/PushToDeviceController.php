<?php

namespace App\Http\Controllers;

use App\User;
use Auth;
use App\Models\Augmentation;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Carbon\Carbon;


class PushToDeviceController extends Controller
{

  public function CheckForActivePush($id){


    try {

      $ARGroup = \Auth::user()->currentTeam->id;
// toggle off it set
      $augmentation = Augmentation::where('team_id', $ARGroup)->findOrFail($id);
      if($augmentation->deviceTestingToken=='true'){
         $augmentation->deviceTestingToken='false';
         $augmentation->save();
           return redirect()->route('home')->with('success_message', 'Augmentation removed from AR Communicator');
        }



      $augmentations = Augmentation::where('team_id',$ARGroup)->get();

  foreach ($augmentations as $augmentation){
    if($augmentation->deviceTestingToken=='true'){
       $augmentation->deviceTestingToken='false';
       $augmentation->save();
      }

    }

      $augmentation = Augmentation::where('team_id', $ARGroup)->findOrFail($id);

      if($augmentation->active === 'true' && $augmentation->is_onReco === 1){
        $augmentation->deviceTestingToken='true';
        $augmentation->save();


      }else{

        return redirect()->route('home')->with('error_message', 'Experience must be Active and Live in your AR Cloud.');
      }



      return redirect()->route('home')->with('success_message', 'Augmentation successfully Pushed to device');
    } catch (Exception $exception) {
      return back()->withErrors(['unexpected_error' => 'Experience must be Active and Live in your AR Cloud.']);
    }




        //dd($augmentations);
  }
//
// received - click request with ID
// check if any cloud id is set to push
//
// find and set those to null and inset the date for the code

 public function UpdateForActivePush($request){}



    //
}
