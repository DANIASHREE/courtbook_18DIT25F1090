<?php

return [
    [
        'username' => 'admin',
        'name' => 'Administrator',
        'password' => password_hash('Admin123', PASSWORD_DEFAULT)
    ],
    [
        'username' => 'user1',
        'name' => 'User One',
        'password' => password_hash('User123', PASSWORD_DEFAULT)
    ],
    [
        'username' => 'user2',
        'name' => 'User Two',
        'password' => password_hash('User456', PASSWORD_DEFAULT)
    ]
];