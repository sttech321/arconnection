<?php

namespace App\Http\Controllers\Api\Admin;

use App\Team;
use App\User;
use Carbon\Carbon;
use App\Licensed_User_Stats;
use App\Models\Augmentation;
use Illuminate\Http\Request;
use App\Models\TeamSubscription;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


    public function index()
    {
        return response()->json(User::paginate(9));
    }

    public function show(Request $request)
    {
        $user = User::findOrFail($request['id']);
        $roles = $user->roles;
        return  response()->json(["user" => $user]);
    }
    public function searchUsers($searchTerm)
    {
        $user = User::where('name', 'LIKE', '%'.$searchTerm.'%')->orWhere('email', 'LIKE', '%'.$searchTerm.'%')->paginate(9);/* ->get() */
        return  response()->json($user);
    }

    public function addRoleToUser(Request $request)
    {
        if ($request['roleEnterprise']== User::LICENSED_GOLD_ROLE || $request['roleEnterprise']== User::LICENSED_PLATINUM_ROLE || $request['roleEnterprise']== User::ADMIN_ROLE) {
            try {
                $user = User::findOrFail($request['id']);

                foreach ($user->teams as $team) {
                    // To unlock clouds created with the free trial ended

                    if ($team->current_billing_plan == null) {
                        $team->trial_ends_at = Carbon::today()->addMonths(48);
                        $team->save();
                    }

                    // //if current_billing_plan is true then is canceled
                    // if ($team->current_billing_plan) {
                    //     $team->current_billing_plan = null;
                    //     $team->save();
                    // }

                    // To unlock clouds with past subscriptions
                    // if (count($team->subscriptions) > 0) {
                    //     // If team_subscriptions.end_at == null means that the team has active subscription.
                    //     // So if team_subscriptions.end_at != null means that the subscription will end at that time
                    //     if ($team->subscriptions[0]->ends_at) {
                    //         $team->subscriptions[0]->ends_at = null;
                    //         $team->subscriptions[0]->trial_ends_at = null;
                    //         $team->subscriptions[0]->save();
                    //     }
                    // }
                }

                $roleEnterprise = $request['roleEnterprise'];
                $user->syncRoles($roleEnterprise);
                $this->initializeUserInLicensedUserStatic($user);
                return $user;
            } catch (\Throwable $th) {
                return $th;
            }
        } else {
            return "Error: This role is not admitted!";
        }
    }

    public function removeRoleToUser(Request $request)
    {
        $roles = [User::LICENSED_GOLD_ROLE, User::LICENSED_PLATINUM_ROLE, User::ADMIN_ROLE];
        $user = User::findOrFail($request['id']);
        Licensed_User_Stats::where('user_id', $request['id'])->delete();
        foreach ($roles as $rol) {
            $user->removeRole($rol);
        }
    }

    /**
     * Updates the enterprise user clouds metrics based on the role
     */
    public function initializeUserInLicensedUserStatic($user)
    {
        $uploadedAugmentation = Augmentation::where('user_id', $user->id)->count();

        $licensed_user = Licensed_User_Stats::updateOrCreate(
            ['user_id' => $user->id],
            ['experiences' => $uploadedAugmentation]
        );
        $licensed_user->save();
    }
}
