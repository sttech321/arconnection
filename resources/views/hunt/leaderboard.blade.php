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

    <div class="panel panel-default">

        <div class="panel-heading clearfix">

            <div class=""><h4 class="mt-5 mb-5">PivotSphere Leaderboard</h4></div>

            <div class="panel-body">
            <h3>New York Scavenger Hunt A </h3>
               <table class="table table-sm">
                  <thead>
                      <tr>
                          <th>Date</th>
                          <th>Player ID</th>
                          <th>Time to complete</th>
                      </tr>
                  </thead>
                  <tbody>
                  @foreach($playerscores as $playerscore)
                     <tr><td>{{$playerscore['date']}}</td><td>{{$playerscore['name']}}</td><td>{{$playerscore['time']}}</td></tr>
                  @endforeach

                  </tbody>
              </table>
            </div>
        </div>
    </div>
@endsection
