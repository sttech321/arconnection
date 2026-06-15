<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Stripe, Mailgun, Mandrill, and others. This file provides a sane
    | default location for this type of information, allowing packages
    | to have a conventional place to find your various credentials.
    |
    */

    'authy' => [
        'secret' => env('AUTHY_SECRET'),
    ],

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
    ],

    'ses' => [
        'key'    => env('SES_KEY'),
        'secret' => env('SES_SECRET'),
        'region' => 'us-east-1',
    ],

    'stripe' => [
        'model'  => App\User::class,
        'key'    => env('STRIPE_KEY'),
        'secret' => env('STRIPE_SECRET'),
    ],

    'facebook' => [
        'client_id' => env('FACEBOOK_CLIENT_ID'),         // Facebook Client ID
        'client_secret' => env('FACEBOOK_CLIENT_SECRET'), // Facebook Client Secret
        'redirect' => env('APP_URL').'/login/facebook/callback',
    ],

    'linkedin2' => [
        'client_id' => env('LINKEDIN_CLIENT_ID'),         // LinkedIn Client ID
        'client_secret' => env('LINKEDIN_CLIENT_SECRET'), // LinkedIn Client Secret
        'redirect' => env('APP_URL').'/login/linkedin2/callback',
    ],

    'pusher_beams' => [
        'instanceId' => env('PUSHER_BEAMS_INSTANCE_ID'),
        'secretKey'  => env('PUSHER_BEAMS_SECRET_KEY'),
    ]
];
