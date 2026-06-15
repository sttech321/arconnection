 <!DOCTYPE html>
<html lang="en">
<head>
    <!-- Meta Information -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', config('app.name'))</title>

    <!-- Fonts -->
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:300,400,600' rel='stylesheet' type='text/css'>

    <link href="{{ mix('css/app.css') }}" rel="stylesheet">

</head>

<body style="background-image:url('/img/SplashBaseCloud.png'); background-size: cover; background-attachment: fixed; ">
    <div style="z-index: 0;height: 100%;width: 100%;position: fixed; overflow: auto;top: 0px;left: 0px; background: rgba(0, 0, 0, 0.1);" ></div>


  <div class="container">

  <div class="main-header  col-md-12 col-sm-12 col-xs-12 text-center" style="padding-bottom:10px; margin-top:20px;">
    <img src="images/logos/ARConnex_0007_400.png" style="width:250px; margin-top:20px;"><br>

  </div>
<br>
<a style="color:#fff" class="text-center" href="/register">
  <div class="col-md-6 col-sm-6 col-xs-12" style="padding-bottom:10px; margin-top:20px;">
      <div class="text-center" style="background-color:#188dbd; color:#fff; padding-top:10px;padding-bottom:10px; margin-top:20px;">
          <h4 class="text-center" >Sign Up</h4>
      </div>
  </div></a>

<a style="color:#fff" href="/home">
  <div class="col-md-6 col-sm-6 col-xs-12" style="padding-bottom:100px; margin-top:20px;">
      <div class="text-center" style="background-color:green; color:#fff; padding-top:10px;padding-bottom:10px; margin-top:20px;">
        <h4 class="text-center" >Login<h4>
      </div>
  </div></a>

<br><br><br><br>
<div class="text-center" style="padding-top:110px; margin-top:50px;">
    <strong class="text-center" style="color:#666"> Welcome to the
      <span style="color:#000; ">AR</span><span style="color:red;">Connex</span>
      <span style="color:#666;"> Cloud</span>
    </strong>
</div>
<br>

</div>
</body>

</html>
