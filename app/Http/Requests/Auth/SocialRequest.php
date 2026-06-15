<?php

namespace App\Http\Requests\Auth;

use Laravel\Spark\Contracts\Http\Requests\Auth\RegisterRequest as Contract;
use Laravel\Spark\Http\Requests\Auth\RegisterRequest;


class SocialRequest extends RegisterRequest implements Contract
{
}