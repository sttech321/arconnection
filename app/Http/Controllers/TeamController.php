<?php

namespace App\Http\Controllers;

use App\Team;
use App\User;
use Laravel\Spark\Spark;
use Illuminate\Http\Request;
use App\Events\ViewPackPurchased;
use Illuminate\Support\Facades\Auth;
use App\Events\CreateEnterpriseCloud;
use App\Models\TeamUser;
use Laravel\Spark\Contracts\Repositories\TeamRepository;
use Laravel\Spark\Contracts\Interactions\Settings\Teams\CreateTeam;
use Laravel\Spark\Http\Controllers\TeamController as SparkTeamController;

class TeamController extends SparkTeamController
{
    /**
     * Switch the current team the user is viewing.
     *
     * @param  Request  $request
     * @param  \Laravel\Spark\Team  $team
     * @return Response
     */
    public function switchCurrentTeam(Request $request, $team)
    {
        abort_unless($request->user()->onTeam($team), 404);

        $request->user()->switchToTeam($team);

        return redirect()->route('home');
    }

    /**
     * Creates a charge. View packs purchase.
     *
     * @param  $team_id
     * @return Response
     */
    public function buyViewPacks(Request $request)
    {
        $team = Team::findOrFail($request['teamId']);
        $quantity = $request['quantity'];

        if ($request['quantity'] <= 0) {
            return response()->json(["status" => false, "message" => "This value must be greater than or equal to 1"], 422);
        }
        
        return event(new ViewPackPurchased($team, $quantity));
    }

    /**
     * Creates a subscription charge.
     *
     * @param  $team_id
     * @return Response
     */
    public function createSubscription($team_id)
    {
        $team = Team::find($team_id);

        $subscription = $team->newSubscription('default', request()->plan)->create();

        if ($subscription) {
            return response()->json(["status" => true], 200);
        } else {
            return response()->json(["status" => false], 400);
        }
    }

    /**
     * Creates a enterprise cloud without sending the subscription notification
     *
     * @param  Request  $request
     * @return Response
     */
    public function createEnterpriseCloud(Request $request)
    {
        if (!Spark::createsAdditionalTeams()) {
            abort(404);
        }

        $team = new Team();
        $team->name = $request->name;
        $team->owner_id = Auth::user()->id;
        $team->trial_ends_at = null;
        $team->save();

        $team_user = new TeamUser();
        $team_user->team_id = $team->id;
        $team_user->user_id = Auth::user()->id;
        $team_user->role = 'owner';
        $team_user->save();
                
        event(new CreateEnterpriseCloud($team));
    }
}
