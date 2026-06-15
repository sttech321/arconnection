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

            <div class="pull-left">
                <h4 class="mt-5 mb-5">HUNT Leaderboard</h4>
            </div>

            <div class="panel-body text-center">

             NY-A Scavenger Hunt<br>

{{-- 177 - NY_City_Hunt_A__Starting_Line_Clue_c1f077c224374 -  NY_City_Hunt_A__Finish_Line_2afb364e89014 --}}
<?php use Carbon\Carbon; $start=''; $time=''; $finish=''; ?>
             @foreach($viewcounts->where('augmentations_next_uuid', '75' ) as $viewcount)

              @if($viewcount->augmentation_name == 'Hunt_NYA_Start_b61f5e54562a4')
                <!--{{$name = $users->where('id', $viewcount->viewer_id)->pluck('name')->first()}}-->
                Player# {{ substr($name, 0,5) }} -
                <!--{{$start = $viewcount->created_at }}-->
              @endif

              @if($viewcount->augmentation_name == 'Hunt_NYA_Location5_123c31a269274')
              <!--{{$finish = $viewcount->created_at}}-->

               Time to Complete: {{$time=\Carbon\Carbon::parse($start)->diff(\Carbon\Carbon::parse($finish))->format('%H:%I:%S')}}
              @endif


            @endforeach



            </div>

        </div>



    </div>
@endsection
