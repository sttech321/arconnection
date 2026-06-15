@extends('spark::layouts.app')

@section('content')

    <div class="panel panel-default">

        <div class="panel-heading clearfix">

            <div class="pull-left">
                <span class="mt-5 mb-5 ">Create</span><span class="brandART" > AR </span><span class="mt-5 mb-5 "> experience</span>
                <br>
                <a href="{{ URL::previous() }}" class="badge mt-5 mb-5 btn btn-sm"style="font-size:.7em;  color:#a4a4a4 ;background-color:#e3e1e1; border:4px; border-style:double; border-color:#ffffff;"><< Back</a>
            </div>

            <div class="btn-group pull-right" role="group">


              {{-- <div class="col-md-5 col-sm-5 col-xs-12"style=" padding:5px;  "> --}}
                  <div class="text-center" >

                      {{-- <a href="/augmentations/create" class="text-center"
                      style="display:inline-block; border:1px solid #abb9c2; border-radius:10px; margin:12px; background-color:#fff;">
                          <span class="navbar-icon"
                      style="top:2px; color:#ff0000; padding:20px;">

                              <i class="fa fa-tasks fa-2x"
                      style="background-color:#fff;">
                      <br><div
                      style=" color:#000;font-family:sans-serif; font-size:.4em;">
                       CreateAR</div></i></span>
                      </a> --}}
{{--
                      <a href="/augmentations" class="text-center"
                      style="display:inline-block; border:1px solid #abb9c2; border-radius:10px; margin:12px; background-color:#fff;">
                          <span class="navbar-icon"
                     style="top:2px; color:#ff0000; padding:20px;">

                              <i class="fa fa-cloud-upload fa-2x"
                      style="background-color:#fff;">
                      <br><div
                      style=" color:#000;font-family:sans-serif; font-size:.4em;">
                       PushAR</div></i></span>
                      </a> --}}


                      <a href="/home" class="text-center"
                      style="display:inline-block; border:1px solid #abb9c2; border-radius:10px; margin:12px; background-color:#fff;">
                          <span class="navbar-icon"
                      style="top:2px; color:#555555; padding:20px;">

                              <i class="fa fa-home fa-2x"
                      style="background-color:#fff;">
                      <br><div
                      style=" color:#000;font-family:sans-serif; font-size:.4em;">
                       Home</div></i></span>
                      </a>

                      <a href="/learn" class="text-center"
                      style="display:inline-block; border:1px solid #abb9c2; border-radius:10px; margin:12px; background-color:#fff;">
                          <span class="navbar-icon"
                      style="top:2px; color:#555555; padding:20px;">

                              <i class="fa fa-play fa-2x"
                      style="background-color:#fff;">
                      <br><div
                      style=" color:#000;font-family:sans-serif; font-size:.4em;">
                       Learn</div></i></span>
                      </a>


                 </div>
             {{-- </div> --}}

                {{-- <a href="{{ route('augmentations.augmentation.index') }}" class="" title="Show All Augmentation">
                    <img src="../img/tileBtn.jpg">

                </a> --}}

            </div>

        </div>
  @if(Auth::user()->isViewable(auth()->user()->currentTeam))
{{-- FormSection --}}

<ar-create-form>
        <div class="panel-body" id="ArCreateForm">

            @if ($errors->any())
                <ul class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <form method="POST" action="/augmentations" class="form-horizontal" name="create_augmentation_form" id="create_augmentation_form" enctype="multipart/form-data">
            @csrf

             @include ('augmentations.form', ['augmentation' => null,])

                         <div>
                           <div class="updateButtonwrapper" id="Step2">
                           <input class="btn btn-primary btn-lg btn-block" type="button" value="Continue to last step >> ">
                           </div>
                         </div><br><br>


            <div>
              <div class="col-md-offset-1 col-md-11 updateButtonwrapper" id="Step3">
                <!-- <button class="btn btn-primary btn-lg btn-block">Process this AR</button> -->
                {!! Form::button('Process this AR',
                    [
                        'type'    => 'submit',
                        'class'   => 'btn btn-primary btn-lg btn-block',
                        'title'   => 'Process this AR',
                        'onclick' => 'return confirm("' . 'The AR Experience is uploading, please wait, you will be redirected once complete.' . '")'
                    ])
                !!}
              </div>
            </div><br><br>

          </form>
        </div>

      </ar-create-form>
    @else
      <div class="col-md-12 col-sm-12 col-xs-12 text-center" style="padding-top:30px; ">
        <h4>You must be an "Editing" member or Owner to modify the <strong> {{auth()->user()->currentTeam->name}} </strong> on this page. </h4>
        <h5>You are an "Audience" member of AR Cloud: <strong> {{auth()->user()->currentTeam->name}}. </strong> </h5>
        <h5>Use the "AR Communicator" in your AR mobile app to view an experience AR Cloud: {{auth()->user()->currentTeam->name}} makes available.</h5>
      </div>

    @endif
    </div>

@endsection
