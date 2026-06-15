@extends('spark::layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="panel panel-default" style="background-image:url('/img/parallaxREMG2.jpg'); background-size: cover; background-attachment: fixed;">
                <div class="panel-heading text-center" style="color:rgb(30, 70, 110); background-image:url('/img/parallaxREMG.jpg'); background-size: cover; background-attachment: fixed;">Login</div>

                <div class="panel-body">
                    @include('spark::shared.errors')

                    <!-- EmailVerification failed if the user tries to login without having verified -->
              @if (session('status'))
                 <div class="alert alert-success h2">
                     {!! session('status') !!}
                 </div>
             @endif

                    <form class="form-horizontal" role="form" method="POST" action="/login">
                    @csrf

                        <!-- E-Mail Address -->
                        <div class="form-group">
                            <label class="col-md-4 control-label">E-Mail Address</label>

                            <div class="col-md-6">
                                <input type="email" class="form-control" name="email" value="{{ old('email') }}" autofocus>
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="form-group">
                            <label class="col-md-4 control-label">Password</label>

                            <div class="col-md-6">
                                <input type="password" class="form-control" name="password">
                            </div>
                        </div>

                        <!-- Remember Me -->
                        <div class="form-group">
                            <div class="col-md-6 col-md-offset-4">
                                <div class="checkbox">
                                    <label>
                                        <input type="checkbox" name="remember"> Remember Me
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Login Button -->
                        <div class="form-group">
                            <div class="col-md-8 col-md-offset-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa m-r-xs fa-sign-in"></i>Login
                                </button>

                                <a class="btn btn-link" href="{{ url('/password/reset') }}">Forgot Your Password?</a>
                            </div>
                        </div>
                    </form>

                    {{-- <hr> --}}
                    <!-- Social login -->
                       {{-- <div class="text-center">
                         By logging in with Facebook, you agree to accept the ARConnex Inc. <a href="https://ARConnex.com/terms-of-service/" target="_blank">Terms Of Service</a><br> --}}
                        {{-- <a href="{{ url('/login/twitter') }}" class="btn btn-success" role="button">
                            Twitter
                        </a> --}}
                        {{-- <a href="{{ url('/login/facebook') }}" class="btn btn-info" role="button"> --}}
                            {{-- <a href="{{ url('/login/facebook') }}" >
                          <img src="img/facebook-sign-in-button.png" style="width:300px; margin-top:20px;">
                        </a> --}}
                        {{-- <a href="{{ url('/login/linkedin2') }}" >
                      <img src="img/Sign-In-Large---Default.png" style="width:250px; margin-top:20px;">
                    </a> --}}
                    {{-- </div> --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
