@extends('spark::layouts.app')
<?php $currentTeam = auth()->user()->currentTeam; ?>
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
  @if(Session::has('error_message'))
      <div class="alert alert-danger">
          <span class="glyphicon glyphicon-ok"></span>
          {!! session('error_message') !!}
          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
          </button>
      </div>
  @endif

  <!-- ADMIN UI -->
  @if(Auth::user()->isAdmin()) <!-- if admin ui -->
    <admin-ui />
    @else <!-- else admin ui -->

<home :user="user" inline-template>

  <div class="container-fluid parallax">
{{-- HEADER DATA --}}
    <div class="row">

      <div class="col-md-12 col-sm-12 col-xs-12" >
        <span style="padding:5px;margin:5px;" ><strong class="pull-left" > <i class="fa fa-home"></i> Home</strong>
          <span class="pull-right">Total <span class="brandART">AR</span> Groups: {{$teamnames->count()}} </span></span>
      </div>

      <div class="col-md-12 col-sm-12 col-xs-12" >
        <span class="pull-left">{{Auth::user()->name}}</span>
        <div class="pull-right">
        Total<span class="brandART"> AR</span> Experiences: {{$allaugmentations->count()}}
        </div>
     </div>

   </div>

   {{-- Spacer --}}
           <div class="col-md-12 col-sm-12 col-xs-12" style="padding-top:0px;  "></div>
   {{-- Spacer --}}


    <!-- Application Dashboard -->

    <div class="row" style="background-color:rgba(255, 255,255, 0.7);padding:5px; margin-top:30px; color:#1b1b1b">

      <div class="col-md-3 col-sm-3 col-xs-6"  style="padding-top:10px; ">
        <div class="text-center" >
          <span>Active ARGroup:</span><strong>{{Auth::user()->currentTeam->name}} </strong><img src="{{Auth::user()->currentTeam->photo_url}}" class="team-photo-icon spark-nav-profile-photo m-r-xs "
          alt="ARGroup {{Auth::user()->currentTeam->name}}  Image">
        </div>
      </div>

 @if(Auth::user()->isViewable($currentTeam))


      <div class="col-md-5 col-sm-5 col-xs-6" style="padding-top:25px; " >
      <div class="text-left">
      @if(Auth::user()->isEnterprise())
          <span class="badge" style="background-color:#ffffff;padding:5px;  color:#000"> </span><span class="h6">Monthly Views:<strong> {{ Auth::user()->licensed_views( Auth::user()) }}</strong></span><br>
          <span class="badge" style="background-color:#ffffff;padding:5px;  color:#000"> </span><span class="h6">Remaining Views:<strong> {{ Auth::user()->licensed_views_left(Auth::user()) }}</strong></span><br>
          <span class="badge" style="background-color:#ffffff;padding:5px;  color:#000"> </span><span class="h6">Total Experiences:<strong> {{ Auth::user()->licensed_experiences( Auth::user()) }}</strong></span><br>
          <span class="badge" style="background-color:#ffffff;padding:5px;  color:#000"> </span><span class="h6">Experiences available: <strong> {{ Auth::user()->licensed_exp_left( Auth::user()) }}</strong></span><br>

          @if( Auth::user()->overageViews(Auth::user()) != 0 || Auth::user()->overageExperiences(Auth::user())!= 0)
          <span class="badge" style="background-color:#ffffff;padding:5px;  color:#000"></span><span class="h6">Overage Views:<strong> {{ Auth::user()->overageViews(Auth::user()) }}</strong></span><br>
          <span class="badge" style="background-color:#ffffff;padding:5px;  color:#000"></span><span class="h6">Overage Experiences:<strong> {{ Auth::user()->overageExperiences(Auth::user()) }}</strong></span><br>
          @endif

          <span class="badge" style="background-color:#ffffff;padding:5px;  color:#000"></span><span class="h6">{{Auth::user()->currentTeam->name}} AR Cloud Views:<strong> {{$thisCloudsViews}}</strong></span><br>
        @else

          <span class="badge" style="background-color:#ffffff;padding:5px;  color:#000">{{Auth::user()->currentTeam->name}} </span><span class="h6">Experiences: <strong>{{$augmentations->count()}}</strong></span><br>{{-- $augmentations->total() --}}
          @if( $teamcount != null )
          <span class="badge" style="background-color:#ffffff;padding:5px;  color:#000">{{Auth::user()->currentTeam->name}} </span><span class="h6">Remaining Views:<strong> {{$teamcount->available_subscription_views + $teamcount->viewpack}}</strong></span><br>
          <span class="badge" style="background-color:#ffffff;padding:5px;  color:#000">{{Auth::user()->currentTeam->name}} </span><span class="h6">Experiences available: <strong>{{$teamcount->available_experiences}}</strong></span><br>
          <span class="badge" style="background-color:#ffffff;padding:5px;  color:#000"> {{Auth::user()->currentTeam->name}} </span><span class="h6">Combined Experience Views:<strong> {{$teamcount->total_subscription_views_counted}}</strong></span><br>
        @endif
        @endif
       </div>
     </div>



     <div class="col-md-2 col-sm-2 col-xs-12" style=" padding:5px;  ">
         <div class="text-center" >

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

        </div>
    </div>





    <div class="row">
    @foreach($augmentations as $augmentation)
        <div class="col-md-12 col-sm-12 col-xs-12"  style="padding:0px; border-bottom:2px solid #999">
            <img class="" src="../img/b6.jpg" height=5 width=100% />
            <div class="col-md-2 col-sm-2 col-xs-5 text-center" style="padding-top:3px;  ">
              @inject('provider', 'App\Http\Controllers\AugmentationsController')
                <a href="{{ $augmentation->live_target_display}}" target="_blank">
                  <img style="width:140px; max-height:100%; padding: 2px 14px 14px 14px;" src="{{ $provider::getThumb($augmentation->live_target_display) }}" alt="Target Image">
               </a>




            </div>

            <div class="col-md-4 col-sm-4 col-xs-7" style="background-color:#ffffff; ">
              <strong>{{ substr($augmentation->name, 0,-14) }}</strong></br>

               @if($augmentation->armode ==='Video-AR')
                 <strong><span style="color:#009933"> {{ $augmentation->armode }}</strong>
               @else
                 <strong><span style="color:#0099ff"> {{ $augmentation->armode }}</strong>
               @endif
                <p>{{$augmentation->discription }}</p>
                <span class="badge badge-primary"> {{ $augmentation->category ? $augmentation->category->name : 'No Category' }} </span>
            </div>

            <div class="col-md-3 col-sm-3 col-xs-12" style="background-color:#f6f5f5; font-size:.8em; padding-top: 10px; padding-bottom: 10px;">
                <div class="text-center" style="background-color:#f6f5f5; color:#535454">
                    <span style="padding-top: 10px; padding-bottom: 10px;">Total Views: {{ $augmentation->reco_view_count }}</span><br>
                    <span style="padding-top: 10px; padding-bottom: 10px;">Created: {{Carbon\Carbon::parse($augmentation->created_at)->diffForHumans() }}</span><br>
                    <span style="padding-top: 10px; padding-bottom: 10px;">Last Viewed: {{Carbon\Carbon::parse($augmentation->updated_at)->diffForHumans() }}</span><br>
                    {{-- <p class="text-left">Views since created: {{ $augmentation->reco_view_count }}</p> --}}
                </div>
            </div>


        <div class="col-md-3 col-sm-3 col-xs-12 text-center"  style="padding:0px; margin:0px;">
          <div class="btn-group " role="group">

            {{-- <a href="augmentations/show/{{$augmentation->id}}"><button type="button" class="btn-sm btn-success nav-icon" style="padding:11px;margin-top:10px; color:#fff ;background-color:#f50101; border:4px; border-style:double;">
              <span class="inline-block glyphicon glyphicon-gift"></span> Share </button>
            </a> --}}

            <a href="augmentations/{{ $augmentation->id }}/edit"><button type="button" class="btn-sm btn-primary" style="padding:11px;margin-top:10px; color:#fff ;background-color:#f50101; border:4px; border-style:double;  ">
              <span class="inline-block glyphicon glyphicon-wrench"></span> Edit </button>
            </a>

            @if($augmentation->deviceTestingToken ==='true')
              <a href="augmentations/{{ $augmentation->id }}/PushToDevice"><button type="button" class="btn-sm btn-secondary nav-icon" style="padding:11px;margin-top:10px; margin-bottom:10px; color:#fff ;background-color:#000; border:4px; border-style:double;">
              <span class="inline-block glyphicon glyphicon-phone"></span> Live On Communicator </button>
              </a>
            @else
              <a href="augmentations/{{ $augmentation->id }}/PushToDevice"><button type="button" class="btn-sm btn-secondary nav-icon" style="padding:11px;margin-top:10px; margin-bottom:10px; color:#fff ;background-color:#f50101; border:4px; border-style:double;">
              <span class="inline-block glyphicon glyphicon-phone"></span> Push to Communicator </button>

              </a>
            @endif


              {{-- <a href="augmentations/{{ $augmentation->id }}/PushToDevice"><button type="button" class="btn btn-secondary nav-icon" style="padding:11px;margin:5px; color:#fff ;background-color:#f50101; border:4px; border-style:double;">
              <span class="inline-block glyphicon glyphicon-phone"></span> Push to device </button>
              </a> --}}




          </div>
        </div>

      </div>

        {{-- Spacer --}}
                <div class="col-md-12 col-sm-12 col-xs-12" style="padding-top:30px;  "></div>
        {{-- Spacer --}}

        @endforeach

      @else
        <div class="col-md-12 col-sm-12 col-xs-12 text-center" style="padding-top:30px; ">
          <h4>You must be an "Editing" member or Owner to access the <strong> {{$currentTeam->name}} </strong> on this page. </h4>
          <h5>You are an "Audience" member of AR Cloud: <strong> {{$currentTeam->name}}. </strong> </h5>
          <h5>Use the "AR Communicator" in your AR mobile app to view an experience AR Cloud: {{$currentTeam->name}} makes available.</h5>
        </div>

      @endif


      @endif

  {{-- check for editor or publisher       --}}
{{-- @else
  <div class="col-md-12 col-sm-12 col-xs-12" style="padding-top:30px;  ">You must be invited as editor or publisher to access this AR Cloud. </div>

   @endif --}}




        {{--
        <div class="col-md-12 col-sm-12 col-xs-12 text-center">
            {{ $augmentations->links() }}
        </div>
        --}}


        <div class="col-md-12 col-sm-12 col-xs-12" style=" height:11px; ">
          {{-- Spacer --}}
        </div>






       @if ( $augmentations->count() != 0)
                  <div class="col-md-12 col-sm-12 col-xs-12">
                      <a href ="#">
                        <button  class="btn btn-block" style="color:#000 ;background-color:#fff; border:2px solid #c5dff4">
                    <strong>top of page</strong>
                  </button></a>
                    </div>

                  @else
                    <div class="panel-body text-center col-md-12 col-sm-12 col-xs-12">
{{-- <p>Active ARGroup:<strong>{{Auth::user()->currentTeam->name}} </strong></p> --}}
                        <h5>
                          Create an AR experience for the <strong>{{Auth::user()->currentTeam->name}} </strong> to begin.</h5>
                        <a href="https://arconnex.com/how-to-create-codeless-augmented-reality/" target="_blank" class=""  >
                        <h4>  <span class="inline-block glyphicon glyphicon-play"></span> Learn How
                        </a></h4>

                    </div>

        @endif



              {{-- <button data-toggle="collapse" data-target="#demo" class="btn btn-block " style="color:#000 ;background-color:#fff; border:1px solid #e40d0d">
                <h5><strong>add views</strong></h5></button>
             <div id="demo" class="collapse ">
            <div class="table-responsive smallAR "> --}}

         {{-- <table class="table col-md-12 col-sm-12 col-xs-12">
        <thead class="table thead-dark">
          <tr>
            <th>Name
            <h6>ARGallery</h6></th>
            <th><span class="glyphicon glyphicon-screenshot"></span> Type</th>
            <th><span class="glyphicon glyphicon-search" aria-hidden="true"></span> Search</th>
            <th><span class="glyphicon glyphicon-globe" aria-hidden="true"></span> Active</th>
            <th><span class="glyphicon glyphicon-edit" aria-hidden="true"></span> Views</th>
            <th><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span> Edit</th>

          </tr>
          </thead>
          <tbody>
          @foreach($allaugmentations as $augmentation)
        //// @foreach($datas->$allaugmentations as $data->$allaugmentation)
          <tr>
                <td>{{$augmentation->name }}</br>
            @foreach($teamnames as $teamname)
            @if($teamname->id ===  $augmentation->team_id)
                <h6 style=""> {{$teamname->name}}</h6> </td>
            @endif
            @endforeach
                <td>
            @if($augmentation->armode ==='Video-AR')
                <span style="color:#009933">{{$augmentation->armode}}
            @else
              <span style="color:#0099ff">{{$augmentation->armode}}
            @endif

                </td>

                <td>
            @if($augmentation->searchable ==='public')
                <span class="badge selected-color" style="float:left;width: 60px">{{$augmentation->searchable}}</span>
            @else
                <span class="badge deselected-color" style="float:left;width: 60px">{{$augmentation->searchable}}</span>
            @endif</td>
                <td>
            @if($augmentation->active ==='true')
                <span class="badge selected-color" style="float:left;width: 60px">{{$augmentation->active}}</span>
            @else
                <span class="badge deselected-color" style="float:left;width: 60px">{{$augmentation->active}}</span>
            @endif</td>
                <td>{{ $augmentation->id }} </td>
                <td>  <a href="{{ route('augmentations.augmentation.edit', $augmentation->id ) }}" class="" title="Edit">
                <span class="glyphicon glyphicon-edit" aria-hidden="true"></span>
                </a></td>
             </tr>
            @endforeach
        </tbody>
     </table> --}}

      {{-- <div class="panel-footer">



      </div> --}}

   </div>


   <div class="col-md-12 col-sm-12 col-xs-12" style="height:12px; background-color:#000; "></div>




  </div>







 {{-- <div class="panel-footer"> --}}
 <div class="panel-footer col-md-12 col-sm-12 col-xs-12 text-center" style="background-color:#f2f2f2; color:#707070; height:400px; font-size:.7em; font-weight:400; padding:10px; ">

   <h5>Reality Browser Downloads <br> <a href ="https://apps.apple.com/us/app/arconnex-reality-browser/id1516855805">iOS </a>  -  <a href ="https://play.google.com/store/apps/details?id=com.ARConnexInc.ARConnex">Android</a></h5>
      <h5>ARConnex Augmented Reality Cloud</h5><h6>Turn-key Social, Creative and Enterprise AR</h6>
    <br>

   <a href ="https://arconnex.com/privacy-policy-2/" target="_blank">Privacy Policy</a> |
   <a href ="https://arconnex.com/terms-of-service/" target="_blank">Terms of Service</a> |
   <a href ="https://arconnex.com/contact/" target="_blank" >Contact Us</a>
<br>

© 2021 ARConnex Inc.

</div>
{{-- </div> --}}
      {{-- container --}}


 </div>  {{-- container fluid --}}
</home>
@endsection
