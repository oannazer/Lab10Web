<?php
declare(strict_types=1);

return [
    'name' => 'Lab10Web',
    'base_path' => '/lab10_php_oop',
    'database' => [
        'host' => 'localhost',
        'username' => 'root',
        'password' => '',
        'db_name' => 'latihan1',
    ],
    'users_database' => [
        'host' => 'localhost',
        'username' => 'root',
        'password' => '',
        'db_name' => 'latihan_oop',
        'port' => (int) (getenv('LAB11_DB_PORT') ?: '3306'),
    ],
    'demo_user' => 'admin',
    'demo_password' => 'lab10admin',
];
