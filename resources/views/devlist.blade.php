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
        <div class="panel-body panel-body-with-table">
            <div class="table-responsive">

                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>AR Name</th>
                            <th>AR_mode</th>
                            <th>AR_Target</th>

                            <th>Logo/link</th>

                          <th>Landing Page Button </th>
                            <th>Description</th>
                            {{-- <th>Catagory</th> --}}

                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($augmentations as $augmentation)
                        <tr>
                            <td>{{  substr($augmentation->name, 0,-14)  }}</td>
                            <td>{{ $augmentation->armode }}</td>
                            <td>
                               <a href= "{{ $augmentation->live_target_display }}" target="_blank">
                               <div style="height:30px; width:150px; text-align:center; background-color:#c8c8c8; color:rgb(0, 0, 0); display: table-cell; vertical-align: middle">
                                 VIEW TARGET
                                {{-- <img class="" style="max-width:100%; max-height:100%;" src="{{ $augmentation->live_target_display }}" alt="ARArt TargetImage"> --}}
                              </div></a>
                           </td>

                            <td><div style="height:40px; width:40px; text-align:center; background-color:#000; display: table-cell; vertical-align: middle">

                              <a href= "{{ $augmentation->live_arlogo }}" target="_blank" >LogoLink</a>
                                 {{-- <img class="" style="max-width:100%; max-height:100%; " src="{{ $augmentation->live_arlogo }}" alt=" hosted by " > --}}
                               </td>

                <td>
  <a href= "{{$augmentation->landing_page_url}}" target="_blank" >LandingPage</a>
   </td>
                            <td>{{str_limit($augmentation->discription, 125)}}</td>

                            {{-- <td>@foreach($augmentation->catagory as $choice)
                                    {{dd($augmentation->catagory)}} </td>
                                    {{$choice}}
                                @endforeach
                                   </td> --}}
                            {{-- <td>

                                {!! Form::open([
                                    'method' =>'DELETE',
                                    'route'  => ['augmentations.augmentation.destroy', $augmentation->id],
                                    'style'  => 'display: inline;',
                                ]) !!}
                                    <div class="btn-group btn-group-xs pull-right" role="group">
                                        <a href="{{ route('augmentations.augmentation.show', $augmentation->id ) }}" class="btn btn-info" title="Show Augmentation">
                                            <span class="glyphicon glyphicon-open" aria-hidden="true"></span>
                                        </a>
                                        <a href="{{ route('augmentations.augmentation.edit', $augmentation->id ) }}" class="btn btn-primary" title="Edit Augmentation">
                                            <span class="glyphicon glyphicon-pencil" aria-hidden="true"></span>
                                        </a>

                                        {!! Form::button('<span class="glyphicon glyphicon-trash" aria-hidden="true"></span>',
                                            [
                                                'type'    => 'submit',
                                                'class'   => 'btn btn-danger',
                                                'title'   => 'Delete Augmentation',
                                                'onclick' => 'return confirm("' . 'Delete Augmentation?' . '")'
                                            ])
                                        !!}
                                    </div>
                                {!! Form::close() !!}
                            </td> --}}

                        </tr>
                    @endforeach
                    </tbody>
                </table>

            </div>

        </div>

        <div class="panel-footer">
            {!! $augmentations->render() !!}
        </div>

        @endif

    </div>
@endsection
