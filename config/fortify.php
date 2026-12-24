<?php

use Laravel\Fortify\Features;

return [

    /*
    |--------------------------------------------------------------------------
    | Guard & Password Broker
    |--------------------------------------------------------------------------
    */

    'guard' => 'web',

    'passwords' => 'users',

    /*
    |--------------------------------------------------------------------------
    | Username / Email
    |--------------------------------------------------------------------------
    */

    'username' => 'email',

    'email' => 'email',

    'lowercase_usernames' => true,

    /*
    |--------------------------------------------------------------------------
    | Home Path
    |--------------------------------------------------------------------------
    |
    | Where users are sent after authenticating. The dashboard route forwards
    | users with access to the admin area to the admin dashboard.
    |
    */

    'home' => '/dashboard',

    /*
    |--------------------------------------------------------------------------
    | Routes
    |--------------------------------------------------------------------------
    */

    'prefix' => '',

    'domain' => null,

    'middleware' => ['web', 'throttle:guest-forms'],

    'views' => true,

    /*
    |--------------------------------------------------------------------------
    | Rate Limiting
    |--------------------------------------------------------------------------
    |
    | The limiters are defined in App\Providers\FortifyServiceProvider.
    |
    */

    'limiters' => [
        'login' => 'login',
        'two-factor' => 'two-factor',
    ],

    /*
    |--------------------------------------------------------------------------
    | Features
    |--------------------------------------------------------------------------
    |
    | Optional features can be toggled from the environment file. Profile and
    | password updates are handled by App\Http\Controllers\ProfileController.
    |
    */

    'features' => array_values(array_filter([
        env('AUTH_REGISTRATION', true) ? Features::registration() : null,
        Features::resetPasswords(),
        env('AUTH_EMAIL_VERIFICATION', false) ? Features::emailVerification() : null,
        env('AUTH_TWO_FACTOR', true) ? Features::twoFactorAuthentication([
            'confirm' => true,
            'confirmPassword' => true,
        ]) : null,
    ])),

];
