<?php

declare(strict_types=1);

/**
 * Konfigurasi koneksi database MySQL via PDO.
 * Default: MAMP (Apache :8888, MySQL :8889, user root / pass root).
 */
return [
    'host'     => getenv('DB_HOST') ?: '127.0.0.1',
    'port'     => getenv('DB_PORT') ?: '8889',
    'database' => getenv('DB_NAME') ?: 'spk_kip_uigm',
    'username' => getenv('DB_USER') ?: 'root',
    'password' => getenv('DB_PASS') ?: 'root',
    'charset'  => 'utf8mb4',
    'options'  => [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ],
];
