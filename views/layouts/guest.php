<?php
use App\Core\App;
$logoUrl = App::asset('asset/logo_uigm.png');
?>
<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <?php require dirname(__DIR__) . '/partials/design_head.php'; ?>
</head>
<body class="bg-surface text-on-surface min-h-screen flex flex-col">
<header class="bg-surface border-b border-outline-variant z-50 no-print">
    <div class="flex justify-between items-center w-full px-margin-mobile md:px-margin-desktop h-16 max-w-7xl mx-auto">
        <a href="<?= htmlspecialchars(App::url('/')) ?>" class="flex items-center gap-md">
            <img src="<?= htmlspecialchars($logoUrl) ?>" alt="UIGM Logo" class="h-10 w-auto object-contain">
            <span class="text-headline-sm font-bold text-primary">SPK KIP Kuliah</span>
        </a>
        <nav class="hidden md:flex items-center gap-xl">
            <a class="text-label-md text-on-surface-variant hover:text-primary transition-colors" href="<?= htmlspecialchars(App::url('/login')) ?>">Login</a>
            <a class="text-label-md text-on-surface-variant hover:text-primary transition-colors" href="<?= htmlspecialchars(App::url('/register')) ?>">Registrasi</a>
        </nav>
    </div>
</header>

<main class="flex-grow">
    <?= $content ?>
</main>

<footer class="border-t border-outline-variant py-lg text-center text-label-sm text-outline no-print">
    &copy; <?= date('Y') ?> <?= htmlspecialchars(App::config('institution')) ?>. Hak cipta dilindungi.
</footer>
</body>
</html>
