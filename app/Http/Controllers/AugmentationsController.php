<?php

namespace App\Http\Controllers;

use Auth;
use App\Team;
use App\User;
use Carbon\Carbon;
use App\Models\Category;
use Laravel\Spark\Spark;
use Illuminate\Support\Str;
use App\Licensed_User_Stats;
use App\Models\Augmentation;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Laravel\Spark\Team as SparkTeam;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;
use Symfony\Component\HttpFoundation\Request;
use App\Http\Requests\AugmentationsFormRequest;
use Illuminate\Support\Facades\Auth as FacadesAuth;

class AugmentationsController extends Controller
{

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth', ['except' => ['search','list']]);
        $this->middleware('teamSubscribed');
    }

    /**
     * Display a listing of the augmentations.
     *
     * @return Illuminate\View\View
     */
    public function index()
    {
        $ARGroup = \Auth::user()->currentTeam->id;
        $augmentations = Augmentation::where('team_id', $ARGroup)->with('category')->orderBy('augmentations.updated_at', 'DESC')->paginate(12);


        return view('augmentations.index', compact('augmentations'));
    }

    /**
     * Show the form for creating a new augmentation.
     *
     * @return Illuminate\View\View
     */
    public function create()
    {
        $categories = Category::all()->pluck('name', 'id');

        return view('augmentations.create', compact('categories'));
    }

    /**
     * Store a new augmentation in the storage.
     *
     * @param App\Http\Requests\AugmentationsFormRequest $request
     *
     * @return Illuminate\Http\RedirectResponse | Illuminate\Routing\Redirector
     */
    public function store(AugmentationsFormRequest $request)
    {
        $team = Team::where('id', Auth::user()->currentTeam->id)->first();
        $owner = $team->owner;
        $owner_id = $team->owner->id;

        if (!$owner->isEnterprise() && $team->metrics->available_experiences == 0) {
            return Redirect::back()->withErrors(
                [
                    'Experiences limit reached for this cloud subscription',
                    'Please upgrade to add additional augmentations'
                ]
            );
        } else {
            try {
                $data = $request->getData();

                Augmentation::create($data);

                !$owner->isEnterprise()
                ? $team->metrics->decrement('available_experiences')
                : Licensed_User_Stats::where('user_id', $owner_id)->increment('experiences');

                return redirect()->route('augmentations.augmentation.index')
                    ->with('success_message', 'Augmentation was successfully added!');
            } catch (\Exception $exception) {
                Log::error('Augmentation store failed: '.$exception->getMessage(), [
                    'user_id' => Auth::id(),
                    'exception' => $exception,
                ]);

                return back()->withInput()
                    ->withErrors(['unexpected_error' => 'Unexpected error occurred while trying to process your request!']);
            }
        }
    }



    /**
     * Display the specified augmentation.
     *
     * @param int $id
     *
     * @return Illuminate\View\View
     */
    public function show($id)
    {
        $ARGroup = \Auth::user()->currentTeam->id;
        $augmentation = Augmentation::where('team_id', $ARGroup)->with('category')->findOrFail($id);

        return view('augmentations.show', compact('augmentation'));
    }


    /**
     * Show the form for editing the specified augmentation.
     *
     * @param int $id
     *
     * @return Illuminate\View\View
     */
    public function edit($id)
    {
        $ARGroup = \Auth::user()->currentTeam->id;
        $augmentation = Augmentation::where('team_id', $ARGroup)->findOrFail($id);
        $categories = Category::all()->pluck('name', 'id');

        return view('augmentations.edit', compact('augmentation', 'categories'));
    }


    /**
     * Update the specified augmentation in the storage.
     *
     * @param  int $id
     * @param App\Http\Requests\AugmentationsFormRequest $request
     *
     * @return Illuminate\Http\RedirectResponse | Illuminate\Routing\Redirector
     */
    public function update($id, AugmentationsFormRequest $request)
    {
        $ARGroup = \Auth::user()->currentTeam->id;
        $augmentation = Augmentation::where('team_id', $ARGroup)->findOrFail($id);

        // To delete the last video before creating a new one
        if ($request->hasFile('video_url')) {
            Storage::disk('s3')->delete($augmentation->video_url);
        }

        try {
            $data = $request->getData();

            $augmentation->update($data);

            // To set status processing if the job has not finished
            if ($request->hasFile('target_image_url') && $augmentation->vuforia_duplicated == 1) {
                $augmentation->status = 'processing';
                $augmentation->save();
            }

            return redirect()->route('augmentations.augmentation.index')
                ->with('success_message', 'Augmentation was successfully updated!');
        } catch (\Exception $exception) {
            return redirect()->route('augmentations.augmentation.index')
                ->withErrors(['unexpected_error' => 'Unexpected error occurred while trying to process your request!']);
        }
    }





    /**
     * Remove the specified augmentation from the database.
     *
     * @param  int $id
     * @param  User $user
     *
     * @return Illuminate\Http\RedirectResponse | Illuminate\Routing\Redirector
     */
    public function destroy($id, $user)
    {
        $team = Team::where('id', Auth::user()->currentTeam->id)->first();
        $owner = $team->owner;
        $owner_id = $team->owner->id;

        $augmentation = Augmentation::findOrFail($id);

        try {
            $augmentation->delete();

            $owner->isEnterprise()
            ? Licensed_User_Stats::where('user_id', $owner_id)->decrement('experiences')
            : $augmentation->team->metrics->increment('available_experiences');

            return;
        } catch (Exception $exception) {
            return redirect()->route('augmentations.augmentation.index')
                    ->withErrors(
                        [
                            'unexpected_error' => 'Unexpected destroy error occurred while trying to process your request!'
                        ]
                    );
        }
    }


    public static function getThumb($liveTarget)
    {
    
      $url = $liveTarget;
      $old_file_name = basename($liveTarget);
      $new_file_name = 't'.$old_file_name;
      $thumb = str_replace($old_file_name, $new_file_name, $url);


      return ($thumb);
    }




    public function uptest(Request $request)
    {
        $this->validate($request, [
            'image' => 'image64:jpeg,jpg,png',
           'name' => 'required',
         ]);
        return ("Vue Triggered Controller Post");
    }



        /**
         * Display a listing of the augmentations.
         *
         * @return Illuminate\View\View
         */
         //Shows Only PUBLIC searchable remARs
        // public function listall()
        // {
        //  //$augmentations = Augmentation::paginate(10);
        //  $this->middleware('dev');
        //  //$augmentations = Augmentation::where('active','active_true')->paginate(10);
        //  $augmentations = Augmentation::where('active','true')->select('name','armode','live_target_display','live_arlogo','landing_page_url','discription')->orderBy('augmentations.updated_at','DESC')->paginate(150);
        //   // $augmentations = Augmentation::paginate(10);
        //  //$augmentations = Augmentation::paginate(10)->select('name','armode','target_image_url','ar_logo_url','landing_page_url','discription')->get();
        // return view('augmentations.list', compact('augmentations'));
        //
        //  //return ($augmentations);
        // }




        /**
         * Display a listing of the augmentations.
         *
         * @return Illuminate\View\View
         */
         //Shows Only PUBLIC searchable remARs
    public function search()
    {
        $this->middleware('web');
        $augmentations = Augmentation::where('active', 'true')->where('searchable', 'public')->select('name', 'armode', 'live_target_display', 'live_arlogo', 'landing_page_url', 'discription')->orderBy('augmentations.updated_at', 'DESC')->paginate(6);
        return view('augmentations.search', compact('augmentations'));
        //('augmentations/search', compact('augmentations'));
    }
}
