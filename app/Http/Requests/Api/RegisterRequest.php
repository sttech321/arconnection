<?php

namespace App\Http\Requests\Api;

use Laravel\Spark\Contracts\Http\Requests\Auth\RegisterRequest as Contract;
use Laravel\Spark\Http\Requests\Auth\RegisterRequest as BaseRegisterRequest;


class RegisterRequest extends BaseRegisterRequest implements Contract
{
}