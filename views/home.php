<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(\App\Core\App::config('name')) ?></title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, -apple-system, sans-serif; background: #f5f5f5; color: #111; line-height: 1.6; }
        .container { max-width: 720px; margin: 3rem auto; padding: 0 1.5rem; }
        .card { background: #fff; border: 1px solid #111; padding: 2rem; }
        h1 { font-size: 1.25rem; text-transform: uppercase; letter-spacing: .05em; margin-bottom: .25rem; }
        .subtitle { color: #666; font-size: .875rem; margin-bottom: 1.5rem; }
        .badge { display: inline-block; padding: .25rem .75rem; font-size: .75rem; font-weight: 700; text-transform: uppercase; }
        .badge-ok { background: #111; color: #fff; }
        .badge-fail { background: #dc2626; color: #fff; }
        .badge-warn { background: #e5e5e5; color: #111; }
        dl { margin-top: 1.5rem; }
        dt { font-size: .75rem; text-transform: uppercase; color: #666; margin-top: 1rem; }
        dd { font-weight: 600; }
        .error { color: #dc2626; font-size: .875rem; margin-top: .5rem; }
        ul { margin-top: 1rem; padding-left: 1.25rem; font-size: .875rem; }
        footer { margin-top: 2rem; text-align: center; font-size: .75rem; color: #999; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1><?= htmlspecialchars(\App\Core\App::config('name')) ?></h1>
            <p class="subtitle"><?= htmlspecialchars(\App\Core\App::config('subtitle')) ?></p>

            <p>
                <strong>Phase 1</strong> — Database Architecture &amp; Core Setup
                <?php if ($dbStatus === 'connected'): ?>
                    <span class="badge badge-ok">Siap</span>
                <?php elseif ($dbStatus === 'failed'): ?>
                    <span class="badge badge-fail">DB Error</span>
                <?php else: ?>
                    <span class="badge badge-warn">Pending</span>
                <?php endif; ?>
            </p>

            <dl>
                <dt>Institusi</dt>
                <dd><?= htmlspecialchars(\App\Core\App::config('institution')) ?></dd>

                <dt>Status Database</dt>
                <dd><?= htmlspecialchars($dbStatus) ?></dd>

                <?php if ($dbStatus === 'connected'): ?>
                    <dt>Kriteria Terdaftar</dt>
                    <dd><?= $kriteriaCount ?> kriteria (C1–C5)</dd>

                    <dt>Mulai Aplikasi</dt>
                    <dd><a href="<?= htmlspecialchars(\App\Core\App::url('/login')) ?>">Login ke Sistem &rarr;</a></dd>
                <?php endif; ?>

                <?php if ($dbError): ?>
                    <dt>Error</dt>
                    <dd class="error"><?= htmlspecialchars($dbError) ?></dd>
                <?php endif; ?>
            </dl>

            <?php if ($dbStatus === 'failed'): ?>
                <ul>
                    <li>Import <code>database.sql</code> ke MySQL</li>
                    <li>Sesuaikan kredensial di <code>config/database.php</code></li>
                    <li>Refresh halaman ini</li>
                </ul>
            <?php endif; ?>
        </div>

        <footer>&copy; <?= date('Y') ?> <?= htmlspecialchars(\App\Core\App::config('institution')) ?></footer>
    </div>
</body>
</html>
