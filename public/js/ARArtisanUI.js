$(document).ready(function() {
  $(window).keydown(function(event){
    if(event.keyCode == 13) {
      event.preventDefault();
      return false;
    }
  });
});


$(document).ready(function(){

  $('#Step2').on('click', function() {
      //alert("Step2 click");
    $("#arStart").hide();
    $("#ar3D").hide();
    $("#arVideo").hide();
    $("#arOptions").show();
    $("#goLive").hide();
    $("#Step2").hide();
    $("#Step3").show();
  });

      if (top.location.pathname === '/augmentations/create'){
      $("#arStart").show();
      $("#ar3D").hide();
      $("#arVideo").hide();
      $("#arOptions").hide();
      $("#goLive").hide();
      $("#Step2").hide();
      $("#Step3").hide();

      $('#armode').on('change', function() {
      $("#arVideo").hide();
      $("#ar3D").hide();
        if ( this.value == 'Select AR mode'){
          $("#arVideo").hide();
          $("#ar3D").hide();
        }

          if ( this.value == 'Video-AR'){
            $("#arVideo").show();
            $("#ar3D").hide();
          }
          if ( this.value == '3D-AR'){
            $("#arVideo").hide();
            $("#ar3D").show();
          }

          // $('#armode').on('change', function() {
          //   if ( this.value == 'Select AR mode'){
          //     $("#arVideo").hide();
          //     $("#ar3D").hide();
          //   }
          //     if ( this.value == 'Video-AR'){
          //       $("#arVideo").show();
          //       $("#ar3D").hide();
          //     }else{
          //       $("#arVideo").hide();
          //       $("#ar3D").show();
          //     }



      });

      $('#arVideo').on('change', function() {
          //alert("change");
          if (this.value != 'null'){
            $("#Step2").show();
          }else{
            $("#Step2").hide();
          }
      });

      $("#ar3D").on('change', function() {

            if (bundle_name.value.length > 0 && android_package_url.files.length > 0 && ios_package_url.files.length > 0){
            $("#Step2").show();
            //alert("change");
          }else{
            $("#Step2").hide();
            //alert("fail");
          }
      });



}


//$(document).ready(function(){

$(document).on('change', '#target_image_url', function(){
{   alert("i changed");  }
   var name = document.getElementById("target_image_url").files[0].name;
   var form_data = new FormData();
   var ext = name.split('.').pop().toLowerCase();

     if(jQuery.inArray(ext, ['gif','png','jpg','jpeg']) == -1)
     {   alert("Invalid Image File");  }
   var oFReader = new FileReader();
   oFReader.readAsDataURL(document.getElementById("target_image_url").files[0]);
   var f = document.getElementById("target_image_url").files[0];
   var fsize = f.size||f.fileSize;
       if(fsize > 2000000)
       {   alert("Image File Size is very big");  }

       else  {
         form_data.append("file", document.getElementById('target_image_url').files[0]);
         $.ajaxSetup({     headers: {       'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')     }   });
          $.ajax({
           url:'/augmentations/{augmentation}/edit/target',
           method:"POST",
           data: form_data,
           contentType: false,
           cache: false,
           processData: false,
           beforeSend:function(){     $('#uploaded_image').html("<label class='text-success'>Image Uploading...</label>");    },
           success:function(data)
           {
           $('#uploaded_image').html(data);
            $('#tmpTarget').html(data);
            //tmpTarget = html(data);
           }
          });
        }
    });


      //   if (top.location.pathname != '/augmentations/create')  {

       $(document).on('change', '#target_image_url', function(){

          var name = document.getElementById("target_image_url").files[0].name;
          var form_data = new FormData();
          var ext = name.split('.').pop().toLowerCase();

            if(jQuery.inArray(ext, ['gif','png','jpg','jpeg']) == -1)
            {   alert("Invalid Image File");  }
          var oFReader = new FileReader();
          oFReader.readAsDataURL(document.getElementById("target_image_url").files[0]);
          var f = document.getElementById("target_image_url").files[0];
          var fsize = f.size||f.fileSize;
              if(fsize > 2000000)
              {   alert("Image File Size is very big");  }

              else  {
                form_data.append("file", document.getElementById('target_image_url').files[0]);
                $.ajaxSetup({     headers: {       'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')     }   });
                 $.ajax({
                  url:'/augmentations/create/target',
                  method:"POST",
                  data: form_data,
                  contentType: false,
                  cache: false,
                  processData: false,
                  beforeSend:function(){     $('#uploaded_image').html("<label class='text-success'>Image Uploading...</label>");    },
                  success:function(data)
                  {
                  $('#uploaded_image').html(data);
                   $('#tmpTarget').html(data);
                   //tmpTarget = html(data);
                  }
                 });
               }
           });

         // });

        // if (top.location.pathname != '/augmentations/create')  {
         $(document).on('change', '#ar_logo_url', function(){
              var name = document.getElementById("ar_logo_url").files[0].name;
              var form_data = new FormData();
              var ext = name.split('.').pop().toLowerCase();
                  if(jQuery.inArray(ext, ['gif','png','jpg','jpeg']) == -1)
                  {   alert("Invalid Image File");  }
              var oFReader = new FileReader();
              oFReader.readAsDataURL(document.getElementById("ar_logo_url").files[0]);
                  var f = document.getElementById("ar_logo_url").files[0];
                  var fsize = f.size||f.fileSize;
                  if(fsize > 3000000)
                              {   alert("Image File Size is very big");  }
                  else  {

               form_data.append("file", document.getElementById('ar_logo_url').files[0]);
                  $.ajaxSetup({     headers: {       'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')     }   });
                         $.ajax({
                          url:'/augmentations/create/arlogo',
                          method:"POST",
                          data: form_data,
                          contentType: false,
                          cache: false,
                          processData: false,
                          beforeSend:function(){
                           $('#uploaded_arimage').html("<label class='text-success'>Image Uploading...</label>");
                          },
                          success:function(data)
                          {
                           $('#uploaded_arimage').html(data);
                           $('#tmpArlogo').html(data);
                          }
                        });
                    }
         });



         $(document).on('change', '#cta_btn_url', function(){
                var name = document.getElementById("cta_btn_url").files[0].name;
                var form_data = new FormData();
                var ext = name.split('.').pop().toLowerCase();
                  if(jQuery.inArray(ext, ['gif','png','jpg','jpeg']) == -1)
                  {   alert("Invalid Image File");  }
                  var oFReader = new FileReader();
                  oFReader.readAsDataURL(document.getElementById("cta_btn_url").files[0]);
                  var f = document.getElementById("cta_btn_url").files[0];
                  var fsize = f.size||f.fileSize;
                        if(fsize > 3000000)
                        {   alert("Image File Size is very big");  }
                          else  {
                           form_data.append("file", document.getElementById('cta_btn_url').files[0]);
                           $.ajaxSetup({     headers: {       'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')     }   });
                           $.ajax({
                            url:'/augmentations/create/ctaBtn',
                            method:"POST",
                            data: form_data,
                            contentType: false,
                            cache: false,
                            processData: false,
                            beforeSend:function(){
                             $('#uploaded_btnimage').html("<label class='text-success'>Image Uploading...</label>");
                            },
                            success:function(data)
                            {
                             $('#uploaded_btnimage').html(data);
                             $('#tmpbtn').html(data);
                            }
                           });
                 }
         });





//}); //END


 $(function() {
   if (top.location.pathname != '/augmentations/create')  {
   //  alert("NONCREATE LOAD");
   $("#ar3D").show();
   $("#arVideo").show();
   $("#arOptions").show();
   $("#goLive").hide();
   //$("#Step2").hide();
   //$("#Step3").hide();



   if ($('#armode').val() == 'Video-AR'){
         //alert("NONCREATE LOAD  IM ARVID");
         $("#arVideo").show();
         $("#ar3D").hide();
       };
     if ($('#armode').val() == '3D-AR'){
         //alert("NONCREATE LOAD  IM AR3D");
         $("#arVideo").hide();
         $("#ar3D").show();
       };

   };

 });
