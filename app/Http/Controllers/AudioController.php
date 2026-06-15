<?php

namespace App\Http\Controllers;

use App\Jobs\ConvertAudioForUpload;
use App\Models\Audios;
use Auth;
use Laravel\Spark\Spark;

  class AudioController extends Controller  {
      //Write audio enrty to DB for converion
      public function store(Array $array){
        $user_id=Auth::user()->id;
        $ARGroup=Auth::user()->currentTeam->id;
        $audio = audios::create([
              'disk'          => 'public',
              'original_name' => $array['audio']->getClientOriginalName(),
              'path'          => $array['audio']->store('audios', 'public'),
              'title'         => $array['title'],
          ]);

          //Trigger Job to be process by Job Queue
          // sending audio file and user

       
       $this->dispatch(new ConvertAudioForUpload($audio, $user_id, $ARGroup));

       $audreturn= [
       'path' =>  $audio->path,
       'audID' => $audio->id
        ];
        //returns to the form request an array w/ path to finished audio file on the cloud and AudioID.
          return ($audreturn);
      }
  }
