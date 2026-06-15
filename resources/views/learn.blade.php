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

{{-- <home :user="user" inline-template> --}}

 <div class="col-md-12 col-sm-12 col-xs-12 text-center" style="height:50px; background-color:rgb(228, 237, 246); padding:20px;  ">How to</div>

 <div class="col-md-12 col-sm-12 col-xs-12" style="padding-top:21px; font-size:.9em;">
      <h5>Titles</h5>


{{-- video block --}}
<div class="row">
  <div class="col-md-12 col-sm-12 col-xs-12" style="padding-top:50px;"></div>

<div class="col-md-2 col-sm-2 col-xs-12" style="background-color:#f4f7fa; border:1px solid #ff0000;border-radius:10px; ">
<h4 class="text-center">Video Creation</h4>
</div>

  <div class="col-md-4 col-sm-4 col-xs-12">
   <div class="embed-responsive embed-responsive-16by9">
     {{-- <iframe autoplay="0" class="embed-responsive-item" src="https://arartisan-public-storage.s3.amazonaws.com/VideoTraining/ARConnex_VideoAR_Creation.mp4"></iframe> --}}
     <video class="embed-responsive-item" controls>
       <source src="https://arartisan-public-storage.s3.amazonaws.com/VideoTraining/ARConnex_VideoAR_Creation.mp4" type="video/mp4">
       Your browser does not support the video tag.
     </video>
   </div>
 </div>

 <div class="col-md-4 col-sm-6 col-xs-12 m-4 ">
   <div class="panel panel-body">
     <p class="m-4 p-4">Video Discription:  The ARConnex image and video can be uploaded from pc or shot live while creating or editing from your mobile device.  We handle the tech behind the scenes and provide AR Clouds to store, manage and deliver your AR content globally. Your uploaded AR media can be pushed live to the cloud in minutes, so anywhere your image exist, it will be instantly recognized by the ARConnex  browser and display your augmented reality experience. Content and target images can be updated at anytime allowing for video communication in AR.
    </p>
 </div>
</div>



</div>
{{-- row video block close --}}






{{-- video block --}}
<div class="row">
  <div class="col-md-12 col-sm-12 col-xs-12" style="padding-top:50px;"></div>

<div class="col-md-2 col-sm-2 col-xs-12" style="background-color:#f4f7fa; border:1px solid #ff0000;border-radius:10px; ">
<h4 class="text-center">Transparent Video Preperation</h4>
</div>

  <div class="col-md-4 col-sm-4 col-xs-12">
   <div class="embed-responsive embed-responsive-16by9">
     {{-- <iframe autoplay="0" class="embed-responsive-item" src="https://arartisan-public-storage.s3.amazonaws.com/VideoTraining/TransparentVideo_ForWEB_Iain.mp4"></iframe> --}}
     <video class="embed-responsive-item" controls>
       <source src="https://arartisan-public-storage.s3.amazonaws.com/VideoTraining/TransparentVideo_ForWEB_Iain.mp4" type="video/mp4">
       Your browser does not support the video tag.
     </video>
     <a href ="https://dev.arartisan.com/wp-content/uploads/2019/11/ARConnex_TransparentVideoTemplate.zip"> Download Transparent Video Template - After Effects CC</a>
   </div>
 </div>

 <div class="col-md-4 col-sm-6 col-xs-12 m-4 ">
   <div class="panel panel-body">
     <p class="m-4 p-4">Video Discription:  Creating Transparent Video AR from your video filmed on green-screen is quick and easy with our downloadable After Effects template.  Our format utilizes a single video file with the Color information at the bottom of the frame and masking information at the top of the frame. In addition to background removal; transparency masking can be used for creative effects, vertical video, as well as control over how and where your videos are positioned on your AR target image.  Watch our 2 minute "How To" video and discover how easy transparent AR Video can be.
    </p>
 </div>
</div>



</div>
{{-- row video block close --}}







{{-- </home> --}}
<div class="panel-footer col-md-12 col-sm-12 col-xs-12 text-center" style="background-color:#f2f2f2; color:#707070; height:400px; font-size:.7em; font-weight:400; padding:10px; ">
<br>
  <h5>Reality Browser Downloads <br> <a href ="https://testflight.apple.com/join/Da8ToJ9W">ARConnex iOS </a>  -  <a href ="https://play.google.com/apps/testing/com.ARArtisanCorp.ARConnex">ARConnex Android</a></h5><br><br><br>
     ARConnex Augmented Reality Clouds <br>Turn-key Social, Creative and Enterprise AR<br>
   <br>

   <a href ="https://dev.arartisan.com/arartisan_home/privacy-policy-2/" target="_blank">Privacy Policy</a> |
   <a href ="https://dev.arartisan.com/arartisan_home/terms-of-service/" target="_blank">Terms of Service</a> |
   <a href ="https://dev.arartisan.com/contact/" target="_blank" >Contact Us</a>
<br>

© 2019 ARArtisan Corp;

</div>

      {{-- container --}}




@endsection
