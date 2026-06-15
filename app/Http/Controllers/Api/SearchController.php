<?php

namespace App\Http\Controllers\Api;
use Illuminate\Http\Request;
use App\Models\Augmentation;
use App\Http\Controllers\Controller;
use App\Http\Resources\SearchResource;


// The beginning of the search API to load AR search resultes into the Mobile app via API call.

class SearchController extends Controller
{
  function __construct()
  {
//authenticate token
//active request user
//active request team
//are all handled via Route Middleware
  }

  public function index()
  {
    // $augmentations = Augmentation::where('active','true')->where('status','live')->where('is_onReco',1)->where('showcase_active',1)->where('searchable','public')->orderBy('augmentations.showcase_rank','ACS')->paginate(30);
    $augmentations = Augmentation::where('active','true')->where('status','live')->where('is_onReco',1)->where('showcase_active',1)->where('searchable','public')->inRandomOrder()->paginate(40);
    return SearchResource::collection($augmentations);
  }

  public function showMyAR($id)
  {

  }
  public function showTeamAR($teamid)
  {

  }
  public function showVideoAR($id)
  {

  }
  public function show3dAR($id)
  {

  }
  public function showMyVideoAR($id)
  {

  }
  public function showMy3dAR($id)
  {

  }
  public function catagory($id)
  {

  }
  public function topRated($id)
  {

  }


  public function ShowcaseIndex()
  {
    $augmentations = Augmentation::where('active', 'true')
        ->where('searchable', 'public')
        ->where('showcase_active', '1')
        ->orderBy('augmentations.created_at', 'DESC')
        ->paginate(12);

    return SearchResource::collection($augmentations);
  }




}
