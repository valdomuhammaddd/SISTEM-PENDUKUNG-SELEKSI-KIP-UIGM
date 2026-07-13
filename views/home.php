<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <?php
    use App\Core\App;
    $title = App::config('name');
    require __DIR__ . '/partials/design_head.php';
    $logoUrl = App::asset('asset/logo_uigm.png');
    ?>
</head>
<body class="bg-surface text-on-surface min-h-screen">
<header class="bg-surface border-b border-outline-variant">
    <div class="max-w-3xl mx-auto px-margin-mobile md:px-margin-desktop h-16 flex items-center gap-md">
        <img src="<?= htmlspecialchars($logoUrl) ?>" alt="UIGM Logo" class="h-10 w-auto object-contain">
        <span class="text-headline-sm font-bold text-primary">SPK KIP Kuliah</span>
    </div>
</header>
<main class="max-w-3xl mx-auto px-margin-mobile md:px-margin-desktop py-2xl">
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-xl">
        <h1 class="text-headline-md text-primary mb-xs"><?= htmlspecialchars(App::config('name')) ?></h1>
        <p class="text-body-sm text-on-surface-variant mb-xl"><?= htmlspecialchars(App::config('subtitle')) ?></p>

        <div class="flex items-center gap-md mb-xl">
            <span class="text-label-md text-on-surface-variant">Status Sistem</span>
            <?php if ($dbStatus === 'connected'): ?>
                <span class="px-md py-xs bg-primary text-on-primary text-label-sm font-bold rounded-full uppercase">Siap</span>
            <?php elseif ($dbStatus === 'failed'): ?>
                <span class="px-md py-xs bg-error text-on-error text-label-sm font-bold rounded-full uppercase">DB Error</span>
            <?php else: ?>
                <span class="px-md py-xs bg-surface-container-high text-on-surface text-label-sm font-bold rounded-full uppercase">Pending</span>
            <?php endif; ?>
        </div>

        <dl class="space-y-lg text-body-sm">
            <div>
                <dt class="text-section-label text-outline uppercase">Institusi</dt>
                <dd class="font-semibold text-on-surface mt-xs"><?= htmlspecialchars(App::config('institution')) ?></dd>
            </div>
            <div>
                <dt class="text-section-label text-outline uppercase">Database</dt>
                <dd class="font-semibold mt-xs"><?= htmlspecialchars($dbStatus) ?></dd>
            </div>
            <?php if ($dbStatus === 'connected'): ?>
                <div>
                    <dt class="text-section-label text-outline uppercase">Kriteria Terdaftar</dt>
                    <dd class="font-semibold mt-xs"><?= (int) $kriteriaCount ?> kriteria (C1–C5)</dd>
                </div>
            <?php endif; ?>
            <?php if ($dbError): ?>
                <div>
                    <dt class="text-section-label text-error uppercase">Error</dt>
                    <dd class="text-error mt-xs"><?= htmlspecialchars($dbError) ?></dd>
                </div>
            <?php endif; ?>
        </dl>

        <?php if ($dbStatus === 'connected'): ?>
            <a href="<?= htmlspecialchars(App::url('/login')) ?>"
               class="inline-flex mt-2xl px-3xl py-md bg-primary text-on-primary font-bold rounded-lg hover:bg-primary-container transition-colors">
                Login ke Sistem
            </a>
        <?php else: ?>
            <ul class="mt-xl text-body-sm text-on-surface-variant list-disc pl-lg space-y-xs">
                <li>Import <code class="bg-surface-container px-xs rounded">database.sql</code> ke MySQL</li>
                <li>Sesuaikan kredensial di <code class="bg-surface-container px-xs rounded">config/database.php</code></li>
                <li>Refresh halaman ini</li>
            </ul>
        <?php endif; ?>
    </section>
    <p class="text-center text-label-sm text-outline mt-xl">&copy; <?= date('Y') ?> <?= htmlspecialchars(App::config('institution')) ?></p>
</main>
</body>
</html>
