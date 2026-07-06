<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'SPK KIP Kuliah') ?> — <?= htmlspecialchars(\App\Core\App::config('institution')) ?></title>
    <link rel="stylesheet" href="<?= htmlspecialchars(\App\Core\App::asset('assets/css/app.css')) ?>">
</head>
<body class="guest-page">
    <header class="guest-header">
        <div class="guest-logo" aria-hidden="true">U</div>
        <div class="guest-brand">
            <h1><?= htmlspecialchars(\App\Core\App::config('institution')) ?></h1>
            <p><?= htmlspecialchars(\App\Core\App::config('subtitle')) ?></p>
        </div>
    </header>

    <main class="guest-main">
        <?= $content ?>
    </main>

    <footer class="guest-footer">
        &copy; <?= date('Y') ?> <?= htmlspecialchars(\App\Core\App::config('institution')) ?>. Hak cipta dilindungi.
    </footer>
</body>
</html>
