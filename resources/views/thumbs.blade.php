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
                <h4 class="mt-5 mb-5">ALL Experiences- dev only</h4>
            </div>

            {{-- <div class="btn-group btn-group-sm pull-right" role="group">

                <a href="{{ route('augmentations.augmentation.create') }}" class="btn btn-success" title="Create New Augmentation">
                    <span class="glyphicon glyphicon-plus" aria-hidden="true"></span>
                </a>

            </div> --}}

        </div>

        @if(count($augmentations) == 0)
            <div class="panel-body text-center">
                <h4>No Augmentations Available!</h4>
            </div>
        @else

                    @foreach($augmentations as $augmentation)
<h4> "https://s3.amazonaws.com/arartisan-media1/t{{ $augmentation->target_image_url}}"</h4>
                      <a href= "{{ $augmentation->live_target_display }}" target="_blank"><img class="" style="width:100px; max-height:100%;" src="{{ $augmentation->live_target_display }}" alt=" {{ substr($augmentation->name, 0,-14) }}"> </a>
{{--
                     <a href= "{{ $augmentation->live_target_display }}" target="_blank"><img class="" style="max-width:100%; max-height:100%;" src="https://s3.amazonaws.com/arartisan-media1/"."t"."{{ $augmentation->target_image_url}}" alt=" {{ substr($augmentation->name, 0,-14) }}"> </a> --}}

                    @endforeach





        {{-- <div class="panel-footer">
            {!! $augmentations->render() !!}
        </div> --}}

        @endif

    </div>
@endsection
