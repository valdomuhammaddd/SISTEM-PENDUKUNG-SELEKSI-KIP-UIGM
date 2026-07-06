<?php

declare(strict_types=1);

return [
    'name'        => 'SPK KIP Kuliah',
    'institution' => 'Universitas Indo Global Mandiri',
    'subtitle'    => 'Sistem Pendukung Keputusan – Seleksi Penerima KIP Kuliah',
    'base_url'    => getenv('APP_URL') ?: 'http://localhost:8888/spk-kip-uigm/public',
    'base_path'   => getenv('APP_BASE_PATH') ?: '/spk-kip-uigm/public',
    'use_query_router' => true,
    'debug'       => (bool) (getenv('APP_DEBUG') ?: true),
    'timezone'    => 'Asia/Jakarta',
    'upload'      => [
        'max_size'   => 2 * 1024 * 1024, // 2 MB
        'allowed'    => ['pdf', 'jpg', 'jpeg', 'png'],
        'path'       => dirname(__DIR__) . '/storage/uploads',
    ],
];
