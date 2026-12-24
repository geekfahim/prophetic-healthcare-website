<?php

return [
    'login_prefill' => env('ADMIN_LOGIN_PREFILL', false),
    'seed' => [
        'name' => env('ADMIN_NAME'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],
];
