<div class="gradient-patternStart " id="arStart">

  {{-- <input id="user_id" type ="hidden" name="user_id" value="{{ Auth::user()->id}}" >
  <input id="team_id" type="hidden" name="team_id" value="{{ Auth::user()->currentTeam->id}}"> --}}

  {{-- AD --}}

  {{-- CREATE --}}


{{-- Hidden AD vs Subscription Option Untill AD Platfrom is launched --}}

  @if (strpos(Request::url(), 'create') !== false)
  <div class="form-group {{ $errors->has('ad') ? 'has-error' : '' }}">
    {!! Form::label('ad','ARGroup publishing', ['class' => 'control-label col-md-3 col-sm-4 input-lg hidden', 'id' => '' ]) !!}
    <div class="col-md-4 col-sm-4">
      <div class="form-check hidden">
        {!! Form::radio('ad', 'free', null, ['id' =>'ad-free', 'required' => 'true']) !!}
        {!! Form::label('ad-free', 'Publish Free (ad supported)', ['class' => 'control-label form-check-label']) !!}
      </div>
      <div class="form-check hidden">
        {!! Form::radio('ad', 'subscription', true, ['id' =>'ad-subscription', 'required' => 'true']) !!}
        {!! Form::label('ad-subscription', 'Use Subscription Views', ['class' => 'control-label form-check-label']) !!}
      </div>
      {{ $errors->first('ad', '<p class="help-block">:message</p>') }}
    </div>
    <p class="pull-right col-md-3 col-sm-3">click <i class="glyphicon glyphicon-question-sign" style="font-size:1em; color:#66ccff"></i> for input help</p>
  </div>

  {{-- EDIT --}}

  @else
  @if (isset($augmentation->ad) && !empty($augmentation->ad))
  <label for="ad" id="" class="control-label col-md-3 col-sm-4 input-lg">ARGroup Publishing</label>
  <h4 class="ml-5">{{$augmentation->ad}}</h4>
  @endif

  @endif


  <div class="">
    <hr>
  </div>




  {{-- NAME --}}


  {{-- Help --}}
  <button type="button" data-toggle="collapse" data-target="#arName-help" class="btn pull-right " style="border-radius:30%; background-color:rgba(123, 179, 194, 0.07);">
    <i class="glyphicon glyphicon-question-sign" style="font-size:2em; color:#66ccff"></i>
  </button>
  <!-- <div id="arName-help" class="collapse help-tips show"> -->
  <div id="arName-help" class="help-tips collapse">
    <p>Set a name for this AR experience.<p>
        <!-- <span style="font-size:.8em;">Name will not be publicly visible.</span> -->
  </div>




  <div class="form-group {{ $errors->has('name') ? 'has-error' : '' }}">
    {{-- EDIT --}}
    @if (isset($augmentation->name) && !empty($augmentation->name))

    {!! Form::label('name','AR Name',['class' => 'control-label col-md-3 col-sm-4 input-lg ',]) !!}
    {{-- <div class="col-md-8 col-sm-8 "> --}}
    <div class="col-md-8 col-sm-8 input-lg "><strong>{{ substr($augmentation->name, 0,-14) }}</strong>
      {{-- <h4 class="font-weight-bold" style= "color:#800080">{{$augmentation->name}}</h4> --}}
      <input id="name" class="" type="hidden" name="name" value="{{$augmentation->name}}">
    </div>

    @else
    {{-- CREATE --}}

    {!! Form::label('name','Experience name',['class' => 'control-label col-md-3 col-sm-4 input-lg ']) !!}
    <div class="col-md-8 col-sm-8">
      {!! Form::text('name',null, ['class' => 'col-md-12 col-sm-12 form-control input-lg', 'minlength' => '1','size'=>'22', 'required' => 'true', 'placeholder' => 'Experience_name', ]) !!}
      {{ $errors->first('name', '<p class="help-block">:message</p>') }}
    </div>

    @endif




  </div>

  <div class="">
    <hr>
  </div>


  {{-- Help --}}
  <button type="button" data-toggle="collapse" data-target="#artarget-help" class="btn pull-right" style="border-radius:30%; background-color:rgba(123, 179, 194, 0.07);">
    <i class="glyphicon glyphicon-question-sign" style="font-size:2em; color:#66ccff"></i>
  </button>

  <div id="artarget-help" class="help-tips collapse">
    <p>supports: jpg or png - The best targets are rich in detail. Target images must be unique and are checked for redundency when published to your ARGroup.</p>
    <p>Upload of a target image is required, however image-based AR distribution, while powerfull, is optional.
    </br>Each AR experience published generates a DeepLink that you can use. Similar to a traditional web link, the DeepLink provides direct loading of this AR experiences into Ground Plane when clicked from mobile apps or mobile websites.</p>
  </div>


  <div class="form-group {{ $errors->has('target_image_url') ? 'has-error' : '' }}">
    @if (isset($augmentation->live_target_display) && !empty($augmentation->live_target_display))
    {{-- EDIT --}}
    {!! Form::label('target_image_url','Current AR Target',['class' => 'control-label col-md-3 col-sm-4 input-lg',]) !!}
    <div class="col-md-8 col-sm-8">
      <img id="hide_On_Edit" width="275" src="{{ $augmentation->live_target_display }}" alt="{{ substr($augmentation->name, 0,-36) }}" style="border:1px solid #ebe4e4">
      {{-- <input id="target_image_url" name="target_image_url" type="hidden" value="{{ $augmentation->target_image_url }}"> --}}

      {!! Form::file('image',
      [
      'name'=>'target_image_url',
      'id'=>'edit_target_image_url',
      'class' => 'col-md-12 col-sm-12 form-control custom-file-input input-lg'
      ]
      ) !!}
      <span id="uploaded_image" class="ajaxtarget"></span>
      {{-- <p class="small text-secondary">Only needed if you want to change the Current Target Image</p> --}}

    </div>

    @else
    {{-- CREATE --}}
    {!! Form::label('target_image_url','AR Target image ',['class' => 'control-label col-md-3 col-sm-4 input-lg',]) !!}
    <div class="col-md-8 col-sm-8 ">
      {!! Form::file('image',
      [
      'name'=>'target_image_url',
      'id'=>'target_image_url',
      'class' => 'col-md-12 col-sm-12 form-control custom-file-input input-lg',
      'placeholder' => '{{ basename($augmentation->target_image_url) }}',
      ]
      )!!}
      <span id="uploaded_image" class="ajaxtarget"></span>
    </div>

    @endif
    {{ $errors->first('target_image_url', '<p class="help-block">:message</p>') }}

  </div>


  <div class="" id="armodescroll">
    <hr>
  </div>



  {{-- Help --}}
  <button type="button" data-toggle="collapse" data-target="#armode-help" class="btn pull-right" style="border-radius:30%; background-color:rgba(123, 179, 194, 0.07);">
    <i class="glyphicon glyphicon-question-sign" style="font-size:2em; color:#66ccff"></i>
  </button>

  <div id="armode-help" class="help-tips collapse">
    <p> <strong>AR-Video</strong> - Connects a video to your AR Target image.<br>
      <strong>AR-3D</strong> - Connects a 3D Assetbundle saved in Unity Software 2020.3 LTS using the Universal Rendering Pipline (URP) and an optional audio track to your AR experience. <br> Visit <a href="https://arconnex.com/codeless-3d-augmented_reality_tutorials/" target="_blank"> How To</a> page for instructions on preparing 3D assetbundles.</p>

  </div>
  <div class="form-group {{ $errors->has('armode') ? 'has-error' : '' }}">
    <!-- if -->
    @if (isset($augmentation->armode) && !empty($augmentation->armode))
    {!! Form::label('armode','Select experience type',['class' => 'control-label col-md-3 col-sm-4 input-lg', 'id' => '' ]) !!}
    <div class="col-md-8 col-sm-8">
      {!! Form::select('armode',
      ['Video-AR' => 'AR-Video',
      '3D-AR' => 'AR-3D'],$augmentation->armode, ['id'=>'armode', 'class' => 'input-lg col-md-12 col-sm-12 ', 'required' => 'true', 'placeholder' => 'Select AR mode']) !!}
      {{ $errors->first('armode', '<p class="help-block">:message</p>') }}
    </div>

    <!-- elseif -->
    @else
    {!! Form::label('armode','Select experience type',['class' => 'control-label col-md-3 col-sm-4 input-lg', 'id' => '' ]) !!}
    <div class="col-md-8 col-sm-8">
      {!! Form::select('armode',
      ['Video-AR' => 'AR-Video',
      '3D-AR' => 'AR-3D'],null, ['id'=>'armode', 'class' => 'input-lg col-md-12 col-sm-12 ', 'required' => 'true', 'placeholder' => 'Select AR mode']) !!}
      {{ $errors->first('armode', '<p class="help-block">:message</p>') }}
    </div>
    <!-- endif -->
    @endif
  </div>

</div>





{{-- ARVIDEO --}}




<div class="gradient-pattern2" id="arVideo">

  {{-- Help --}}
  <button type="button" data-toggle="collapse" data-target="#video-help" class="btn pull-right " style="border-radius:30%; background-color:rgba(123, 179, 194, 0.07);">
    <i class="glyphicon glyphicon-question-sign" style="font-size:2em; color:#66ccff"></i>
  </button>

  <div id="video-help" class="help-tips ">
    <p> <strong>Supports: 16x9 HD Video - Landscape format Only </strong> - mp4 or Quicktime mov<br>Editing to add a new video will replace existing video.</p>

  </div>

  <div class="form-group {{ $errors->has('video_url') ? 'has-error' : '' }}">
    {!! Form::label('video_url','Upload Video' ,['class' => ' control-label col-md-3 col-sm-4 input-lg ']) !!}<br>
    <span style="padding-left:17px">Landscape format only - Portrait video is NOT supported - 200mb max</span>
    <div class="col-md-8 col-sm-8">
      @if (isset($augmentation->video_url) && !empty($augmentation->video_url))
      {!! Form::file('video_url',['class' => ' col-md-12 col-sm-12 col-xs-12 form-control custom-file-input input-lg','id'=>'video_url']) !!}
      @else
      {!! Form::file('video_url',['class' => ' col-md-12 col-sm-12 form-control custom-file-input input-lg','id'=>'video_url']) !!}
      @endif
      {{ $errors->first('video_url', '<p class="help-block">:message</p>') }}
    </div>
  </div>

  <div class="">
    <hr>
  </div>
  {{-- Help --}}
  <button type="button" data-toggle="collapse" data-target="#videotrans-help" class="btn pull-right" style="border-radius:30%; background-color:rgba(123, 179, 194, 0.07);">
    <i class="glyphicon glyphicon-question-sign" style="font-size:2em; color:#66ccff"></i>
  </button>


  {{-- Replace link with direct video tutorial when complete. --}}
  <div id="videotrans-help" class="help-tips collapse">
    <p><strong>Full Frame Video</strong> is traditional 16x9 landscape HD video <br> <strong>Transparent Video</strong> "with background removed" can also be achieved.
      Visit <a href="https://arconnex.com/prepare-video-for-transparent-video-ar/" target="_blank"> How To</a> page for instructions on preparing transparent video.</p>

  </div>

  <div class="form-group {{ $errors->has('alpha_vid') ? 'has-error' : '' }}">


    {!! Form::label('alpha_vid','Video Type',['class' => 'control-label col-md-3 col-sm-4 input-lg']) !!}
    <div class="col-md-9 col-sm-8">

    @if(isset($augmentation->alpha_vid) && !empty($augmentation->alpha_vid))
      <div class="radio">
        <label class="control-label">
          {!! Form::radio('alpha_vid', 'false',  $augmentation->alpha_vid == 'false' ? true : false,  ['id' =>'alpha_vid_0']) !!}
          Full Frame Video
        </label>
      </div>
      <div class="radio">
        <label class="control-label">
          {!! Form::radio('alpha_vid', 'true', $augmentation->alpha_vid == 'true' ? true : false, ['id' =>'alpha_vid_1']) !!}
          Transparent Video
        </label>
      </div>

      @else
        <div class="radio">
          <label class="control-label">
            {!! Form::radio('alpha_vid', 'false', true, ['id' =>'alpha_vid_0']) !!}
            Full Frame Video
          </label>
        </div>
        <div class="radio">
          <label class="control-label">
            {!! Form::radio('alpha_vid', 'true', null, ['id' =>'alpha_vid_1']) !!}
            Transparent Video
          </label>
        </div>

      @endif

      {{-- <a href="https://arconnex.com/how-to/" class="btn btn-xs pull-right"> How To</a> --}}

      {{ $errors->first('alpha_vid', '<p class="help-block">:message</p>') }}
    </div>
  </div>
</div>





<div class="gradient-pattern2 ar3D" id="ar3D">


  {{-- Help --}}
  <button type="button" data-toggle="collapse" data-target="#3d-help" class="btn pull-right" style="border-radius:30%; background-color:rgba(123, 179, 194, 0.07);">
    <i class="glyphicon glyphicon-question-sign" style="font-size:2em; color:#66ccff"></i>
  </button>

  <div id="3d-help" class="help-tips collapse">
    <p>supports: 3D Assetbundles saved in Unity Software 2020.3 LTS using the Universal Rendering Pipline (URP) <br>Visit <a href="https://arconnex.com/codeless-3d-augmented_reality_tutorials/" target="_blank">How To</a> for instructions on how to
      prepare Assetbundles for Android and iOS<p>
  </div>


  <div class="form-group {{ $errors->has('bundle_name') ? 'has-error' : '' }}">

    {!! Form::label('bundle_name','3D AssetBundle Name',['class' => 'control-label col-md-3 col-sm-4 input-lg']) !!}
    <div class="col-md-8 col-sm-8">
      @if(isset($augmentation->bundle_name) && !empty($augmentation->bundle_name))
      {!! Form::text('bundle_name',$augmentation->bundle_name, [ 'id'=>'bundle_name' ,'class' => 'col-md-12 col-sm-12 input-lg', 'size'=>'26', 'placeholder' => '3D AssetBundle/Prefab Name', ]) !!}
      {{ $errors->first('bundle_name', '<p class="help-block">:message</p>') }}
      @else
      {!! Form::text('bundle_name',null, [ 'id'=>'bundle_name' ,'class' => 'col-md-12 col-sm-12 input-lg', 'size'=>'26', 'placeholder' => '3D AssetBundle/Prefab Name', ]) !!}
      {{ $errors->first('bundle_name', '<p class="help-block">:message</p>') }}
      @endif
    </div>
  </div>



  <div class="">
    <hr>
  </div>

  {{-- Help --}}
  <button type="button" data-toggle="collapse" data-target="#3diOS-help" class="btn pull-right" style="border-radius:30%; background-color:rgba(123, 179, 194, 0.07);">
    <i class="glyphicon glyphicon-question-sign" style="font-size:2em; color:#66ccff"></i>
  </button>
  {{-- Replace link with direct video tutorial when complete. --}}
  <div id="3diOS-help" class="help-tips collapse">
    <p>iOS AssetBundle build. - See <a href="https://arconnex.com/how-to/" target="_blank">How To</a></p>
    <span style="font-size:.9em;"></span>
  </div>
  <div class="form-group {{ $errors->has('ios_package_url') ? 'has-error' : '' }}">

    {!! Form::label('ios_package_url','iOS AssetBundle Upload',['class' => 'control-label col-md-3 col-sm-4 input-lg']) !!}
    <div class="col-md-8 col-sm-8">
      <div class="uploaded-file-group">
        {!! Form::file('ios_package_url',['name'=>'ios_package_url', 'id'=>'ios_package_url','class' => 'col-md-12 col-sm-12 input-lg form-control custom-file-input','placeholder' => '']); !!}
        {{-- edit --}}
        @if (isset($augmentation->ios_package_url) && !empty($augmentation->ios_package_url))
        <div class="btn btn-xs col-md-12 col-sm-12" style="display:block;">Active Bundle - <strong>iOS/{{ basename($augmentation->ios_package_url) }}</strong></div><br>
        @endif
      </div>
    </div>
    {{ $errors->first('ios_package_url', '<p class="help-block">:message</p>') }}
  </div>

  <div class="clearfix"><br></div>
  {{-- Help --}}
  <button type="button" data-toggle="collapse" data-target="#3dand-help" class="btn pull-right" style="border-radius:30%; background-color:rgba(123, 179, 194, 0.07);">
    <i class="glyphicon glyphicon-question-sign" style="font-size:2em; color:#66ccff"></i>
  </button>

  <div id="3dand-help" class="help-tips collapse">
    <p>Android AssetBundle build. - See <a href="https://arconnex.com/how-to/" target="_blank">How To</a></p>
    <span style="font-size:.8em;"></span>
  </div>

  <div class="form-group {{ $errors->has('android_package_url') ? 'has-error' : '' }}">
    {!! Form::label('c_package_url','Android AssetBundle Upload',['class' => 'control-label col-md-3 col-sm-4 input-lg']) !!}
    <div class="col-md-8 col-sm-8">
      <div class="uploaded-file-group">
        {!! Form::file('android_package_url',['name'=>'android_package_url', 'id'=>'android_package_url','class' => 'col-md-12 col-sm-12 input-lg form-control custom-file-input','placeholder' => '']); !!}
        {{-- edit --}}
        @if (isset($augmentation->android_package_url) && !empty($augmentation->android_package_url))
        <div class="btn btn-xs col-md-12 col-sm-12" style="display:block;">Active Bundle - <strong>android/{{ basename($augmentation->android_package_url) }}</strong></div><br>
        @endif
      </div>
    </div>
    {{ $errors->first('android_package_url', '<p class="help-block">:message</p>') }}
  </div>

  <div class="clearfix"></div><br>

  {{-- <div class="clearfix"><a href="#" class="btn btn-xs pull-right col-md-4 col-sm-4"> learn how </a></div> --}}
  <div class="clearfix">
    <hr>
  </div>

  {{-- Help --}}
  <button type="button" data-toggle="collapse" data-target="#3dmp3-help" class="btn pull-right" style="border-radius:30%; background-color:rgba(123, 179, 194, 0.07);">
    <i class="glyphicon glyphicon-question-sign" style="font-size:2em; color:#66ccff"></i>
  </button>

  <div id="3dmp3-help" class="help-tips collapse">
    <p>supports: Wav and MP3 Audio files - 10mb max-size - Audio will play when an AR-3D experience begins.</p>
    See <a href="https://arconnex.com/basic-ar-audio/">How To </a> For steps to create 'audio only' AR experiences. Download the <a href="https://arconnex.com/wp-content/uploads/2020/01/ARConnex_empty-3d_bundle-audio-only.zip"> Empty AssetBundle </a> and upload it with your Audio.
  </div>


  <div class="form-group {{ $errors->has('audio_url') ? 'has-error' : '' }}">
    {!! Form::label('audio_url','Upload Audio (optional)',['class' => 'control-label col-md-3 col-sm-4 input-lg']) !!}
    <div class="col-md-8 col-sm-8">
      <div class="input-group uploaded-file-group">
        <label class="control-label input-group-btn">
          {!! Form::file('audio_url',['name'=>'audio_url', 'id'=>'audio_url','class' => 'col-md-12 col-sm-12 input-lg form-control custom-file-input','placeholder' => '']); !!}
        </label>
      </div>

      @if (isset($augmentation->audio_url) && !empty($augmentation->audio_url))
      <div class="input-group input-width-input">
        <h5>Active Audio clip for : <span><strong>{{ basename($augmentation->name)}}</strong> </h5>
      </div>
      @endif
      {{ $errors->first('audio_url', '<p class="help-block">:message</p>') }}
    </div>
  </div>
  <div class="clearfix">
    <hr>
  </div>


{{-- //Touch Action --}}
   {{-- @if(Auth::user()->isEnterprise()) --}}

    {{-- Help --}}
    <button type="button" data-toggle="collapse" data-target="#touch-help" class="btn pull-right" style="border-radius:30%; background-color:rgba(123, 179, 194, 0.07);">
      <i class="glyphicon glyphicon-question-sign" style="font-size:2em; color:#66ccff"></i>
    </button>

    <div id="touch-help" class="help-tips collapse">
      <p>If using a Video in your 3D assetbundle - Available Actions(case sensitive) </br> <strong>mixed_video_3d</strong> (for standard video in Assetbundle)</br>  <strong>mixed_tvideo_3d</strong> (for transparent video in Assetbundle)</br>  <strong>360load</strong> (for 360 video in Assetbundle)<p>
        See <a href="https://arconnex.com/codeless-3d-augmented_reality_tutorials/">How To </a>for steps to use Video in your 3D assetbundles.
    </div>

    <div class="form-group {{ $errors->has('touch_action') ? 'has-error' : '' }}">

      {!! Form::label('touch_action','Touch Action',['class' => 'control-label col-md-3 col-sm-4 input-lg']) !!}
      <div class="col-md-8 col-sm-8">
        @if(isset($augmentation->touch_action) && !empty($augmentation->touch_action))
        {!! Form::text('touch_action',$augmentation->touch_action, [ 'id'=>'touch_action' ,'class' => 'col-md-12 col-sm-12 input-lg', 'size'=>'26', 'placeholder' => 'Touch Action', ]) !!}
        {{ $errors->first('touch_action', '<p class="help-block">:message</p>') }}
        @else
        {!! Form::text('touch_action',null, [ 'id'=>'touch_action' ,'class' => 'col-md-12 col-sm-12 input-lg', 'size'=>'26', 'placeholder' => 'Touch Action', ]) !!}
        {{ $errors->first('touch_action', '<p class="help-block">:message</p>') }}
        @endif
      </div>
    </div>


   {{-- @endif --}}



</div>







<div class="clearfix">
  <hr>
</div>








<div class="gradient-patternStart arOptions" id="arOptions">
  {{-- <div id="scrollOptions"></div> --}}
  <h4>Optional settings</h4>



  <div id="subscription-features">

    {{-- Help --}}
    <button type="button" data-toggle="collapse" data-target="#arlogo-help" class="btn pull-right" style="border-radius:30%; background-color:rgba(123, 179, 194, 0.07);">
      <i class="glyphicon glyphicon-question-sign" style="font-size:2em; color:#66ccff"></i>
    </button>

    <div id="arlogo-help" class="help-tips collapse">
      <p>JPG or PNG (transparency is supported) - image proportions should be square 1:1 (eg. 256x256px). Displayed during the experience to identify the publisher.</p>

    </div>



    <div class="form-group {{ $errors->has('ar_logo_url') ? 'has-error' : '' }}">
      {{-- ar_logo_url --}}



      <strong>{!! Form::label('ar_logo_url','Logo 256x256px',['class' => 'control-label col-md-3 col-sm-3 col-xs-12']) !!} </strong>

      {{-- edit --}}
      @if (isset($augmentation->live_arlogo) && !empty($augmentation->live_arlogo) || isset($augmentation->live_target_display) && !empty($augmentation->live_target_display))
      <div class="input-group">
        <div class="col-md-8 col-sm-8 col-xs-7 ">
          {!! Form::file('image',['name'=>'ar_logo_url', 'id'=>'edit_ar_logo_url','class' => 'btn btn-primary','placeholder' => '']) !!}
        </div>
        <div class="col-md-3 col-sm-3 col-xs-5 pull-right">
          <img id="hideARlogo" style="max-width:50px;border:1px solid rgb(231, 231, 231);" src="{{$augmentation->live_arlogo}} " alt="{{ $augmentation->live_arlogo }}">
          <span class="" id="uploaded_arimage"></span>
        </div>
      </div>

      @else

      <div class="input-group">
        <div class="col-md-8 col-sm-8 col-xs-10">
          {!! Form::file('image',['name'=>'ar_logo_url', 'id'=>'ar_logo_url','class' => 'btn btn-primary','placeholder' => ' {{ basename($augmentation->ar_logo_url) }}']) !!}
        </div>
        <div class="col-md-3 col-sm-3 col-xs-2 pull-right">
          <span class="" id="uploaded_arimage"></span>
        </div>
      </div>
      @endif
      {{ $errors->first('ar_logo_url', '<p class="help-block">:message</p>') }}
    </div>


    <div class="" style="background-color:#f6f6f6; padding:3px; padding-top:10px; border-radius:10px; border:1px solid #ccc;">
      {{-- landing_page_url --}}

      {{-- Help --}}
      <button type="button" data-toggle="collapse" data-target="#lp-help" class="btn pull-right" style="border-radius:30%; background-color:rgba(123, 179, 194, 0.07);">
        <i class="glyphicon glyphicon-question-sign" style="font-size:2em; color:#66ccff"></i>
      </button>

      <div id="lp-help" class="help-tips collapse">
        <p>Each AR experience includes an optional "call to action" button. When pressed the viewers web browser will load this web link. To link viewers directly to another AR experience, you may use its DeepLink here. DeepLink will open in Ground Plane with the AR experience ready to be placed. </p>
      </div>


      <div class="form-group {{ $errors->has('landing_page_url') ? 'has-error' : '' }}">
        {!! Form::label('landing_page_url','Landing Page',['class' => 'control-label col-md-3 col-sm-3 col-xs-12']) !!}

        <div class="col-md-8 col-sm-8 col-xs-12">
          @if (isset($augmentation->landing_page_url) && !empty($augmentation->landing_page_url))
          {!! Form::text('landing_page_url',$augmentation->landing_page_url, ['class' => 'col-md-12 col-sm-12 col-xs-12','style' => 'font-size:.9em;','minlength' => '1', 'size'=>'','placeholder' => 'Web Address for link button', ]) !!}
          @else
          {!! Form::text('landing_page_url',null, ['class' => 'col-md-12 col-sm-12 col-xs-12','style' => 'font-size:.9em;','minlength' => '1', 'size'=>'','placeholder' => 'Web Address for link button', ]) !!}
          @endif
        </div>
        {{ $errors->first('landing_page_url', '<p class="help-block">:message</p>') }}
      </div>



      {{-- Help --}}
      <button type="button" data-toggle="collapse" data-target="#cta-help" class="btn pull-right" style="border-radius:30%; background-color:rgba(123, 179, 194, 0.07);">
        <i class="glyphicon glyphicon-question-sign" style="font-size:2em; color:#66ccff"></i>
      </button>

      <div id="cta-help" class="help-tips collapse">
        <p>JPG or PNG (transparency is supported) - image proportions should be 3:1 (eg. 300px wide x 100px high)</p>


      </div>

      {{-- cta_btn_url --}}
      <div class="form-group {{ $errors->has('cta_btn_url') ? 'has-error' : '' }}">

        {!! Form::label('cta_btn_url','Link Button 300x100px',['class' => 'col-md-3 col-sm-3 col-xs-12 control-label']) !!}

        {{-- edit || isset($augmentation->cta_btn_url) && !empty($augmentation->cta_btn_url) --}}

        @if (isset($augmentation->live_cta) && !empty($augmentation->live_cta) || isset($augmentation->live_target_display) && !empty($augmentation->live_target_display) )
        <div class="col-md-8 col-sm-8  col-xs-12">
          {!! Form::file('image',['name'=>'cta_btn_url', 'id'=>'edit_cta_btn_url','class' => 'btn btn-success ','placeholder' => '']) !!}
          <div class="" style="background-image: url(/img/Transparency1000.jpg); max-width:150px; max-height:50px; ">
            <img id="hidecta" class="" width="150" height="50" src="{{$augmentation->live_cta}} " alt="{{ $augmentation->live_cta }}">
            <span id="uploaded_btnimage"></span>
          </div>
        </div>

        {{-- add a if else layer to check to see if its edit or create - like if live target exist and cta doesnot. - due to optional state
          SAME FOR ARLOGO
           --}}







        @else
        {{-- create     --}}
        <div class="col-md-8 col-sm-8  col-xs-12">
          <div class="" style="background-color:#ccc; background-image: url(/img/Transparency1000.jpg); max-width:150px; max-height:50px;">
            <span id="uploaded_btnimage"></span>
          </div>
          {!! Form::file('image',['name'=>'cta_btn_url', 'id'=>'cta_btn_url','class' => 'btn btn-success ','placeholder' => '']) !!}
        </div>
        @endif
        {{ $errors->first('cta_btn_url', '<p class="help-block">:message</p>') }}
      </div>


    </div>

    <div class="clearfix">
      <hr>
    </div>
  </div>

  @if ((strpos(Request::url(), 'edit') !== false) && $augmentation->ad == 'free')
  <script>
    document.getElementById("subscription-features").style.display = 'none';
  </script>
  @endif




  {{-- Help --}}
  <button type="button" data-toggle="collapse" data-target="#search-help" class="btn pull-right" style="border-radius:30%; background-color:rgba(123, 179, 194, 0.07);">
    <i class="glyphicon glyphicon-question-sign" style="font-size:2em; color:#66ccff"></i>
  </button>

  <div id="search-help" class="help-tips collapse">
    <p>All active AR targets and DeepLinks are recognizable in the reality browser.
      The "Allow in the Showcase?" option lets you choose to include or exclude this experience in the Reality Browser public Showcase or Search.<br>
      For non-public viewing leave this option to "no" and only share your AR Target image or DeepLink with those you choose.</p>
  </div>


  <div class="form-group {{ $errors->has('searchable') ? 'has-error' : '' }}">
    {!! Form::label('searchable','Allow in Showcase',['class' => 'control-label col-md-3 col-sm-3 col-xs-12 ']) !!}
    <div class="col-md-8 col-sm-8 col-xs-12">
      @if(isset($augmentation->searchable) && !empty($augmentation->searchable))
      <div style="" class="col-md-6 col-sm-6 col-xs-12">
        <label for='searchable_public'>
          {!! Form::radio('searchable','public' ,$augmentation->searchable=='public' ? true :false,['name'=> 'searchable', 'id' => 'searchable_public', 'class' =>'input-lg']) !!}
          Yes
        </label>
      </div>

      <div style="" class="col-md-6 col-sm-6 col-xs-12">
        <label for='searchable_private'>
          {!! Form::radio('searchable', 'private',$augmentation->searchable=='private' ? true :false, ['name'=> 'searchable', 'id' => 'searchable_private', 'class' => 'input-lg']) !!}
          No(D)
        </label>
      </div>
      @else

      <div style="" class="col-md-6 col-sm-6 col-xs-12">
        <label for='searchable_public'>
          {!! Form::radio('searchable','public' ,['name'=> 'searchable', 'id' => 'searchable_public', 'class' =>'input-lg']) !!}
          Yes-Public
        </label>
      </div>

      <div style="" class="col-md-6 col-sm-6 col-xs-12">
        <label for='searchable_private'>
          {!! Form::radio('searchable', 'private', ['name'=> 'searchable', 'id' => 'searchable_private', 'class' => 'input-lg']) !!}
          No (D)
        </label>
      </div>
      @endif

    </div>
    {{ $errors->first('searchable', '<p class="help-block">:message</p>') }}
  </div>
  <div class="clearfix">
    <hr>
  </div>




  {{-- Help --}}
  <button type="button" data-toggle="collapse" data-target="#flip-help" class="btn pull-right" style="border-radius:30%; background-color:rgba(123, 179, 194, 0.07);">
    <i class="glyphicon glyphicon-question-sign" style="font-size:2em; color:#66ccff"></i>
  </button>

  <div id="flip-help" class="help-tips collapse">
    <p>Sets the starting orientation of the experience relative to the target image.<br>
      The audience has the option to flip the experience while viewing based on their orientation.<br>
      "Parallel to target"(default) = Places video experiences "flat" on the target image and AR-3D experiences "standing" on the target image.<br>
      "Perpendicular to target" = Places video experiences "up right" on the target image and AR-3D experiences "laying" on the target image.</p>
  </div>

  <div class="form-group {{ $errors->has('flip') ? 'has-error' : '' }}">
    {!! Form::label('flip','Starting Orientation',['class' => 'control-label col-md-3 col-sm-3 col-xs-12 ']) !!}
    <div class="col-md-8 col-sm-8 col-xs-12">

      @if(isset($augmentation->flip) && !empty($augmentation->flip))
      <div style="" class="col-md-4 col-sm-4 col-xs-12">
        <label for='flip_flip_true'>
          {!! Form::radio('flip', 'flip_false',$augmentation->flip == 'flip_false' ? true : false, ['name'=> 'flip', 'id' => 'flip_flip_true', 'class' => 'input-lg']) !!}
          Flip On
        </label>
      </div>
      <div style="" class="col-md-6 col-sm-6 col-xs-12">
        <label for='flip_flip_false'>
          {!! Form::radio('flip', 'flip_true', $augmentation->flip == 'flip_true' ? true : false, ['name'=> 'flip', 'id' => 'flip_flip_false', 'class' =>'input-lg']) !!}
          Flip Off(D)
        </label>
      </div>
      @else
      <div style="" class="col-md-6 col-sm-6 col-xs-12">
        <label for='flip_flip_true'>
          {!! Form::radio('flip', 'flip_false',['name'=> 'flip', 'id' => 'flip_flip_true', 'class' => 'input-lg']) !!}
          Flip On
        </label>
      </div>
      <div style="" class="col-md-6 col-sm-6 col-xs-12">
        <label for='flip_flip_false'>
          {!! Form::radio('flip', 'flip_true',['name'=> 'flip', 'id' => 'flip_flip_false', 'class' =>'input-lg']) !!}
          Flip Off(D)
        </label>
      </div>
      @endif
    </div>
    {{ $errors->first('flip', '<p class="help-block">:message</p>') }}
  </div>
  <div class="clearfix">
    <hr>
  </div>


  {{-- Help Sharable from APP--}}
  <button type="button" data-toggle="collapse" data-target="#share-help" class="btn pull-right" style="border-radius:30%; background-color:rgba(123, 179, 194, 0.07);">
    <i class="glyphicon glyphicon-question-sign" style="font-size:2em; color:#66ccff"></i>
  </button>

  <div id="share-help" class="help-tips collapse">
    <p>If "Yes" When audiences use the Reality Browser Share button, the Target Image and DeepLink will be shared, along with a Screenshot taken at the moment the share button is pressed.<br>
    If "No" The Target Image and DeepLink will not be included, and only a Screen Shot of their experience would be shared.</p>
  </div>

  <div class="form-group {{ $errors->has('share') ? 'has-error' : '' }}">
    {!! Form::label('share','Include the Target Image when Shared',['class' => 'control-label col-md-3 col-sm-3 col-xs-12 ']) !!}
    <div class="col-md-8 col-sm-8 col-xs-12">

      @if(isset($augmentation->f1) && !empty($augmentation->f1))
      <div style="" class="col-md-4 col-sm-4 col-xs-12">
        <label for='share_true'>
          {!! Form::radio('f1', 'share_true',$augmentation->f1 == 'share_true' ? true : false, ['name'=> 'f1', 'id' => 'share_true', 'class' => 'input-lg']) !!}
          Yes
        </label>
      </div>
      <div style="" class="col-md-6 col-sm-6 col-xs-12">
        <label for='share_false'>
          {!! Form::radio('f1', 'share_false', $augmentation->f1 == 'share_false' ? true : false, ['name'=> 'f1', 'id' => 'share_false', 'class' =>'input-lg']) !!}
          No(D)
        </label>
      </div>
      @else
      <div style="" class="col-md-6 col-sm-6 col-xs-12">
        <label for='share_true'>
          {!! Form::radio('f1', 'share_true',['name'=> 'f1', 'id' => 'share_true', 'class' => 'input-lg']) !!}
          Yes
        </label>
      </div>
      <div style="" class="col-md-6 col-sm-6 col-xs-12">
        <label for='share_false'>
          {!! Form::radio('f1', 'share_false',['name'=> 'f1', 'id' => 'share_false', 'class' =>'input-lg']) !!}
          No(D)
        </label>
      </div>
      @endif
    </div>
    {{ $errors->first('share', '<p class="help-block">:message</p>') }}
  </div>
  <div class="clearfix">
    <hr>
  </div>



  <div class="form-group {{ $errors->has('category') ? 'has-error' : '' }}">
    {!! Form::label('category','Search Category',['class' => 'control-label col-md-3 col-sm-3 col-xs-12' ]) !!}
    @if (isset($augmentation->category_id) && !empty($augmentation->category_id))
    <div class="col-md-8 col-sm-8 col-xs-12">
      {!! Form::select('category_id', $categories, $augmentation->category_id, ['id' => 'category', 'class' => 'col-md-12 col-sm-12 col-xs-12', 'placeholder' => 'Enter category here...']) !!}
      {{ $errors->first('category', '<p class="help-block">:message</p>') }}
    </div>
    @else
    <div class="col-md-8 col-sm-8 col-xs-12">
      {!! Form::select('category_id', $categories, null, ['id' => 'category', 'class' => 'col-md-12 col-sm-12 col-xs-12', 'placeholder' => 'Enter category here...']) !!}
      {{ $errors->first('category', '<p class="help-block">:message</p>') }}
    </div>
    @endif
  </div>

  <div class="clearfix">
    <hr>
  </div>

  {{-- Help --}}
  <button type="button" data-toggle="collapse" data-target="#disc-help" class="btn pull-right" style="border-radius:30%; background-color:rgba(123, 179, 194, 0.07);">
    <i class="glyphicon glyphicon-question-sign" style="font-size:2em; color:#66ccff"></i>
  </button>

  <div id="disc-help" class="help-tips collapse">
    <p>Public Name followed by a description for this experience. 256 characters max</p>
  </div>

  {{-- description --}}
  <div class="form-group {{ $errors->has('discription') ? 'has-error' : '' }}">
    {!! Form::label('discription','Description',['class' => ' control-label col-md-3 col-sm-3 col-xs-12']) !!}
    @if (isset($augmentation->discription) && !empty($augmentation->discription))
    <div class="col-md-7 col-sm-7 col-xs-12">
      {!! Form::textarea('discription',$augmentation->discription, ['class' => 'form-control ', 'minlength' => '1','maxlength' => '256', 'placeholder' => 'Enter description here... 256 characters max','size' => '20x4', ]) !!}
      {{ $errors->first('discription', '<p class="help-block">:message</p>') }}
    </div>
    @else
    <div class="col-md-7 col-sm-7 col-xs-12">
      {!! Form::textarea('discription',null, ['class' => 'form-control ', 'minlength' => '1','maxlength' => '256', 'placeholder' => 'Enter description here... 256 characters max','size' => '20x4', ]) !!}
      {{ $errors->first('discription', '<p class="help-block">:message</p>') }}
    </div>
    @endif
  </div>


  {{-- active --}}

  {{-- Help --}}
  <button type="button" data-toggle="collapse" data-target="#active-help" class="btn pull-right" style="border-radius:30%; background-color:rgba(123, 179, 194, 0.07);">
    <i class="glyphicon glyphicon-question-sign" style="font-size:2em; color:#66ccff"></i>
  </button>

  <div id="active-help" class="help-tips collapse">
    <p>Here you can set your AR experience to be Publishable (default) or Inactive (no longer active in the Reality Browser).<br>
      If set to "Inactive" the AR Target Image is no longer considered in redundency checks.<br>
      When reactivated to be "Publishable" the AR Target Image will need to pass the redundency check again.</p>
  </div>

  <div class="form-group {{ $errors->has('active') ? 'has-error' : '' }}">
    {!! Form::label('active','Active Status ',['class' => 'control-label col-md-3 col-sm-3 col-xs-12 ']) !!}

    <div class="col-md-8 col-sm-8 col-xs-12">

      @if(isset($augmentation->active) && !empty($augmentation->active))
      <div style="" class="col-md-6 col-sm-6 col-xs-12">
        <label for='active_active_false'>
          {!! Form::radio('active', 'false', $augmentation->active=='false' ? true : false,['id' => 'active_active_false', 'class' => '', ]) !!}
          Inactive
        </label></div>
      <div style="" class="col-md-6 col-sm-6 col-xs-12">
        <label for='active_active_true'>
          {!! Form::radio('active', 'true', $augmentation->active =='true' ? true : false,['id' => 'active_active_true', 'class' => '', ]) !!}
          Publishable(D)
        </label></div>

      @else
      <div style="" class="col-md-6 col-sm-6 col-xs-12">
        <label for='active_active_false'>
          {!! Form::radio('active', 'false', ['id' => 'active_active_false', 'class' => '', ]) !!}
          Inactive
        </label></div>

      <div style="" class="col-md-6 col-sm-6 col-xs-12">
        <label for='active_active_true'>
          {!! Form::radio('active', 'true', ['id' => 'active_active_true', 'class' => '', ]) !!}
          Publishable(D)
        </label></div>

      @endif
      {{ $errors->first('active', '<p class="help-block">:message</p>') }}
    </div>

  </div>




  {{-- <div class="col-md-4">
                    <div class="progressdisplay">

                      @if (isset($augmentation->ar_logo_url) && !empty($augmentation->ar_logo_url))
                        <div class="arlogo" id="tmpArlogo"> <img width="50px" height="50px" src="/storage/{{$augmentation->ar_logo_url}} ">
</div>
@else
<div class="arlogo" id="tmpArlogo"></div>
@endif


@if (isset($augmentation->target_image_url) && !empty($augmentation->target_image_url))
<div class="target" id="tmpTarget"><img src="/storage/{{$augmentation->target_image_url}} "></div>
@else
<div class="target" id="tmpTarget"></div>
@endif

@if (isset($augmentation->cta_btn_url) && !empty($augmentation->cta_btn_url))
<div class="tmpbtn" id="tmpbtn"><img width="120px" height="40px" src="/storage/{{$augmentation->cta_btn_url}} "></div>
@else
<div class="tmpbtn" id="tmpbtn"></div>
@endif

</div>

</div> --}}

</div>
{{--optionClose --}}

{{--

<div class="hide">

    <div class="form-group {{ $errors->has('targetid') ? 'has-error' : '' }}">
{!! Form::label('targetid','Targetid',['class' => 'col-md-2 control-label']) !!}
<div class="col-md-10">
  {!! Form::number('targetid',null, ['class' => 'form-control', 'placeholder' => 'Enter targetid here...', ]) !!}
  {{ $errors->first('targetid', '<p class="help-block">:message</p>') }}
</div>
</div>

<div class="form-group {{ $errors->has('rating') ? 'has-error' : '' }}">
  {!! Form::label('rating','Rating',['class' => 'col-md-2 control-label']) !!}
  <div class="col-md-10">
    {!! Form::number('rating',null, ['class' => 'form-control', 'placeholder' => 'Enter rating here...', ]) !!}
    {{ $errors->first('rating', '<p class="help-block">:message</p>') }}
  </div>
</div>

<div class="form-group {{ $errors->has('size') ? 'has-error' : '' }}">
  {!! Form::label('size','Size',['class' => 'col-md-2 control-label']) !!}
  <div class="col-md-10">
    {!! Form::number('size',null, ['class' => 'form-control', 'placeholder' => 'Enter size here...', ]) !!}
    {{ $errors->first('size', '<p class="help-block">:message</p>') }}
  </div>
</div>

<div class="form-group {{ $errors->has('added_date') ? 'has-error' : '' }}">
  {!! Form::label('added_date','Added Date',['class' => 'col-md-2 control-label']) !!}
  <div class="col-md-10">
    {!! Form::text('added_date',null, ['class' => 'form-control', 'placeholder' => 'Enter added date here...', ]) !!}
    {{ $errors->first('added_date', '<p class="help-block">:message</p>') }}
  </div>
</div>

<div class="form-group {{ $errors->has('updated_date') ? 'has-error' : '' }}">
  {!! Form::label('updated_date','Updated Date',['class' => 'col-md-2 control-label']) !!}
  <div class="col-md-10">
    {!! Form::text('updated_date',null, ['class' => 'form-control', 'placeholder' => 'Enter updated date here...', ]) !!}
    {{ $errors->first('updated_date', '<p class="help-block">:message</p>') }}
  </div>
</div>

<div class="form-group {{ $errors->has('vname') ? 'has-error' : '' }}">
  {!! Form::label('vname','Vname',['class' => 'col-md-2 control-label']) !!}
  <div class="col-md-10">
    {!! Form::text('vname',null, ['class' => 'form-control', 'minlength' => '1', 'placeholder' => 'Enter vname here...', ]) !!}
    {{ $errors->first('vname', '<p class="help-block">:message</p>') }}
  </div>
</div>

<div class="form-group {{ $errors->has('metafilepath') ? 'has-error' : '' }}">
  {!! Form::label('metafilepath','Metafilepath',['class' => 'col-md-2 control-label']) !!}
  <div class="col-md-10">
    {!! Form::text('metafilepath',null, ['class' => 'form-control', 'minlength' => '1', 'placeholder' => 'Enter metafilepath here...', ]) !!}
    {{ $errors->first('metafilepath', '<p class="help-block">:message</p>') }}
  </div>
</div>

<div class="form-group {{ $errors->has('live_video_url') ? 'has-error' : '' }}">
  {!! Form::label('live_video_url','Live Video Url',['class' => 'col-md-2 control-label']) !!}
  <div class="col-md-10">
    {!! Form::text('live_video_url',null, ['class' => 'form-control', 'minlength' => '1', 'placeholder' => 'Enter live video url here...', ]) !!}
    {{ $errors->first('live_video_url', '<p class="help-block">:message</p>') }}
  </div>
</div>

<div class="form-group {{ $errors->has('live_bundle_ios') ? 'has-error' : '' }}">
  {!! Form::label('live_bundle_ios','Live Bundle Ios',['class' => 'col-md-2 control-label']) !!}
  <div class="col-md-10">
    {!! Form::text('live_bundle_ios',null, ['class' => 'form-control', 'minlength' => '1', 'placeholder' => 'Enter live bundle ios here...', ]) !!}
    {{ $errors->first('live_bundle_ios', '<p class="help-block">:message</p>') }}
  </div>
</div>

<div class="form-group {{ $errors->has('live_bundle_android') ? 'has-error' : '' }}">
  {!! Form::label('live_bundle_android','Live Bundle Android',['class' => 'col-md-2 control-label']) !!}
  <div class="col-md-10">
    {!! Form::text('live_bundle_android',null, ['class' => 'form-control', 'minlength' => '1', 'placeholder' => 'Enter live bundle android here...', ]) !!}
    {{ $errors->first('live_bundle_android', '<p class="help-block">:message</p>') }}
  </div>
</div>

<div class="form-group {{ $errors->has('live_arlogo') ? 'has-error' : '' }}">
  {!! Form::label('live_arlogo','Live Arlogo',['class' => 'col-md-2 control-label']) !!}
  <div class="col-md-10">
    {!! Form::text('live_arlogo',null, ['class' => 'form-control', 'minlength' => '1', 'placeholder' => 'Enter live arlogo here...', ]) !!}
    {{ $errors->first('live_arlogo', '<p class="help-block">:message</p>') }}
  </div>
</div>

<div class="form-group {{ $errors->has('live_cta') ? 'has-error' : '' }}">
  {!! Form::label('live_cta','Live Cta',['class' => 'col-md-2 control-label']) !!}
  <div class="col-md-10">
    {!! Form::text('live_cta',null, ['class' => 'form-control', 'minlength' => '1', 'placeholder' => 'Enter live cta here...', ]) !!}
    {{ $errors->first('live_cta', '<p class="help-block">:message</p>') }}
  </div>
</div>

<div class="form-group {{ $errors->has('live_target_display') ? 'has-error' : '' }}">
  {!! Form::label('live_target_display','Live Target Display',['class' => 'col-md-2 control-label']) !!}
  <div class="col-md-10">
    {!! Form::text('live_target_display',null, ['class' => 'form-control', 'minlength' => '1', 'placeholder' => 'Enter live target display here...', ]) !!}
    {{ $errors->first('live_target_display', '<p class="help-block">:message</p>') }}
  </div>
</div>

<div class="form-group {{ $errors->has('as3folder') ? 'has-error' : '' }}">
  {!! Form::label('as3folder','As3Folder',['class' => 'col-md-2 control-label']) !!}
  <div class="col-md-10">
    {!! Form::text('as3folder',null, ['class' => 'form-control', 'minlength' => '1', 'placeholder' => 'Enter as3folder here...', ]) !!}
    {{ $errors->first('as3folder', '<p class="help-block">:message</p>') }}
  </div>

</div>

</div> --}}
