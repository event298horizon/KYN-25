<?php
return [
    'auth_profiles' => [
        'service_account' => [
            'credentials_json' => storage_path('google-calendar.json'),
        ],
    ],
    'default_auth_profile' => env('GOOGLE_CALENDAR_AUTH_PROFILE', 'service_account'),
    'calendar_id' => env('GOOGLE_CALENDAR_ID'),
];
