@extends('spark::layouts.app')

@section('content')
<div class="parallax">
<div class="panel panel-default " style="background-color:#ffffff;">
    <div class="panel-heading clearfix">

        <div class="pull-left">
            <h4 class="mt-5 mb-5">{{ isset($augmentation->name) ? substr($augmentation->name, 0,-14) : 'Augmentation' }}</h4>

        </div>

        <div class="pull-right">

            <form action="augmentations/augmentation/{{ $augmentation->id }}" method="post">
            @method('delete')
            @csrf

                <div class="btn-group btn-group-sm" role="group">
                    <a href="{{ route('augmentations.augmentation.index') }}" class="btn btn-primary" title="Show All Augmentation">
                        <span class="glyphicon glyphicon-th-list" aria-hidden="true"></span>
                    </a>

                    <a href="{{ route('augmentations.augmentation.create') }}" class="btn btn-success" title="Create New Augmentation">
                        <span class="glyphicon glyphicon-plus" aria-hidden="true"></span>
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

        </div>

    </div>

    <div class="panel-body col-md-4 col-sm-6 col-xs-6" >
      <dl class="dl-horizontal col-md-12 col-sm-12 col-xs-12">
        <dt style="width:48%;">AR Target Image</dt>
        <dd></dd>

          <a href="{{ $augmentation->live_target_display}} " target="_blank" >
      <img class="media pull-right" style="max-height:360px; max-width:360px;" src="{{$augmentation->live_target_display}} ">
                {{-- <dt>Catagory</dt>
                <dd>{{ $augmentation->catagory }}</dd> --}}
</a>
            </dl>
    </div>
    <div class="panel-body col-md-4 col-sm-6 col-xs-6" style="background-color:#ffffff;">
        <dl class="dl-horizontal col-md-12 col-sm-12 col-xs-12 h5">
            <dt style="width:48%;">Name - </dt>
            <dd style="margin-left:5px; ">{{ substr($augmentation->name, 0,-14) }}</dd>

            @if( $augmentation->live_arlogo!=null)
              <dt style="width:48%;">Icon - </dt>
              <dd style="padding-left:2px;">
                <img style="margin-left:10px;" width="50px" height="50px" src="{{$augmentation->live_arlogo}} ">
              </dd>
            @endif

            {{-- <dt style="width:48%;">CTA URL - </dt>
            <dd style="padding-left:2px;">{{ $augmentation->landing_page_url }}</dd> --}}
            @if( $augmentation->live_cta!=null && $augmentation->landing_page_url!=null)
            <dt style="width:48%;">CTA Button - </dt>
            <dd style="padding-left:2px;">

                 <a href="{{ $augmentation->landing_page_url }}">
                 <img style="margin-left:10px;" width="150px" height="50px" src="{{$augmentation->live_cta}} ">
               </a>
               </dd>
              @endif

            <dt style="width:48%;">searchable - </dt>
            <dd style="padding-left:2px;">{{ $augmentation->searchable }}</dd>
            <dt style="width:48%;"> Start Orientation - </dt>
            <dd style="padding-left:2px;">{{ $augmentation->flip }}</dd>
            <dt style="width:48%;">Active - </dt>
            <dd style="padding-left:2px;">{{ $augmentation->active }}</dd>

            <dt style="width:48%;">Discription - </dt>
            <dd style="padding-left:2px;">{{ $augmentation->discription }}</dd>
          </div>
  <div class="panel-body col-md-4 col-sm-6 col-xs-6">
          <dl class="dl-horizontal col-md-12 col-sm-12 col-xs-12">


            <dt style="width:48%;">AR mode - </dt>
            <dd> {{ $augmentation->armode }}</dd>

            @if($augmentation->armode==='Video-AR')
              <dt style="width:48%;">Transparent Video - </dt>
              <dd style="padding-left:2px;">{{ $augmentation->alpha_vid }}</dd>
             <div class="media">
              <video style="max-height:360px; max-width:360px;" src="{{$augmentation->live_video_url }}" type="video/mp4" controls></video>
             </div>
            @endif

            @if($augmentation->armode==='3D-AR')

            <dt style="width:48%;">AssetBundle Name</dt>
            <dd style="padding-left:2px;"> {{ $augmentation->bundle_name }}</dd>
            <dt style="width:48%;">iOS AssetBundle</dt>
            <dd style="padding-left:2px;"> @if( $augmentation->live_bundle_ios != null)
                  <span class="badge selected-color pull-left">uploaded</span>
                @else
                  <span class="badge deselected-color pull-left">empty</span>
                @endif
           </dd>

            <dt style="width:48%;">Android AssetBundle</dt>
            <dd style="padding-left:2px;">  @if( $augmentation->live_bundle_android != null)
                  <span class="badge selected-color pull-left">uploaded</span>
                @else
                  <span class="badge deselected-color pull-left">empty</span>
                @endif</dd>

                @if( $augmentation->live_audio_url != null)
                  <dt style="width:48%;">mp3 Audio - </dt>
                  <dd style="padding-left:2px;">    </dd>
                  <audio style="" src="{{$augmentation->live_audio_url }}" type="audio/mp3" controls></audio>

                @endif

          @endif
          </dl>
        </div>

    </div>
</div>
</div>
@endsection
