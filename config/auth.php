<?php

return [

    'defaults' => [
        'guard' => 'site',
        'passwords' => 'site_users',
    ],

    'guards' => [

        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        'site' => [
            'driver' => 'session',
            'provider' => 'site_users',
        ],

    ],

    'providers' => [

        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\UserModel::class,
        ],

        'site_users' => [
            'driver' => 'eloquent',
            'model' => App\Models\SiteUserModel::class,
        ],

    ],

    'passwords' => [

        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],

    ],

    'password_timeout' => 10800,

];