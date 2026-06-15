<?php

namespace App\Http\Controllers\Auth;


use Illuminate\Http\Request;
use Laravel\Spark\Http\Controllers\Auth\LoginController;

class NewLoginController extends LoginController
{
    public function authenticated(Request $request, $user)
    {
        return parent::authenticated($request, $user);
    }
}