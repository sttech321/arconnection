<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\RegisterRequest;
use App\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Spark\Events\Auth\UserRegistered;
use Laravel\Spark\Interactions\Auth\Register;
use Laravel\Spark\Spark;
use Symfony\Component\HttpFoundation\ParameterBag;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // return UserResource::collection(User::all());
    }

    /**
     * Federated identity verification via social token
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function federatedIdentity(Request $request)
    {
      $validator = Validator::make($request->all(), [
          'provider' => 'required|in:facebook,linkedin',
          'token' => 'required|string|min:20|max:400', //@todo check token length
          'deviceid' => 'required|string|min:20|max:400'
      ]);



      if ($validator->fails()) {
          return response()
              ->json(['error' => 'No valid token.'], 403);
      }

      $socialite = Socialite::driver($request->get('provider'))->userFromToken($request->get('token'));

      $user = User::where(['email' => $socialite->email])->get();

      //
      //$password = $request->get('deviceid');

      // Log::info('User- '.$user);

      //$password= Hash::make(Str::random());

      $data = null;
      if (blank($user)) {
          $registerRequest = RegisterRequest::create('', 'POST', [
              'team' => $socialite->name,
              'name' => $socialite->name,
              'email' => $socialite->email,
              'password' => null,
          ]);
          // Log::info('UserTried to register- '.$user);
          $user = Spark::interact(
              Register::class, [$registerRequest]
          );
          $user->password = null;
          $user->provider = $request->get('provider');
          $user->save();
          event(new UserRegistered($user));



          $data = [
          'grant_type' => 'password',
          'client_id'=> env('ARCONNEX_MOBILE_PW_GRANT_ID'),
          'client_secret'=> env('ARCONNEX_MOBILE_PW_GRANT_KEY'),
          'username' => $socialite->email,
          'password' => "null",
          'scope' => '',
          ];


      } else {
          $user = $user->first();
          // Log::info('UserAlreadyregistered- '.$user);
          //$pass= $user->password;

          $data = [
         'grant_type' => 'password',
         'client_id'=> env('ARCONNEX_MOBILE_PW_GRANT_ID'),
         'client_secret'=> env('ARCONNEX_MOBILE_PW_GRANT_KEY'),
         'username' => $socialite->email,
         'password' => "null",
         'scope' => '',
         ];


      }



  $request = Request::create('/oauth/token', 'POST', $data);
  $content = json_decode(app()->handle($request)->getContent());

    return response()->json($content);


    }

    /**
     * Federated identity verification via social token
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function guestIdentity(Request $request)
    {
        $validator = Validator::make($request->all(), [
            //'team' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:355',
            //'password' => 'required|string|min:6',

        ]);

        if ($validator->fails()) {
            return response()
                ->json(['error' => 'No valid token.'], 403);
        }

        //$socialite = Socialite::driver($request->get('provider'))->userFromToken($request->get('token'));

        $user = User::where(['email' => $request->email])->get();

        //$password= Hash::make(Str::random());
        if (blank($user)) {
            $registerRequest = RegisterRequest::create('', 'POST', [
                'team' => "ARConnex account required",
                'name' => $request->name,
                'email' => $request->email,
                'password' => null,
            ]);

            $user = Spark::interact(
                Register::class, [$registerRequest]
            );
            $user->password = null;
            $user->provider = 'guest';
            $user->save();
            event(new UserRegistered($user));
            //$user->provider = $request->get('guest');
            //$user->save();


        } else {
            $user = $user->first();
        }

         $data = [
        'grant_type' => 'password',
        'client_id'=> env('ARCONNEX_MOBILE_PW_GRANT_ID'),
        'client_secret'=> env('ARCONNEX_MOBILE_PW_GRANT_KEY'),
        'username' => $user->email,
        'password' => "null",
        'scope' => '',
        ];

    $request = Request::create('/oauth/token', 'POST', $data);
    $content = json_decode(app()->handle($request)->getContent());

      return response()->json($content);
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        /** @var ParameterBag $json */
        $json = $request;

        $validator = Validator::make($json->all(), [
            'team' => 'required|string|min:1|max:255',
            'name' => 'required|string|min:1|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:'.Spark::minimumPasswordLength(),
        ]);

        if (!$validator->fails()) {
            $registerRequest = RegisterRequest::create('', 'POST', [
                'team' => $json->get('team'),
                'name' => $json->get('name'),
                'email' => $json->get('email'),
                'password' => Hash::make(str_random(20)),
            ]);

            $user = Spark::interact(
                Register::class, [$registerRequest]
            );

            event(new UserRegistered($user));

            return response()
                ->json($user->toArray());
        } else {
            return response()->json($validator->errors()->all(), Response::HTTP_UNPROCESSABLE_ENTITY);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // return new UserResource(User::find($id));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
