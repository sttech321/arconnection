<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\SocialRequest;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\{FacebookProvider, LinkedInProvider2};

use Laravel\Spark\Events\Auth\UserRegistered;
use Laravel\Spark\Interactions\Auth\Register;
use Laravel\Spark\Spark;
use Illuminate\Support\Facades\Log;

class SocialController extends Controller
{
    /**
     * Redirect the user to the social network authentication page.
     *
     * @param string $provider
     *
     * @return \Illuminate\Http\Response
     */
    public function redirectToProvider(string $provider)
    {
      Log::info('SocialPro- '.$provider);
        return Socialite::driver($provider)->redirect();

    }

    /**
     * Obtain the user information from social network.
     *
     * @param Request $request
     * @param string $provider
     *
     * @return void
     */
    public function handleProviderCallback(Request $request, string $provider)
    {
        /** @var LinkedInProvider|FacebookProvider  $socialiteProvider */
        $socialiteProvider = Socialite::driver($provider);
        Log::info('Social- '.$request);

        $socialUser = $socialiteProvider->user();

        if (!$socialUser->getEmail()) {
            return redirect('/login')->withErrors(['email_required_error' => 'Email is required. Please set email in your profile.']);
        }

        /** @var User $user */
        $user = User::where('email', $socialUser->getEmail())->first();
        if ($user) {
            Auth::login($user);
        } else {
            $socialRequest = SocialRequest::create('', 'POST', [
                'name' => $socialUser->getName(),
                'email' => $socialUser->getEmail(),
                'password' => null,
                'team' => $socialUser->getName() . ' ARGroup'
            ]);

            Auth::login($user = Spark::interact(
                Register::class, [$socialRequest]
            ));

            $user->password = null;
            $user->provider = $provider;
            $user->save();

            event(new UserRegistered($user));
        }

        return redirect()->route('home');
    }


}
