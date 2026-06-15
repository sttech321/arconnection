<?php

namespace App\Http\Controllers;

use Auth;
use App\User;
use App\Models\Category;
use Illuminate\Support\Str;
use App\Models\Augmentation;
use App\Models\Viewcount;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ShowcaseSelectController extends Controller
{

    /**
     * Display public augmentations.
     *
     * @return Illuminate\View\View
     */
     //Shows Only PUBLIC searchable remARs
    public function ShowcaseSelect()
    {
        $this->middleware('dev');
        $augmentations = Augmentation::where('active', 'true')->where('searchable', 'public')->select('id','user_id','name', 'armode', 'live_target_display', 'discription', 'showcase_active', 'showcase_rank','targetid','catagory')->get();
        $showcaseactive = Augmentation::where('showcase_active', 1);

        foreach ($augmentations as $augmentation) {
          $augmentation->user_id = User::where('id', $augmentation->user_id)->select('id', 'name','email')->get();
          if($augmentation->showcase_rank == null){
            $augmentation->count= Viewcount::where('augmentation_id', $augmentation->id)->count();
          }else{
            $augmentation->count=$augmentation->showcase_rank;
          }

        }      

       return view('showcase-select', compact('augmentations', 'showcaseactive'));

    }


    /**
     * Sets Selected items for Showcase from PUBLIC searchable ARs
     *
     * @return
     */

    public function ShowcaseSet($id, $rank)
    {
    $this->middleware('dev');
    $augmentation = Augmentation::where('id', $id)->findOrFail($id);
    $augmentation->showcase_rank=$rank;
    if(!$augmentation->showcase_active == 1){$augmentation->showcase_active=1;
    }else{$augmentation->showcase_active=0;}
    $augmentation->save();
    return redirect()->route('showcase-select')->with('success_message', 'Showcase Updated');

    }




}
