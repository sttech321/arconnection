<!-- Right Side Of Navbar -->


<?php $currentTeam = auth()->user()->currentTeam; ?>
@if(!Auth::user()->isAdmin())
{{-- <span class="text-center "> --}}
<li class="text-center"  style="background-color:rgb(255, 255, 255); color:#2887e9; font-family:sans-serif;">
    <a href="/home" class="text-center" style="display:inline-block;  border-left:1px solid #abb9c2">
        <span class="navbar-icon"style="top:0px; color:#000;">

            <i class="icon fa fa-home" style=""><br><span style="top:0px; color:#2887e9;font-family:sans-serif; font-size:.4em">Home</span></i>
        </span>
    </a>
    @if(auth()->user()->hasRole('advertiser'))
        <a href="/augmentations/create" class="text-center" style="display:inline-block; border-left:1px solid #abb9c2;" >
            <span class="navbar-icon" style="top:0px; color:#ff0000">

                <i class="icon fa fa-tasks"><br><span style="top:0px; color:#000;font-family:sans-serif; font-size:.4em">Create AR</span></i>
            </span>
        </a>
        <a href="/augmentations" class="text-center" style="display:inline-block;  border-left:1px solid #abb9c2">
            <span class="navbar-icon" style="top:0px; color:#ff0000">

              <i class="icon fa fa-cloud-upload"><br><span style="top:0px; color:#000;font-family:sans-serif; font-size:.4em">Push AR</span></i>
            </span>
        </a>
    @else
        <a href="/augmentations/create" class="text-center" style="display:inline-block; border-left:1px solid #abb9c2;" >
            <span class="navbar-icon" style="top:0px; color:#ff0000">

                <i class="icon fa fa-tasks"><br><span style="top:0px; color:#000;font-family:sans-serif; font-size:.4em">CreateAR</span></i>
            </span>
        </a>
        <a href="/augmentations" class="text-center" style="display:inline-block;  border-left:1px solid #abb9c2">
            <span class="navbar-icon" style="top:0px; color:#ff0000">

              <i class="icon fa fa-cloud-upload"><br><span style="top:0px; color:#000;font-family:sans-serif; font-size:.4em">PushAR</span></i>
            </span>
        </a>
    @endif
    <a href="https://arconnex.com/how-to/" target="_blank" class="text-center" style="display:inline-block; border-left:1px solid #abb9c2;  border-right:1px solid #abb9c2 ;background-color:rgb(250, 252, 255);">
        <span class="navbar-icon" style="top:0px; color:#014231">

            <i class="icon fa fa-play"><br><span style="top:0px; color:#2887e9; font-family:sans-serif; font-size:.4em">Learn</span></i>
        </span>
    </a>

</li>



{{-- <li class="text-center"  style="background-color:rgb(255, 255, 255); color:#2887e9">
    <a href="/home" class="text-center" style="display:inline-block;  border-left:1px solid #abb9c2">
        <span class="navbar-icon"style="top:0px; color:#2887e9;">

            <i class="icon fa fa-home" style=""><br><span style="top:0px; color:#2887e9; font-size:.4em">home</span></i>
        </span>
    </a>
    <a href="/augmentations/create" class="text-center" style="display:inline-block; border-left:1px solid #abb9c2;" >
        <span class="navbar-icon" style="top:0px; color:#2887e9">

            <i class="icon fa fa-tasks"></i>
        </span>
    </a>
    <a href="/augmentations" class="text-center" style="display:inline-block;  border-left:1px solid #abb9c2">
        <span class="navbar-icon" style="top:10px; color:#2887e9">

          <i class="icon fa fa-cloud-upload"></i>
        </span>
    </a>
    <a href="/augmentations/learn" class="text-center" style="display:inline-block; border-left:1px solid #abb9c2;  border-right:1px solid #abb9c2 ;background-color:rgb(250, 252, 255);">
        <span class="navbar-icon" style="top:10px; color:#014231">

            <i class="icon fa fa-graduation-cap"></i>
        </span>
    </a>

</li> --}}



















{{-- <span class="" style="font-size:.7em; font-weight:normal;">Active ARGallery <strong> {{$currentTeam->name}}</strong></span> --}}

  {{-- <li><a href="/home"><button type="button" class="btn btn-primary btn-sm navbar">
  <span class="inline-block glyphicon glyphicon-home"></span> home</button></a></li>

<li><a href="/augmentations"><button type="button" class="btn btn-primary btn-sm navbar" >
  <span class="inline-block glyphicon glyphicon-th"></span> view</button></a></li>

<li><a href="/augmentations/create"><button type="button" class="btn btn-primary btn-sm navbar">
  <span class="inline-block glyphicon glyphicon-cloud-upload"></span> edit</button></a></li> --}}

  {{-- </span> --}}





{{-- <div class="" > --}}
  {{-- <span style="color:#999"> {{auth()->user()->name}}</span> --}}
{{-- </div> --}}

{{--
<a class="btn btn-small btn-success navbar-brand " href="{{ url('/home') }}">

    <span style="color:black;font-size:16px;">Control Panel</span>

</a> --}}
{{-- <span class="">{{auth()->user()->name}}</span>
<a href="/home"><button type="button" class="btn btn-primary btn-sm navbar" style="margin:6px; text-align:center; ">
  <span class="inline-block glyphicon glyphicon-th-list"></span>home</button></a>





@if($currentTeam)
<li>
    <a href="" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false">
      ARGroup-  <strong>{{ $currentTeam->name }}</strong>
        <span class="caret"></span>
    </a>
col-md-12 col-sm-12 col-xs-12
    <ul class="dropdown-menu" role="menu">
        <li>
            <a href="/settings/aRGroups/{{$currentTeam->id}}/">Profile</a>
        </li>
        <li>
            <a href="/settings/aRGroups/{{$currentTeam->id}}#/membership/">Members</a>
        </li>
        <li>
            <a href="/settings/aRGroups/{{$currentTeam->id}}#/subscription">Subscription</a>
        </li>
        <li>
            <a href="/settings/aRGroups/{{$currentTeam->id}}#/invoices">Invoices</a>
        </li>

        @include('spark::nav.teams')

    </ul>
</li>
@endif --}}
@else
{{-- <span class="text-center "> --}}
<li class="text-center"  style="background-color:rgb(255, 255, 255); color:#2887e9; font-family:sans-serif;">
    <a href="/home" class="text-center" style="display:inline-block;  border-left:1px solid #abb9c2">
        <span class="navbar-icon"style="top:0px; color:#000;">
            <i class="icon fa fa-home" style=""><br><span style="top:0px; color:#2887e9;font-family:sans-serif; font-size:.4em">Home</span></i>
        </span>
    </a>
</li>
@endif