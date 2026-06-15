<?php

return [
    // App\User::LICENSED_ROLE => [
    //     'experience' => 0,
    //     'views' => 0,
    //     'price' => 0
    // ],
    App\User::LICENSED_GOLD_ROLE => [
        'experience' => 1000,
        'views' => 50000,
        'price' => 0.05
    ],

    App\User::LICENSED_PLATINUM_ROLE => [
        'experience' => 1000,
        'views' => 100000,
        'price' => 0.05
    ],
];
