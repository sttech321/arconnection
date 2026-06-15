<?php

namespace App\Http\Controllers\Api;
use App\User;
use Auth;
use Illuminate\Http\Request;
//use App\Models\Augmentation;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProfileResource;


// The beginning of the search API to load AR search resultes into the Mobile app via API call.

class ProfileController extends Controller
{
  function __construct()
  {
//authenticate token
//active request user
//active request team
//are all handled via Route Middleware
  }

  public function Profile()
  {

  //$user = User::find(1);
  //  $user = User::where('id', Auth::user() );
  return new ProfileResource(Auth::user());

  }


  // public function Profile()
  // {
  // $user=Auth::user()->name;
  //
  // }

  // public function ShowcaseIndex()
  // {
  //   $augmentations = Augmentation::where('active','true')->where('searchable','public')->where('showcase_active','1')->orderBy('augmentations.updated_at','DESC')->paginate(12);
  //   return SearchResource::collection($augmentations);
  // }




}
