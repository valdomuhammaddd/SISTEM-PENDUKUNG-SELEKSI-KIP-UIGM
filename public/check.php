<?php

declare(strict_types=1);

/**
 * System Health Checker — SPK KIP Kuliah UIGM
 * Standalone diagnostic for client handover.
 * Access: /public/check.php
 */

$configPath = dirname(__DIR__) . '/config/database.php';
$uploadsPath = dirname(__DIR__) . '/storage/uploads';

$requiredTables = [
    'users',
    'camaba_profiles',
    'pengajuan_kip',
    'dokumen_pengajuan',
    'kriteria',
    'subkriteria',
    'penilaian_alternatif',
    'hasil_seleksi',
    'pengaturan_sistem',
];

$checks = [];

// 1. PHP Version
$phpOk = version_compare(PHP_VERSION, '8.0.0', '>=');
$checks[] = [
    'label'  => 'PHP Version',
    'detail' => PHP_VERSION . ' (requires >= 8.0)',
    'status' => $phpOk ? 'OK' : 'ERROR',
    'ok'     => $phpOk,
];

// 2. Database Connection
$dbOk = false;
$dbDetail = '';
$pdo = null;
$existingTables = [];

if (!is_file($configPath)) {
    $dbDetail = 'Connection Failed: config/database.php not found';
} else {
    try {
        $config = require $configPath;
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $config['host'] ?? '127.0.0.1',
            $config['port'] ?? '3306',
            $config['database'] ?? '',
            $config['charset'] ?? 'utf8mb4'
        );
        $pdo = new PDO(
            $dsn,
            $config['username'] ?? '',
            $config['password'] ?? '',
            $config['options'] ?? [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]
        );
        $pdo->query('SELECT 1');
        $dbOk = true;
        $dbDetail = 'Connected';
    } catch (Throwable $e) {
        $dbDetail = 'Connection Failed: ' . $e->getMessage();
    }
}

$checks[] = [
    'label'  => 'Database Connection',
    'detail' => $dbDetail,
    'status' => $dbOk ? 'Connected' : 'ERROR',
    'ok'     => $dbOk,
];

// 3. Directory Permissions
$writable = is_dir($uploadsPath) && is_writable($uploadsPath);
$checks[] = [
    'label'  => 'Directory Permissions',
    'detail' => 'storage/uploads/ ' . ($writable ? 'is writable' : (is_dir($uploadsPath) ? 'is not writable' : 'does not exist')),
    'status' => $writable ? 'OK' : 'ERROR',
    'ok'     => $writable,
];

// 4. Database Tables
$tablesOk = false;
$tablesDetail = '';
$missing = [];

if ($pdo instanceof PDO) {
    try {
        $stmt = $pdo->query('SHOW TABLES');
        $existingTables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $existingLower = array_map('strtolower', $existingTables);

        foreach ($requiredTables as $table) {
            if (!in_array(strtolower($table), $existingLower, true)) {
                $missing[] = $table;
            }
        }

        if ($missing === []) {
            $tablesOk = true;
            $tablesDetail = 'All 9 required tables present';
        } else {
            $tablesDetail = 'MISSING: ' . implode(', ', $missing);
        }
    } catch (Throwable $e) {
        $tablesDetail = 'MISSING: unable to query tables — ' . $e->getMessage();
    }
} else {
    $tablesDetail = 'MISSING: skipped (no database connection)';
}

$checks[] = [
    'label'  => 'Database Tables',
    'detail' => $tablesDetail,
    'status' => $tablesOk ? 'OK' : 'MISSING',
    'ok'     => $tablesOk,
];

$allOk = true;
foreach ($checks as $c) {
    if (!$c['ok']) {
        $allOk = false;
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>System Health Check — SPK KIP Kuliah UIGM</title>
    <style>
        :root { color-scheme: light; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "IBM Plex Sans", "Segoe UI", Helvetica, Arial, sans-serif;
            background: #f4f4f4;
            color: #111;
            line-height: 1.45;
        }
        .wrap {
            max-width: 720px;
            margin: 2.5rem auto;
            padding: 0 1.25rem;
        }
        h1 {
            font-size: 1.35rem;
            font-weight: 600;
            margin: 0 0 0.35rem;
            letter-spacing: -0.02em;
        }
        .sub {
            color: #555;
            font-size: 0.9rem;
            margin: 0 0 1.5rem;
        }
        .banner {
            border: 1px solid #111;
            background: #fff;
            padding: 0.85rem 1rem;
            margin-bottom: 1.25rem;
            font-size: 0.95rem;
            font-weight: 600;
        }
        .banner.fail { background: #111; color: #fff; }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border: 1px solid #ccc;
        }
        th, td {
            text-align: left;
            padding: 0.75rem 1rem;
            border-bottom: 1px solid #ddd;
            vertical-align: top;
            font-size: 0.92rem;
        }
        th {
            background: #111;
            color: #fff;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        tr:last-child td { border-bottom: 0; }
        .status {
            font-weight: 700;
            font-size: 0.8rem;
            letter-spacing: 0.03em;
            white-space: nowrap;
        }
        .ok { color: #111; }
        .bad { color: #8b0000; }
        .detail { color: #444; word-break: break-word; }
        footer {
            margin-top: 1.25rem;
            font-size: 0.8rem;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>System Health Check</h1>
        <p class="sub">SPK Seleksi Penerima KIP Kuliah — Universitas Indo Global Mandiri</p>

        <div class="banner <?= $allOk ? '' : 'fail' ?>">
            <?= $allOk ? 'ALL CHECKS PASSED' : 'ISSUES DETECTED — review items below' ?>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Check</th>
                    <th>Status</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($checks as $c): ?>
                    <tr>
                        <td><?= htmlspecialchars($c['label']) ?></td>
                        <td class="status <?= $c['ok'] ? 'ok' : 'bad' ?>">
                            <?= htmlspecialchars($c['status']) ?>
                        </td>
                        <td class="detail"><?= htmlspecialchars($c['detail']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <footer>
            Generated <?= date('Y-m-d H:i:s') ?> &middot; Standalone diagnostic &middot; No credentials are displayed
        </footer>
    </div>
</body>
</html>
