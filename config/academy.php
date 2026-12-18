<?php

return [
    'name' => env('ACADEMY_NAME', 'Initiation of Physics'),
    'city' => env('ACADEMY_CITY', 'Raipur'),
    'state' => env('ACADEMY_STATE', 'Chhattisgarh'),
    'teacher' => [
        'name' => env('TEACHER_NAME'),
        'credentials' => env('TEACHER_CREDENTIALS'),
        'bio' => env('TEACHER_BIO'),
    ],
    'contact' => [
        'address' => env('CONTACT_ADDRESS'),
        'phone' => env('CONTACT_PHONE'),
        'email' => env('CONTACT_EMAIL'),
        'class_times' => env('CLASS_TIMES'),
        'maps_url' => env('GOOGLE_MAPS_URL'),
    ],
];
