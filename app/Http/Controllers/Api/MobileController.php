<?php

namespace App\Http\Controllers\Api;
use App\User;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;


class MobileController extends Controller
{
  private $mkey;
  private $function;

      public function index(Request $request)
      {
        $vl=env('VUFORIA_MOBILE_LIC_KEY');
        $vlv= "cu0HreQ9nbdcCfzzlAM/yXTalu//1+kTCIobCw/9n7mqK7CrxYXem6oauC9u8BLdmRDn2a98VA+g65smyHjVPfAtlFs21/AmHPUoV5dD3UA+GvriA+4l35pzj11koPc6vWJNx9XO1r+mRqEBaTTWUML/vmpgqO6nAEkdZfuCyxBDC7oXPfNuVoyaoV/aKdaVmQQcwQxzUGtalbwwUNS1Vg6HfVgEeKUjBHTOtZsDkIGGZkU+9EE+mSv8VaPngpEwWfrloGo6KIDXok4LOoltCwrrpXjHNCXS2lkRRLc3Z+AF8QZCMGkUSuV7FNo7UxLrZhbuFDR6mr7tgMtAj+hMSvv4TfVhrO9k1KOTWueAxTp2bvm2PcQu6lNMDesHspiRP/Z0L6AeonUYFoq8YigRtTXhG90Vg8U/gDbxYaL1arVN3nb/w0wsKMiTcQzj7xdg5U2D4EruAg/3QB/LZ8BciKC0+w9q+MqTditOzgCMJJxNwmCLi9Odo2f62u4o/xtJZzIXUE/SYrXlgy/rkSjRWQ==";
        $vli= "TFFAmyRTtlJmrGJArhELrg==";
        $vra=env('VUFORIA_MOBILE_RECO_AKEY');
        $vri= "ZKwdbt2UOd5ux1LWTxzu0Qb==";
        $vrs=env('VUFORIA_MOBILE_RECO_SKEY');
        $vsi="N2IiLCJpYXQiOjE2MzA1MD==";
        $e="FOjE2GLwrRm7YrshJ7l81a1==";
        $bp=env('MOBILE_MEDIA_PATH');//https://arconnex-media1.s3.amazonaws.com/
        $bpp=env('MOBILE_PUBLIC_PATH');//https://arconnex-app-storage.s3.amazonaws.com/

        
        $data = [
        'vl' => $vl, //VUFORIA_MOBILE_LIC
        'vlv' => $vlv,//fake
        'vli' => $vli,//fakeIV
        'vra' => $vra, //RECO_Access KEY
        'vri' => $vri, //fake
        'vrs' => $vrs, //RECO_Secret KEY
        'vsi' => $vsi, //fake
        'e' => $e, //fake
        'b' => $bp, //mediaPath
        'b2' => $bpp, //storagePath
        ];

        //Log::info($data);

        return response()->json($data);

      }

      public function keyExchange(Request $request)
      {
        $idata = $request->header($mkey = 'Authorization');
         if($idata == "6gj0Wd2+PIA8wIiQZXjdSQgr"){
           $gid=env('ARCONNEX_MOBILE_PW_GRANT_ID');

           $i=env('ARCONNEX_MOBILE_PW_GRANT_IV');
           $k=env('ARCONNEX_AES_KEY');
           $data = [
           'gid' => $gid, //Grant ID
           'k' => $k, //Grant MOBILE ENC AES Password
           'i'=> $i, // Grant MOBILE ENC AES IV
           ];

           return response()->json($data);

         }else{
           return response()->json(['message' => 'Connection Aborted'], 400);

         }


       }







  public function mEncryptString($value)
     {
         return $this->mEncrypt($value, false);
     }
  public function mEncrypt($value, $serialize = true)
    {
  $key="oPW7If2DvE+VYx94L/H9sW0krfIduNyQgqPsPje77m0="; //This must match mobiles
  $cipher = 'AES-256-CBC';
        $iv = random_bytes(openssl_cipher_iv_length($cipher));
        $value = \openssl_encrypt(
            $serialize ? serialize($value) : $value,
            $cipher, env('ARCONNEX_AES_KEY'), 0, $iv
        );
      $json = json_encode(compact('iv', 'value'));
      return base64_encode($json);
    }


public function mDecrypt($value, $iv )
  {
  $key="oPW7If2DvE+VYx94L/H9sW0krfIduNyQgqPsPje77m0="; //This must match mobiles
  $cipher = "AES-256-CBC";

      $iv = base64_decode($iv);
      $decrypted = \openssl_decrypt(
          $value, $cipher, $key, 0, $iv
      );
      //Log::info("decrypted: ". $decrypted);
      return $decrypted;
  }
}
