<?php

namespace App\Http\Controllers\Auth;

use Jrean\UserVerification\Traits\VerifiesUsers;
use Jrean\UserVerification\Facades\UserVerification;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Spark\Events\Auth\UserRegistered;
use Laravel\Spark\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\RedirectsUsers;
use Laravel\Spark\Contracts\Http\Requests\Auth\RegisterRequest;
use Laravel\Spark\Contracts\Interactions\Auth\Register;
use Illuminate\Auth\Events\Registered;
use Laravel\Spark\Spark;


class RegisterController extends Controller


{
    use RedirectsUsers;
    use VerifiesUsers;


    /**
     * Create a new authentication controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest', ['except' => ['getVerification', 'getVerificationError']]);
        $this->redirectAfterVerification = '/login';
    }

    /**
     * Handle a registration request for the application.
     *
     * @param  RegisterRequest  $request
     * @return Response
     */
    public function register(RegisterRequest $request)
    {

     $user = Spark::interact(Register::class, [$request]);
      UserVerification::generate($user);
        event(new UserRegistered($user));
      UserVerification::send($user, 'ARConnex Email Verification');
        return response()->json([
           'redirect' => '/login'
            ]);

    }
}
