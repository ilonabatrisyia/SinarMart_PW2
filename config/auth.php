<?php

return [
    'defaults' => [
        'guard' => 'web',
        'passwords' => 'pengguna',
    ],
    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'pengguna',
        ],
    ],
    'providers' => [
        'pengguna' => [
            'driver' => 'eloquent',
            'model' => App\Models\Pengguna::class,
        ],
    ],
];
