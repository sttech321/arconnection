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
                <h4 class="mt-5 mb-5">Augmentations</h4>
            </div>

            <div class="btn-group btn-group-sm pull-right" role="group">

                <a href="{{ route('augmentations.augmentation.create') }}" class="btn btn-success" title="Create New Augmentation">
                    <span class="glyphicon glyphicon-plus" aria-hidden="true"></span>
                </a>

            </div>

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
                            <th>Name for this Augmentation (must be unique)</th>
                            <th>Select AR-Video or AR-3d mode</th>
                            <th>Augmentation Target Image (jpeg - max size 1024px)</th>
                            <th>Upload Video (640x360 mp4 500kb_bitrate)</th>
                            <th>Upload mp3 Audio (optional) will play when the AR-3d exsperience begins</th>
                            <th>AssetBundle Name (the Bundle Name you set in both your AR-3d templates.)</th>
                            <th>iOS AssetBundle Upload</th>
                            <th>Android AssetBundle Upload</th>
                            <th>Logo Image - png 256px square)</th>
                            <th>Landing Page URL(optional)</th>
                            <th>Landing Page Button (optional) png - rgba 300px wide by 100px high</th>
                            <th>Findable through AR search (optional default = Findable)</th>
                            <th>AR Start Position (optional)</th>
                            <th>Activate you AR Exsperience</th>
                            <th>Alpha Video</th>
                            <th>Touch Action</th>
                            <th>Discription</th>
                            <th>Catagory</th>

                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($augmentations as $augmentation)
                        <tr>
                            <td>{{ $augmentation->name }}</td>
                            <td>{{ $augmentation->armode }}</td>
                            <td>{{ basename($augmentation->target_image_url) }}</td>
                            <td>{{ basename($augmentation->video_url) }}</td>
                            <td>{{ basename($augmentation->audio_url) }}</td>
                            <td>{{ $augmentation->bundle_name }}</td>
                            <td>{{ basename($augmentation->ios_package_url) }}</td>
                            <td>{{ basename($augmentation->android_package_url) }}</td>
                            <td>{{ basename($augmentation->ar_logo_url) }}</td>
                            <td>{{ $augmentation->landing_page_url }}</td>
                            <td>{{ basename($augmentation->cta_btn_url) }}</td>
                            <td>{{ $augmentation->searchable }}</td>
                            <td>{{ $augmentation->flip }}</td>
                            <td>{{ $augmentation->active }}</td>
                            <td>{{ $augmentation->alpha_vid }}</td>
                            <td>{{ $augmentation->touch_action }}</td>
                            <td>{{ $augmentation->discription }}</td>
                            <td>{{ $augmentation->catagory }}</td>

                            <td>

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
                            </td>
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
