<?php

namespace App\Http\Controllers;

use App\User;
use App\Models\Viewcount;
use App\Models\Team_count;
use App\Models\Augmentation;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class TeamCountController extends Controller
{
    /**
     * Store a new view record "one per ARGroup" in the Team_count table.
     *
     * @param App\Http\Requests\ $request
     *
     * @return Illuminate\Http\RedirectResponse | Illuminate\Routing\Redirector
     */
    public function store($data)
    {

        try {
            Team_count::create($data);

            return response()->json(['message' => 'Team_count record successfully added'], 200);
        } catch (Exception $exception) {
            return response()->json(['message' => 'Team_count record Failed'], 304);
        }
    }

    public function UpdateHitCounter($id, $augmentation_id)
    {
        $team_count = Team_count::findOrFail($id);
        $augmentation = Augmentation::where('id', $augmentation_id)->first();
        $owner = $augmentation->team->owner;

        try {
            Team_count::where('id', '=', $id)->increment('total_subscription_views_counted');

            if ($team_count->available_subscription_views == 0) {
                if ($team_count->viewpack > 0) {
                    $team_count->decrement('viewpack');
                }
            } else {
                Team_count::where('id', '=', $id)->decrement('available_subscription_views');
            }


            Augmentation::where('id', $augmentation_id)->increment('reco_view_count');

            return response()->json(['message' => 'Team_count Hit Updated successfully'], 200);
        } catch (Exception $exception) {
            return response()->json(['message' => 'Team Hit record Failed'], 304);
        }
    }

    public function UpdateEntARHitCounter($augmentation_id)
    {
        Augmentation::where('id', $augmentation_id)->increment('reco_view_count');
        return response()->json(['message' => 'EntAR Hit Updated successfully'], 200);
    }


    public function update($counts_id, $data)
    {

        try {
            Team_count::where('id', '=', $counts_id)->increment('times_subscription_changed');

            //Team_count::where('id', '=', $counts_id)->increment('available_subscription_views', $data->);
            Team_count::where('id', '=', $counts_id)->update($data);

            //  Team_count::where('id', '=', $id )->increment('total_subscription_views_counted');
            //  Team_count::where('id', '=', $id )->decrement('available_subscription_views');
            //  Augmentation::where('id',$augmentation_id)->increment('reco_view_count');

            return response()->json(['message' => 'Team_count Hit Updated successfully'], 200);
        } catch (Exception $exception) {
            return response()->json(['message' => 'Team Hit record Failed'], 304);
        }
    }



    /**
     * Display a listing of the augmentations.
     *
     * @return Illuminate\View\View
     */
    public function getViews()
    {

        $ARGroup = \Auth::user()->currentTeam->id;
        $augmentations = Augmentation::where('team_id', $ARGroup)->orderBy('augmentations.updated_at', 'DESC')->paginate(12);

        return view('augmentations.index', compact('augmentations'));
    }



    public function InitARCloudCancel($data, $counts_id)
    {
        try {
            Team_count::where('id', '=', $counts_id)->increment('times_subscription_changed');


            Team_count::where('id', '=', $counts_id)->update($data);
            return response()->json(['message' => 'Cancel successfully'], 200);
        } catch (Exception $exception) {
            return response()->json(['message' => 'Cancel record Failed'], 304);
        }
    }
}
