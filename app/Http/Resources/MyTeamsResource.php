<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\Resource;
use App\Http\Requests;
use App\User;
use App\Models\Augmentation;
use Carbon\Carbon;

use Auth;
class MyTeamsResource extends Resource
{
  /**
   * Transform the resource into an array.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return array
   */
  public function toArray($request)
  {

    if(Augmentation::where('team_id', $this->id)->where('deviceTestingToken','true')->exists()){
        $hasPushed =true;
        $updatedAR=Augmentation::where('team_id' , $this->id)->where('deviceTestingToken','true')->first();
        //$updatedDate=$updatedDate->diffForHumans();
      //  $updatedDate=Augmentation::where('team_id' , $this->id)->where('deviceTestingToken','true');
      //  $updated= $updatedDate->updated_at->diffForHumans();
         $updatedDate= Carbon::parse($updatedAR->updated_at)->diffForHumans();


    }else{
        $hasPushed =false;

        //last team update
        //$updatedCloud
        $updatedDate="empty";

      //  $updatedDate=Augmentation::where('team_id' , $this->id)->where('deviceTestingToken','true');
      //  $updated= $updatedDate->updated_at->diffForHumans();
    }


      return [


        // 'userId'=> $this->id,
        // 'email'=> $this->email,
        // 'photo_url'=> $this->photo_url,

          'id' => $this->id,
          'name'=> $this->name,
          'owner_id' => $this->owner_id,
          'photo_url'=> $this->photo_url,
          'ownerphoto_url'=> Auth::user()->where('id',$this->owner_id)->pluck('photo_url'),

          'has_pushed_exp'=> $hasPushed,
          'updated_date'=> $updatedDate,


          //'ownerphoto_url'=> User('photo_url')->where('id',$this->owner_id)->findOrFail($this->owner_id),


      ];
  }
}


// [{"team":
//   {
//     "id":24,
//     "owner_id":12,
//     "name":"test23",
//     "slug":null,
//     "photo_url":"https:\/\/www.gravatar.com\/avatar\/a219addb9bff3b637f7abed3d0fa4af7.jpg?s=200&d=identicon",
//     "stripe_id":null,"current_billing_plan":null,"vat_id":null,
//     "trial_ends_at":"2018-11-01 21:07:38","created_at":"2018-11-01 21:07:38","updated_at":"2018-11-01 21:07:38",
//     "pivot":{"user_id":12,"team_id":24,"role":"owner"},"tax_rate":0},
//     "ownerpic":"https:\/\/10ecab54.ngrok.io\/storage\/profiles\/4CzitmAKLRDtvDASnob4rzwC7Jl9sZlhR92c79hK.jpeg"
//   }
//   ]
