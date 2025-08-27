<?php

// config/auth.php

return [
    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'), // Can be 'web' or 'user' if you prefer 'user' as default
        'passwords' => 'users',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users', // Points to the 'users' provider defined below
        ],
        'api' => [
            'driver' => 'token',
            'provider' => 'users',
            'hash' => false,
        ],
        // <--- THIS IS THE CRITICAL PART --->
        'user' => [ // Make sure this key is exactly 'user' (lowercase)
            'driver' => 'session', // Or 'token' if you intend it for API
            'provider' => 'users', // This must match a provider key below
        ],
    ],

    'providers' => [
        'users' => [ // Make sure this key is exactly 'users' (lowercase)
            'driver' => 'eloquent',
            'model' => App\Models\User::class, // Ensure this model path is correct
        ],
        // ... other providers if you have them
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_resets',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],
];