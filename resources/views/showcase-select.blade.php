@extends('spark::layouts.app')

@section('content')

    @if(Session::has('success_message'))
        <div class="alert alert-success">
            <span class="glyphicon glyphicon-ok"></span>
            {!! session('success_message') !!}

            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>

        </div>
    @endif



        @if(count($augmentations) == 0)
            <div class="panel-body text-center">
                <h4>No Augmentations Available!</h4>
            </div>
        @else


        <div class="panel-body ">
          <h5>Available Showcase Experiences = {{count($augmentations)}}</h5>

          <h5>Active Showcase Experiences = {{$showcaseactive->count()}}</h5>


                     @foreach($augmentations as $augmentation)
                       <div class="border border-primary" style="width:300px; height:380px; display:inline-grid; border-style: solid;border-width: medium; margin: 5px; padding:10px; ">
                            <div class="">
                              <a href= "{{ $augmentation->live_target_display }}" target="_blank"><img class="pull-right" style="max-width:100px; max-height:100px;" src="{{ $augmentation->live_target_display }}" alt=" {{ substr($augmentation->name, 0,-14) }}"> </a></td>

                            <div class="small">   @foreach($augmentation['user_id'] as $user_id)
                               UserID:{{$user_id->id}}</br>
                              Name:{{$user_id->name}} </br>
                               <a href=mailto:{{$user_id->email}}>{{$user_id->email}}</a>
                               @endforeach
                           </div>
                            <div class="text-secondary ">Name: {{  substr($augmentation->name, 0,-14)  }} </div>
                          <div class="text-secondary "> Mode:{{ $augmentation->armode }} </div>


                              </br>
                                 <a href="showcase-set/{{ $augmentation->id }}/{{ $augmentation->count }}">
                                   @if($augmentation->showcase_active == 1)

                                     <button class="btn btn-success btn-lg btn-block" aria-hidden="true" type='submit'> Live in Showcase - Remove </button>
                                  @else

                                     <button class="btn btn-danger btn-lg btn-block" aria-hidden="true" type='submit'> Not in Showcase - Add </button>
                                 @endif

                                </a>

                            </div>
                            <div class="small"><h6>ID:{{$augmentation->id}} - Views:{{ $augmentation->count }} - Discription: {{ $augmentation->discription }}</h6></div>
                            <div class="bg-info"> </br> <a href="arconnexdl://view?ar&{{ $augmentation->targetid }}"><button class="btn btn-default btn-block btn-lg " aria-hidden="true">MOBILE DEEPLINK</button></a></br></div>


                          </div>
                     @endforeach

        </div>








        <div class="panel-footer">

        </div>

        @endif

    </div>
@endsection
