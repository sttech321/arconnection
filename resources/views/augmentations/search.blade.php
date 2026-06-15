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
        <div class="panel-body panel-body-with-table">
            <div class="table-responsive">

                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>AR mode</th>
                            <th>AR Target Image</th>
                            <th>Sponsor Logo</th>
                            <th>Sponsor link</th>
                            {{-- <th>Landing Page Button (optional) png - rgba 300px wide by 100px high</th> --}}
                            <th>Discription</th>
                            {{-- <th>Catagory</th> --}}

                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($augmentations as $augmentation)
                        <tr>
                            <td>{{  substr($augmentation->name, 0,-14)  }}</td>
                            <td>{{ $augmentation->armode }}</td>
                            <td>{{ basename($augmentation->live_target_display) }}</td>

                            <td>{{ basename($augmentation->live_arlogo) }}</td>
                            <td>{{ $augmentation->landing_page_url }}</td>

                            <td>{{ $augmentation->discription }}</td>
                            {{-- <td>{{ $augmentation->catagory }}</td> --}}

                            {{-- <td>

                                <form action="augmentations/augmentation/{{ $augmentation->id }}" method="post" style="display: inline">
                                @method('delete')
                                @csrf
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
                                </form>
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
