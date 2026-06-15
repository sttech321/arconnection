<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Panoscape\Vuforia\Facades\VuforiaWebService;
//use Panoscape\Vuforia\VuforiaWebService;
use Laravel\Spark\Spark;
use VWS;

class VuforiaController extends Controller
{




  function __construct(VuforiaWebService $vws)
  {
    $this->middleware('auth:web');

    $config = config('vws');
    $vws = VWS::create($config);
    $result = $vws->getTargets();
}


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

      $result =  VWS::getTargets();
      $status= $result['status'];

        if($result['status'] == 201)
            {
                $body = json_decode($result['body']);

                return view('arCloud.index');

            }
            else
            {

        if($result['status'] == 200){
            $body = json_decode($result['body']);

            return view('arCloud.index',['body'=> $body]);
            }

        if($result['status'] == 404){
            $body = json_decode($result['body']);

            return view('arCloud.index',['body'=> $body]);
          }


    }

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
      $result = VWS::getTarget($id);
      $status= $result['status'];
      if($result['status'] == 200){

      $body = json_decode($result['body']);
     return ("SHOW PAGE");
      //return view('arCloud.show', ['body'=> $body]);
      }else{
        return('SHOW PAGE error');
      }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {


    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
