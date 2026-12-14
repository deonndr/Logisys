<?php

return [

    'admin' => [
        'username' => env('ADMIN_USERNAME', 'admin'),
        'email' => env('ADMIN_EMAIL', 'admin@logisys.local'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    'demo' => [
        'username' => env('DEMO_STAFF_USERNAME', 'staff.inbound'),
        'email' => env('DEMO_STAFF_EMAIL', 'staff.inbound@logisys.local'),
        'password' => env('DEMO_STAFF_PASSWORD'),
    ],

    'demo_seed' => (bool) env('DEMO_SEED', false),

    'show_credentials' => (bool) env('DEMO_SHOW_CREDENTIALS', false),

];
