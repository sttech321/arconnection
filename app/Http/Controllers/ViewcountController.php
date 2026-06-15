<?php

namespace App\Http\Controllers;
use App\Models\Viewcount;
use App\Models\Team_count;
use App\Models\Augmentation;
use App\Http\Controllers\Controller;
//use Illuminate\Http\Request;


class ViewcountController extends Controller
{


  public function __construct()
  {
      //$this->middleware('auth',['except' => ['search','list']]);

  }

    /**
     * Show the form for creating a new augmentation.
     *
     * @return Illuminate\View\View
     */
    public function create()
    {
        return view('counttest');
    }



    /**
     * Store a new view record in the Viewcount table.
     *
     * @param App\Http\Requests\ $request
     *
     * @return Illuminate\Http\RedirectResponse | Illuminate\Routing\Redirector
     */
    public function store($data)
    {

      try {

        Viewcount::create($data);

        return response()->json(['message' => 'Success view successfully added'], 200);

      } catch (Exception $exception) {
        return response()->json(['message' => 'Failed view count'], 304);
      }

    }



 }
