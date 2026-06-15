@extends('spark::layouts.app')

@section('content')
  <home :user="user" inline-template>

    <div class="parallax">
        <div class="col-md-12 col-md-offset-0">
          <div class="panel-body">
          <h5>Total Augmentations - {{$augmentations->count()}}</h5>
            <h5>Total ARArtisans - {{$users->count()}}</h5>
     @foreach($users as $user)
          <span class="table block" style="margin-right:20px; padding:10px;background-color:#dadada;"><img src=" {{$user->photo_url}}" class="spark-nav-profile-photo m-r-xs" >
          {{$user->name}} {{$user->id}}{{$user->team}}</span>


     @endforeach


            {{-- <h5>User Images - {{dd($users)}}</h5> --}}

            <div class="table-responsive smallAR">
              <table class="table">
                <thead class="table thead-dark">
                  <tr>
                    <th>Name</th>
                    <th>FullName</th>
                    <th>Type</th>
                    <th><span class="glyphicon glyphicon-screenshot"></span> User</th>
                    <th><span class="glyphicon glyphicon-pencil" aria-hidden="true"></span>ARGroup</th>
                    <th><span class="glyphicon glyphicon-search" aria-hidden="true"></span> is_onReco</th>
                    <th><span class="glyphicon glyphicon-globe" aria-hidden="true"></span> Target</th>
                    <th><span class="glyphicon glyphicon-edit" aria-hidden="true"></span> Views</th>


                  </tr>
                </thead>
                <tbody>
                 @foreach($augmentations as $augmentation)
                   <tr>
                    <td>  {{$augmentation->name}}</td>
                    <td>  {{substr($augmentation->name, 0,-36)}}</td>
                    <td>  {{$augmentation->armode}}</td>
                    <td>  {{$augmentation->user_id}}</td>
                    <td>  {{$augmentation->team_id}}</td>
                    <td>  {{$augmentation->is_onReco}}</td>
                    <td> <a href="{{$augmentation->live_target_display}}" >View</a></td>
                    <td> <img src="{{$augmentation->live_target_display}}" style="width:60px;"> </td>

                    <td>
                      @if($augmentation->landing_page_url != null)
                        <a href="{{$augmentation->landing_page_url}}" ><strong> LP LINK</strong></a>
                      @else
                        No LINK</td>
                      @endif
                  </tr>
                 @endforeach
                </tbody>
             </table>
          </div>
        </div>
      </div>
    </div>
  </home>
@endsection
