@extends('spark::layouts.app')

@section('content')

    <div class="panel panel-default">

        <div class="panel-heading clearfix">

            <div class="pull-left">
                {{-- <h4 class="mt-5 mb-5">Editing - {{ !empty($augmentation->name) ? $augmentation->name : 'Augmentation' }}</h4> --}}
                  <span class="mt-5 mb-5 ">Edit</span><span class="brandART" > AR</span><span class="mt-5 mb-5 "> experience</span>
                  <br>
                  <a href="{{ URL::previous() }}" class="badge mt-5 mb-5 btn " style="font-size:.7em;  color:#ffffff ;background-color:#88a8b3; border:4px; border-style:double; border-color:#ffffff; "><< Back</a>
            </div>

            {{-- <div class="btn-group pull-right" role="group">

                <a href="{{ route('augmentations.augmentation.index') }}" class="" title="Show All Augmentation">
                    <img src="../../img/tileBtn.jpg">
              </a>

            </div> --}}


            <div class="btn-group pull-right" role="group">


              {{-- <div class="col-md-5 col-sm-5 col-xs-12"style=" padding:5px;  "> --}}
                  <div class="text-center" >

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

{{--
                      <a href="/augmentations/create" class="text-center"
                      style="display:inline-block; border:1px solid #abb9c2; border-radius:10px; margin:12px; background-color:#fff;">
                          <span class="navbar-icon"
                      style="top:2px; color:#ff0000; padding:20px;">

                              <i class="fa fa-tasks fa-2x"
                      style="background-color:#fff;">
                      <br><div
                      style=" color:#000;font-family:sans-serif; font-size:.4em;">
                       CreateAR</div></i></span>
                      </a>

                      <a href="/augmentations" class="text-center"
                      style="display:inline-block; border:1px solid #abb9c2; border-radius:10px; margin:12px; background-color:#fff;">
                          <span class="navbar-icon"
                     style="top:2px; color:#ff0000; padding:20px;">

                              <i class="fa fa-cloud-upload fa-2x"
                      style="background-color:#fff;">
                      <br><div
                      style=" color:#000;font-family:sans-serif; font-size:.4em;">
                       PushAR</div></i></span>
                      </a>
 --}}





                 </div>
             {{-- </div> --}}









                {{-- <a href="{{ route('augmentations.augmentation.index') }}" class="" title="Show All Augmentation">
                    <img src="../img/tileBtn.jpg">

                </a> --}}

            </div>











        </div>

        <div class="">

            @if ($errors->any())
                <ul class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            
    <form action="/augmentations/augmentation/{{$augmentation->id}}" method="post" class="form-horizontal" id="edit_augmentation_form" enctype="multipart/form-data">
    @method('put')
    @csrf
            @include ('augmentations.form', ['augmentation' => $augmentation,])
                {{-- <div> --}}
                 <div class="updateButtonwrapper">
                   <div class="formgroup">
                     <div class="col-md-offset-1 col-md-11">
                       {!! Form::submit('Update this AR', ['class' => 'btn btn-primary btn-lg btn-block']) !!}
                     </div><br><br>
                   </div>
                 </div>

            </form>

        </div>
    </div>

@endsection
