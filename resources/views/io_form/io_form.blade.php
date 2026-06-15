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

<home :user="user" inline-template>

  <div class="">
{{-- HEADER DATA --}}
    <div class="row col-md-12 col-sm-12 col-xs-12">







   <form class="form-horizontal" style="margin-left:20px ; margin-top:50px; ">
   <fieldset>

     Middleware will protect this route and the Advertising_Buyers model will List Campaings on previous screen.
     This form will be the endpont of a "Add New Campaign" btn Click on that page.

   <!-- Form Name -->
   <legend class="text-center" style="margin-left:20px ; margin-top:0px; background-color:#ffdddd">
     Insertion Order for Customer Name - CustomerID - 1584 <br> Campaign ID - 295843

   </legend>
   <div class="col-md-12 col-sm-12 col-xs-12" style="padding-top:30px;  "></div>
   <div class="col-md-12 col-sm-12 col-xs-12" style="padding-top:2px; background-color: #ccc; "></div>
   <div class="col-md-12 col-sm-12 col-xs-12" style="padding-top:30px;  "></div>

   <!-- Campaign Name-->
   <div class="form-group">
     <label class="col-md-4 control-label" for="campaign_name">Campaign Name</label>
     <div class="col-md-4">
     <input id="campaign_name" name="campaign_name" type="text" placeholder="Campaign Name" class="form-control input-md" required="">
     <span class="help-block">help</span>
     </div>
   </div>

   <!-- Start Date-->
   Update to Date selectors
   <div class="form-group">
     <label class="col-md-4 control-label" for="start_date">Start Date</label>
     <div class="col-md-6">
       <div class="input-group">
         <span class="input-group-addon">Start Date</span>
         <input id="start_date" name="start_date" class="form-control" placeholder="Start Date Month/Day/year" type="text" required="">
       </div>
       <p class="help-block">help</p>
     </div>
   </div>

   <!-- End Date-->
   <div class="form-group">
     <label class="col-md-4 control-label" for="end_date">End Date</label>
     <div class="col-md-6">
       <div class="input-group">
         <span class="input-group-addon">End Date</span>
         <input id="end_date" name="end_date" class="form-control" placeholder="Date Month/Day/End" type="text" required="">
       </div>
       <p class="help-block">help</p>
     </div>
   </div>

   <!-- Campaign Type -->
   <div class="form-group">
     <label class="col-md-4 control-label" for="campaign_type">Campaign Type</label>
     <div class="col-md-6">
     <div class="checkbox">
       <label for="campaign_type-0">
         <input type="checkbox" name="campaign_type" id="campaign_type-0" value="1">
         CPM Only - $20.00 cpm (Cost per 1000 experience views)
       </label>
   	</div>
     <div class="checkbox">
       <label for="campaign_type-1">
         <input type="checkbox" name="campaign_type" id="campaign_type-1" value="2">
         CPM w Aquisition Control - $30 cpm (Cost per 1000 experience views with control over CTA Button graphic, CTA URL Linking to a valid https:// Landing Page and Sponsor Logo Branding).
       </label>
   	</div>
     </div>
   </div>


   <!-- Campaign Budget-->
   <div class="form-group">
     <label class="col-md-4 control-label" for="campaign_budget">Campaign Daily Budget US Dollars $.</label>
     <div class="col-md-2">
     <input id="campaign_budget" name="campaign_budget" type="text" placeholder="Daily Budget" class="form-control input-md" required="">
     <span class="help-block">help</span>
     </div>
   </div>

{{-- - multiply daily ammount by this IO's date range selected - Ajax--}}
   <div class="form-group">
     <label class="col-md-4 control-label" for="campaign_budget">Total Campaign IO Ammount</label>
     <div class="col-md-2">
     <p> $12,650 </p>
     {{-- <span class="help-block">help</span> --}}
     </div>
   </div>


   <div class="form-group">
     <label class="col-md-4 control-label" for="campaign_budget"></label>
     <div class="col-md-2">
         {{-- <span class="help-block">help</span> --}}
     </div>
   </div>

   <div class="form-group">
     <label class="col-md-4 control-label" for="campaign_type">Licenced ARArtisan Discount</label>
     <div class="col-md-4">
     <div class="checkbox">
       <label for="campaign_type-0">
         <input type="checkbox" name="campaign_type" id="campaign_type-0" value="1" Selected="true" >
        12% Gold   - $1518
       </label>
    </div>
     <div class="checkbox">
       <label for="campaign_type-1">
         <input type="checkbox" name="campaign_type" id="campaign_type-1" value="2">
        20% Platinum  - $2530
       </label>
    </div>
     </div>
   </div>





   <div class="form-group">
     <label class="col-md-4 control-label" for="campaign_budget">Total IO Ammount</label>
     <div class="col-md-2">
     <p> $12,650 </p>
     {{-- <span class="help-block">help</span> --}}
     </div>
   </div>


   <div class="col-md-12 col-sm-12 col-xs-12" style="padding-top:30px;  "></div>
   <div class="col-md-12 col-sm-12 col-xs-12" style="padding-top:2px; background-color: #ccc; "></div>
   <div class="col-md-12 col-sm-12 col-xs-12" style="padding-top:30px;  "></div>


   <!-- Video Type -->
   <div class="form-group">
     <label class="col-md-4 control-label" for="radios">Video Type</label>
     <div class="col-md-6">
     <div class="radio">
       <label for="radios-0">
         <input type="radio" name="radios" id="radios-0" value="1" checked="checked">
         16x9 Landscape HD Video
       </label>
   	</div>
     <div class="radio">
       <label for="radios-1">
         <input type="radio" name="radios" id="radios-1" value="2">
         Transparent Landscape Video (prepared for transparency)
       </label>
   	</div>
     </div>
   </div>

   <!-- Upload Video -->
   <div class="form-group">
     <label class="col-md-4 control-label" for="upload_campaign_video ">Upload Video (15 sec max length)</label>
     <div class="col-md-4">
       <input id="upload_campaign_video " name="upload_campaign_video " class="input-file" type="file">
     </div>
   </div>

If CPM w Aquisition Control we show else hide...
   <div class="form-group">
     <label class="col-md-4 control-label" for="upload_campaign_video ">CTA Button Graphic PNG/JPG - 1:3 proportion - size 300x100 pixels </label>
     <div class="col-md-4">
       <input id="upload_campaign_video " name="upload_campaign_video " class="input-file" type="file">
     </div>
   </div>

   <!-- CTA URL-->
   <div class="form-group">
     <label class="col-md-4 control-label" for="campaign_name">Campaign Landing Page URL</label>
     <div class="col-md-4">
     <input id="cta_button_url" name="cta_button_url" type="text" placeholder="CTA Button Link" class="form-control input-md" required="">
     <span class="help-block">help</span>
     </div>
   </div>

   <!-- CTA URL-->
   <div class="form-group">
     <label class="col-md-4 control-label" for="campaign_name">Campaign Brand Logo 1:1 proportion size 256x256 pixels </label>
     <div class="col-md-4">
     <input id="cta_button_url" name="cta_button_url" type="text" placeholder="CTA Button Link" class="form-control input-md" required="">
     <span class="help-block">help</span>
     </div>
   </div>









 <div class="col-md-12 col-sm-12 col-xs-12" style="padding-top:30px;  "></div>
 <div class="col-md-12 col-sm-12 col-xs-12" style="padding-top:2px; background-color: #ccc; "></div>
 <div class="col-md-12 col-sm-12 col-xs-12" style="padding-top:30px;  "></div>


   <!-- Terms Agreement -->
  <div class="form-group">
    <label class="col-md-4 control-label" for="Expandable Terms of Service">Terms of Service</label>
    <div class="col-md-8">
      <p> Terms Of service- The Intellectual Property disclosure will inform users that the contents, logo and other visual media you created is your property and is protected by copyright laws.
    A Termination clause will inform that users’ accounts on your website and mobile app or users’ access to your website and mobile (if users can’t have an account with you) can be terminated in case of abuses or at your sole discretion.
    A Governing Law will inform users which laws govern the agreement. This should the country in which your company is headquartered or the country from which you operate your website and mobile app.
    A Links To Other Web Sites clause will inform users that you are not responsible for any third party websites that you link to. This kind of clause will generally inform users that they are responsible for reading and agreeing (or disagreeing) with the Terms and Conditions or Privacy Policies of these third parties.
    If your website or mobile app allows users to create content and make that content public to other users, a Content section will inform users that they own the rights to the content they have created. The “Content” clause usually mentions that users must give you (the website or mobile app developer) a license so that you can share this content on your website/mobile app and to make it available to other users.
    Because the content created by users is public to other users, a DMCA notice clause (or Copyright Infringement ) section is helpful to inform users and copyright authors that, if any content is found to be a copyright infringement, you will respond to any DMCA takedown notices received and you will take down the content.
    A Limit What Users Can Do clause can inform users that by agreeing to use your service, they’re also agreeing to not do certain things. This can be part of a very long and thorough list in your Terms and Conditions agreements so as to encompass the most amount of negative uses.</p>
      {{-- <button id="terms_of_io" name="Terms of Insertion Order" class="btn btn-success">Agree</button> --}}
        <label class="col-md-4 control-label" for="Terms of Insertion Order">  <input type="checkbox" name=" Terms of Insertion Order" id="terms_of_io" value="1"> I Agree to the Terms of this Insertion Order
    </label>

    </label>
  </div>
</div>


  <div class="col-md-12 col-sm-12 col-xs-12" style="padding-top:30px;  "></div>
 <div class="col-md-12 col-sm-12 col-xs-12" style="padding-top:2px; background-color: #ccc; "></div>
  <div class="col-md-12 col-sm-12 col-xs-12" style="padding-top:30px;  "></div>


   <!-- Digital_Signature -->
   <div class="form-group">
     <label class="col-md-4 control-label" for="digital_signature">Digital_Signature</label>
     <div class="col-md-4">
       <button id="digital_signature" name="digital_signature" class="btn btn-primary">Sign</button>
     </div>
   </div>

   </fieldset>
   </form>

 </div>
</div>

 </div>


   {{-- <div class="panel-footer"> --}}
   <div class="panel-footer col-md-12 col-sm-12 col-xs-12 text-center" style="background-color:#f2f2f2; color:#707070; height:400px; font-size:.7em; font-weight:400; padding:10px; ">
  <br>
     ARArtisan Experience Browser Downloads - <a href ="#">iOS Mobile</a>  -  <a href ="#">Android Mobile </a><br><br><br>
        Augmented Reality Communication <br>

     -for Everyone  ||
     -for Creative Teams  ||
     -for Enterprise<br>
      <br>
     About |
     Pricing |
     Press |
     Work Here |
     Legal |
     Privacy Policy |
     Contact Us<br>
  <br>
     Youtube  *
  Facebook  *
  Twitter  *
  LinkedIn *
  ARArtisan
  <br>
  © 2019 ARArtisan Corp;
  </div>
  {{-- </div> --}}
        {{-- container --}}


   </div>  {{-- container fluid --}}
  </home>
  @endsection
