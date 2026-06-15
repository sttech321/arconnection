@extends('spark::layouts.app')
<?php $currentTeam = auth()->user()->currentTeam; ?>
@section('content')
<div class="parallax2">
    @if(Session::has('success_message'))
        <div class="alert alert-success">
            <span class="glyphicon glyphicon-ok"></span>
            {!! session('success_message') !!}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- active page --}}
      <div class="col-md-12 col-sm-12 col-xs-12" style="padding-top:5px;  ">
        <i class="fa fa-cloud-upload " style="color:red;"></i> PushAR <span style="font-size:.7em;">Publish-Edit-Delete</span> </div>


    <div class="" style="margin-bottom:0px;">
      <div class="dropdown" style="font-size:18px;" >
            @if($currentTeam)
              <a href="" class="dropdown-toggle btn btn_primary btn-sm " data-toggle="dropdown" role="button" aria-expanded="false"
              style="color:#000000;display:inline-block; border:1px solid #999; border-radius:10px; margin:5px; padding-top:5px;padding-bottom:5px;background-color:#fff;">
                  Active ARGroup-  <strong>{{ $currentTeam->name }}</strong>
                  <span class="caret"></span>
              </a>
              <ul class="dropdown-menu" role="menu">
                  <li><a href="../settings/ARGroups/{{$currentTeam->id}}/">Profile</a></li>
                  <li><a href="../settings/ARGroups/{{$currentTeam->id}}#/membership/">Members</a></li>
                  @if(!Auth::user()->isEnterprise())
                  <li><a href="../settings/ARGroups/{{$currentTeam->id}}#/subscription">Subscription</a></li>
                  <li><a href="../settings/ARGroups/{{$currentTeam->id}}#/invoices">Invoices</a></li>
                  @endif
                  @include('spark::nav.teams')
              </ul>
          @endif
    </div>



    <div class="panel-heading " style="text-align:center;">
        <div class="" style="text-align:center;">
            <div class="">ARGroup: <strong>{{Auth::user()->currentTeam->name}}
              <img src="{{Auth::user()->currentTeam->photo_url}}" class="team-photo-icon spark-nav-profile-photo m-r-xs" alt="ARGroup {{Auth::user()->currentTeam->name}}  Image">
           </div>

             @if(Auth::user()->isViewable($currentTeam))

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

           <a href="/augmentations/create" class="text-center"
           style="display:inline-block; border:1px solid #abb9c2; border-radius:10px; margin:12px; background-color:#fff;">
               <span class="navbar-icon"
           style="top:2px; color:#ff0000; padding:20px;">

                   <i class="fa fa-tasks fa-2x"
           style="background-color:#fff;">
           <br><div
           style=" color:#000;font-family:sans-serif; font-size:.4em;">
            Create</div></i></span>
           </a>
         @endif

         </div>




    {{-- Spacer --}}
      <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12" style="padding-top:20px;  "></div>
      </div>

    {{-- Spacer --}}

    @if(count($augmentations) == 0)
        <div class="panel-body text-center">
            <h4>Create some AR to begin.</h4>
            <a href="https://arconnex.com/how-to-create-codeless-augmented-reality/" target="_blank" class=""  >
            <h4>  <span class="inline-block glyphicon glyphicon-education"></span> Learn How
            </a></h4>

        </div>
    @else

  @if(Auth::user()->isViewable($currentTeam))

  <div class="ar-card-items">
   @foreach($augmentations as $augmentation)
    @if($augmentation->armode=='Video-AR')

        <div class="ARpane-D videoMode">
    @else

        <div class="ARpane-V threeDMode">
    @endif


{{-- Name --}}
    <div>
      <h6 class="" style="height:33px; margin-left:0px; padding:10px; background-color:#485167; color:#fff; border-radius:11px;font-size:11px">
        {{-- AR Name Trim the UUID from the end --}}
         AR Name: <strong> {{ substr($augmentation->name, 0,-14) }}  </strong>


      </h6>
    </div>

    <div class="clearfix"></div>
{{-- target --}}
    <div class="">
        <div class="pull-left ARTargetpane-V  " style="background-color:#485167">
          @inject('provider', 'App\Http\Controllers\AugmentationsController')
            <a href="{{ $augmentation->live_target_display}}" target="_blank">
                <img style="max-width:100%; max-height:100%;" src="{{ $provider::getThumb($augmentation->live_target_display) }}" alt="Target Image">
           </a>
        </div>
    </div>

    <div class="pull-left text-center" style="padding:5px; background-color:#485167; color:#fff; width:150px">
        AR Type :<strong style="@if( $augmentation->armode=='Video-AR') color:#7adb0a @else color:#4cbdff @endif"> {{ $augmentation->armode }} </strong>
    </div>

    <div class="pull-left" style="padding:5px; background-color:#485167; color:#fff; width:150px">
        @if($augmentation->searchable ==='public')
            Target is<span class="badge selected-color" >{{ $augmentation->searchable }}</span>
        @else
            Target is<span class="badge deselected-color">{{ $augmentation->searchable }}</span>
        @endif
    </div>

    <div class="pull-left" style="padding:5px; background-color:#485167; color:#fff; width:150px">
        @if( $augmentation->active==='true')
            Cloud is<span class="badge selected-color" >Active</span>
        @else
            Cloud is<span class="badge deselected-color">Inactive</span>
        @endif
    </div>
      {{-- CTA --}}
        <div class="pull-left text-center checker" style="padding-top:5px;  color:#fff; width:150px; height:60px; ">
           @if( $augmentation->live_cta!=null)
            <a href="{{$augmentation->landing_page_url}}" target="_blank" style="font-size:.8em; color:#000;">
              <img width="150px" height="50px" src="{{$augmentation->live_cta}} ">
              {{-- <span class="badge" style="font-size:1em; padding:0px; margin:0px;background-color:#fff;color:#000">Call to Action Link</span> --}}
            </a>
           @endif

       </div>

<div class="clearfix"></div>


{{-- logo --}}
     <div class="panel panel-default checker pull-left" style="margin:0px; height:55px; width:55px">
     @if( $augmentation->live_arlogo!=null)
       <img style="margin-left:0px;" width="50px" height="50px" src="{{$augmentation->live_arlogo}} ">
     @endif
   </div>

  <div class="">
    <p class="" style="height:76px; width:155px background-color:#fff; padding:0px;font-size:.9em; font-weight:normal; line-height:1.1em;">
      {{ str_limit($augmentation->discription, 250) }}
    </p >

  </div>


<div class="clearfix"></div>
<div class="text-center">
    <span class="badge badge-primary"> {{ $augmentation->category ? $augmentation->category->name : 'No Category' }} </span>
</div>
<div class="text-center">

  @if (Auth::user()->roleOn(Auth::user()->currentTeam) === 'publisher' || Auth::user()->roleOn(Auth::user()->currentTeam) === 'editor' || Auth::user()->roleOn(Auth::user()->currentTeam) === 'owner'|| Auth::user()->roleOn(Auth::user()->currentTeam) === 'member')

      @if($augmentation->is_onReco=== null)

        <form action="/augmentations/removear/{{ $augmentation->id }}" method="post" style='display: inline'>
        @method('delete')
        @csrf

            <div class="btn-group text-center" role="group" style="padding-top:5px; padding-left:8px; padding-bottom:5px">

                <a href="{{ route('augmentations.augmentation.edit', $augmentation->id ) }}" class="btn btn-primary" title="Edit Augmentation">Edit this AR
                  <span class="glyphicon glyphicon-pencil" aria-hidden="true"></span>
                </a>



                {!! Form::button('Delete AR <span class="glyphicon glyphicon-trash" aria-hidden="true"></span>',
                    [
                        'type'    => 'submit',
                        'class'   => 'btn btn-danger',
                        'title'   => 'Delete Augmentation',
                        'onclick' => 'return confirm("' . 'Are you sure you want to Delete this Augmentation?' . '")'
                    ])
                !!}
            </div>

        </form>

      @else

      <form action="/augmentations/removear/{{ $augmentation->id }}" method="post" style='display: inline'>
        @method('delete')
        @csrf

          <div class="btn-group  text-center" role="group" style="padding-top:5px; padding-left:0px; padding-bottom:5px;">

              <a href="{{ route('augmentations.augmentation.show', $augmentation->id ) }}" class="btn btn-lg  btn-info" title="Show Augmentation">
                  Show <span class="glyphicon glyphicon-open" aria-hidden="true"></span>
              </a>

              <a href="{{ route('augmentations.augmentation.edit', $augmentation->id ) }}" class="btn btn-lg  btn-primary " title="Edit Augmentation">
                Edit this AR <span class="glyphicon glyphicon-pencil" aria-hidden="true"></span>
              </a>

              {!! Form::button('<span class="glyphicon glyphicon-trash" aria-hidden="true"></span>',
                  [
                      'type'    => 'submit',
                      'class'   => 'btn btn-lg  btn-danger',
                      'title'   => 'Delete Augmentation',
                      'onclick' => 'return confirm("' . 'Delete Augmentation?' . '")'
                  ])
              !!}

          </div>

        </form>

      @endif

    @else
      <a href="{{ route('augmentations.augmentation.show', $augmentation->id ) }}" class="btn btn-lg  btn-info" title="Show Augmentation">
          Show <span class="glyphicon glyphicon-open" aria-hidden="true"></span>
      </a>
    @endif


    </div>


{{-- Logic here to
1 see if transocing job is complete -trigger by refreash checked
2 store the status of the AR and apply appropriate UI  Transcoding and a refresh lands on publish button if good -
3 then Publish updates one of several reco functions based on type. --}}
 {{--
 Here we make metadata and update create delete AR cloud databases and media  writes or cleanups.

status =  processing -- staged-- submiting  -- live

status =  processing - video audio image transcoding
status =  staged -- Transcode complete --ready to push live
      status =  submitting -- Pushlive - waiting for responce result(check similarity of target if good submitt)
status =  live -- responce result == LIVE or post error/

paths
edit - needs meta,
edit - no meta needed  db write only

create - allways needs meta



audio video

stages processing live avtive

--}}


<div style="background-color:#485167; height:26px; color:orange; text-align:center"><h4 style="color:white; padding:5px;">Publishing Status</h4></div>

{{-- NEW AR --}}
{{-- @if( $augmentation->is_onReco === null  && $augmentation->status ==='processing') --}}
@if( $augmentation->status ==='processing')
    <span class="btn btn-default btn btn-block"><div class="loader"></div><span> PROCESSING...<span></span>
    <div class="panel panel-default" style="margin-bottom:0px;">
        <div class="panel-heading clearfix">
              <a href="" class="btn btn-large btn-success" title="refresh">
              refresh<span class="glyphicon glyphicon-refresh" aria-hidden="true"></span>
            </a> <span class="vcenter p"> Status:<strong style="color:green">Transcoding</strong></span>
        </div>
    </div>


{{-- AR Ready to Upload to Reco--}}
@elseif($augmentation->status ==='staged')

    <div class="panel panel-default" style="margin-bottom:0px;">
          <div class="panel-heading clearfix">
            <a href="" class="btn btn-large btn-success" title="refresh"></a>
            <span class="vcenter p"> Status:<strong style="color:red">Ready to publish</strong></span>
          </div>
    </div>
          {{-- JOBS ARE DONE PUBLISH LIVE BUTTON --}}
            @if (Auth::user()->roleOn(Auth::user()->currentTeam) === 'publisher' || Auth::user()->roleOn(Auth::user()->currentTeam) === 'owner')


                  <form action="/augmentations/{{ $augmentation->id }}" method="post" style='display: inline'>
                  @csrf
                  <div class="" style="padding-top:15px; padding-left:04px">
                      {!! Form::button('<span class="glyphicon glyphicon-cloud h4" aria-hidden="false"> Push to Cloud</span>',
                      [
                      'type'    => 'submit',
                      'class'   => 'btn btn-danger btn btn-block',
                      'title'   => 'Publish Augmentation',
                      'onclick' => 'return confirm("' . 'Your AR experience is ready to publish. If Active Your ARGroup views will be utilized.  Yes, Push to my ARGroup.' . '")'
                       ]) !!}
                  </div>
                  </form>
                {{-- insufficient roll to publish --}}
                @else
                   <h3 style="text-align:center;"> Staged for Publisher</h3>
                @endif

          {{-- No JOBS so DONE - PUBLISH LIVE BUTTON --}}
  @elseif( $augmentation->is_onReco === null  && $augmentation->armode=='3D-AR' && $augmentation->audio_url===null)
                    <div class="panel panel-default" style="margin-bottom:0px;">
                        <div class="panel-heading clearfix">
                          <span class="vcenter p"> Status:<strong style="color:green">Ready to publish</strong></span>
                        </div>
                    </div>
            {{-- JOBS ARE DONE --}}
            @if (Auth::user()->roleOn(Auth::user()->currentTeam) === 'publisher' || Auth::user()->roleOn(Auth::user()->currentTeam) === 'owner')

                      <form action="/augmentations/{{ $augmentation->id }}" method="post" style='display: inline'>
                      @csrf
                      <div class="" style="padding-top:15px; padding-left:04px">
                          {!! Form::button('<span class="glyphicon glyphicon-cloud h4" aria-hidden="false"> Push to Cloud</span>',
                          [
                          'type'    => 'submit',
                          'class'   => 'btn btn-danger btn btn-block',
                          'title'   => 'Publish Augmentation',
                          'onclick' => 'return confirm("' . 'Your AR experience is ready to publish. If Active your ARGroups views will be utilized.  Yes, Push to my ARGroup.' . '")'
                          ])
                          !!}
                        </div>
                        </form>
                      @else
                         <h3 style="text-align:center;"> Staged for Publisher</h3>
                      @endif
    {{-- @elseif( $augmentation->is_onReco === null && $augmentation->status ==='submitting')

                  <span class="btn-default btn btn-block"><div class="loader"></div><span>Publishing to the ARGroup<span></span>

                    <div class="panel panel-default" style="margin-bottom:0px;">
                        <div class="panel-heading clearfix">
                              <a href="" class="btn btn-large btn-success" title="refresh">
                              refresh <span class="glyphicon glyphicon-refresh" aria-hidden="true"></span>
                            </a> <span class="vcenter p"> Status:<strong style="color:black"> Publishing...</strong></span>
                        </div>
                    </div>

                  @elseif( $augmentation->is_onReco === 1 && $augmentation->status ==='submitting')

                  <span class="btn-default btn btn-block"><div class="loader"></div><span>Updating the ARGroup<span></span>

                    <div class="panel panel-default" style="margin-bottom:0px;">
                        <div class="panel-heading clearfix">
                              <a href="" class="btn btn-large btn-success" title="refresh">

                            </a> <span class="vcenter p"> Status:<strong style="color:black"> Updating Live AR...</strong></span>
                        </div>
                    </div> --}}



{{-- INACTIVE --}}
 @elseif( $augmentation->is_onReco === 1 && $augmentation->status ==='live' && $augmentation->active==='false')

                    <div class="panel panel-default" style="margin-bottom:0px;">
                        <div class="panel-heading clearfix">
                              <a href="" class="btn btn-large btn-success btn-warning btn-error" title="refresh">refresh
                                <span class="glyphicon glyphicon-refresh" aria-hidden="true"></span>
                              </a>
                              <span class="vcenter p"> Status: <strong style="color:red">InActive </strong></span>
                               <br>
                              <span style="color:gray">
                              Edit Augmentation to activate.
                              </span>
                        </div>
                    </div>

  @elseif( $augmentation->is_onReco === 1 && $augmentation->status ==='live')

                    <div class="panel panel-default" style="margin-bottom:0px;">
                        <div class="panel-heading clearfix text-center">
                          <i class="glyphicon glyphicon-cloud" style="color:#0b89fe;font-size:30px;"></i>  <span  style="font-size:2em;color:#0b89fe; text-align:center;  "><strong>LIVE</strong></span>
                        </div>
                    </div>
                    <div class="panel panel-default" style="margin-bottom:0px;">
                        <div class="clearfix text-center">
                          DeepLink</br> <a href="arconnexdl://view?ar&{{$augmentation->targetid}}" class="vcenter" style="font-size:9px;" >arconnexdl://view?ar&{{$augmentation->targetid}} </a>
                        </div>
                    </div>


  @endif
          <div class="clearfix"></div>

  </div>
  @endforeach
</div>

  </div>

</div>

@else
  <div class="col-md-12 col-sm-12 col-xs-12 text-center" style="padding-top:30px; ">
    <h4>You must be an "Editing" member or Owner to access the <strong> {{$currentTeam->name}} </strong> on this page. </h4>
    <h5>You are an "Audience" member of ARGroup: <strong> {{$currentTeam->name}}. </strong> </h5>
    <h5>Use the "AR Communicator" in your AR mobile app to view an experience AR Cloud: {{$currentTeam->name}} makes available.</h5>
  </div>

@endif


        <div class="panel-footer">
            {!! $augmentations->render() !!}




            <a href="/home">
              <button type="button" class="btn btn-primary btn-block  " style="margin-top:40px; text-align:center; height: 70px;">
              <span class="inline-block glyphicon glyphicon-th-list"></span> Home
            </button>
            </a>
            <a href="#">
              <button type="button" class="btn btn-primary btn-block  " style="margin-top:40px; text-align:center; height: 70px;">
              <span class="inline-block glyphicon glyphicon-th-list"></span> Top of page
            </button>
            </a>

                  {{-- <a type="button" class="btn btn-primary btn-block  " style="margin-top:40px; text-align:center; height: 70px;" href='#'>Top of Page</a> --}}

        </div>

        @endif

    </div>






@endsection
