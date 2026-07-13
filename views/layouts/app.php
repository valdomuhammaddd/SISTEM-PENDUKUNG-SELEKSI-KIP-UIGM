<?php
use App\Core\App;
use App\Core\Session;

$role = Session::get('role', '');
$currentUrl = (string) ($_GET['url'] ?? '');
$logoUrl = App::asset('asset/logo_uigm.png');

$navItems = match ($role) {
    'camaba' => [
        ['label' => 'Dashboard', 'url' => '/camaba/dashboard', 'icon' => 'dashboard', 'active' => str_starts_with($currentUrl, 'camaba/dashboard')],
        ['label' => 'Form Pengajuan', 'url' => '/camaba/pengajuan', 'icon' => 'description', 'active' => str_starts_with($currentUrl, 'camaba/pengajuan')],
        ['label' => 'Cek Hasil', 'url' => '/camaba/hasil', 'icon' => 'analytics', 'active' => str_starts_with($currentUrl, 'camaba/hasil')],
    ],
    'petugas_kip' => [
        ['label' => 'Dashboard', 'url' => '/petugas/dashboard', 'icon' => 'dashboard', 'active' => str_starts_with($currentUrl, 'petugas/dashboard')],
        ['label' => 'Pendaftaran', 'url' => '/petugas/pendaftaran', 'icon' => 'folder_open', 'active' => str_starts_with($currentUrl, 'petugas/pendaftaran') || str_starts_with($currentUrl, 'petugas/detail')],
        ['label' => 'Kriteria & Bobot', 'url' => '/petugas/kriteria', 'icon' => 'tune', 'active' => str_starts_with($currentUrl, 'petugas/kriteria')],
        ['label' => 'Hasil Penilaian', 'url' => '/petugas/hasil-penilaian', 'icon' => 'calculate', 'active' => str_starts_with($currentUrl, 'petugas/hasil-penilaian')],
        ['label' => 'Laporan', 'url' => '/petugas/laporan', 'icon' => 'print', 'active' => str_starts_with($currentUrl, 'petugas/laporan')],
    ],
    'bimawa' => [
        ['label' => 'Dashboard', 'url' => '/bimawa/dashboard', 'icon' => 'dashboard', 'active' => str_starts_with($currentUrl, 'bimawa/dashboard')],
        ['label' => 'Hasil Seleksi', 'url' => '/bimawa/persetujuan', 'icon' => 'verified', 'active' => str_starts_with($currentUrl, 'bimawa/persetujuan') || str_starts_with($currentUrl, 'bimawa/setujui')],
    ],
    default => [],
};

$roleLabel = match ($role) {
    'camaba' => 'Camaba',
    'petugas_kip' => 'Petugas KIP',
    'bimawa' => 'Bimawa',
    default => 'User',
};

$userName = (string) Session::get('nama', 'User');
$userInitial = strtoupper(substr($userName !== '' ? $userName : 'U', 0, 1));
?>
<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <?php require dirname(__DIR__) . '/partials/design_head.php'; ?>
</head>
<body class="bg-surface text-on-surface min-h-screen flex overflow-x-hidden">
<aside class="fixed left-0 top-0 h-full w-64 bg-primary-container flex flex-col pt-2xl pb-md z-50 no-print">
    <div class="px-md mb-xl flex items-center gap-sm">
        <img src="<?= htmlspecialchars($logoUrl) ?>" alt="UIGM Logo" class="h-10 w-auto object-contain bg-white rounded-lg p-1">
        <div class="flex flex-col min-w-0">
            <span class="text-headline-sm font-bold text-on-primary leading-tight truncate">SPK KIP</span>
            <span class="text-[10px] text-on-primary/70 tracking-wider uppercase">UIGM Portal</span>
        </div>
    </div>

    <div class="px-md mb-lg">
        <div class="flex items-center gap-sm bg-primary/30 rounded-lg px-md py-sm">
            <div class="w-9 h-9 rounded-full bg-secondary-fixed text-primary font-bold flex items-center justify-center text-label-md">
                <?= htmlspecialchars($userInitial) ?>
            </div>
            <div class="min-w-0">
                <p class="text-label-md font-bold text-on-primary truncate"><?= htmlspecialchars($userName) ?></p>
                <p class="text-label-sm text-on-primary/60"><?= htmlspecialchars($roleLabel) ?></p>
            </div>
        </div>
    </div>

    <nav class="flex-1 flex flex-col gap-xs overflow-y-auto">
        <?php foreach ($navItems as $item): ?>
            <a href="<?= htmlspecialchars(App::url($item['url'])) ?>"
               class="flex items-center gap-md px-md py-sm transition-colors <?= $item['active']
                   ? 'bg-secondary-container/20 border-l-4 border-secondary-fixed text-on-primary font-bold'
                   : 'text-on-primary/70 hover:text-on-primary hover:bg-primary-fixed-dim/10 border-l-4 border-transparent' ?>">
                <span class="material-symbols-outlined text-[22px]"><?= htmlspecialchars($item['icon']) ?></span>
                <span class="text-label-md"><?= htmlspecialchars($item['label']) ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="mt-auto px-md pt-md border-t border-on-primary/10">
        <a href="<?= htmlspecialchars(App::url('/logout')) ?>"
           class="group text-on-primary/70 hover:text-error flex items-center gap-md px-md py-sm transition-colors rounded-lg hover:bg-error-container/10">
            <span class="material-symbols-outlined">logout</span>
            <span class="text-label-md">Logout</span>
        </a>
    </div>
</aside>

<div class="ml-64 flex-1 flex flex-col min-h-screen">
    <header class="app-topbar sticky top-0 z-40 w-full h-16 bg-surface-container-lowest border-b border-outline-variant flex items-center justify-between px-margin-desktop no-print">
        <h1 class="text-headline-sm font-bold text-primary truncate"><?= htmlspecialchars($title ?? 'Dashboard') ?></h1>
        <div class="flex items-center gap-md">
            <div class="text-right hidden md:block">
                <p class="text-label-md font-bold text-on-surface"><?= htmlspecialchars($userName) ?></p>
                <p class="text-label-sm text-on-surface-variant"><?= htmlspecialchars($roleLabel) ?></p>
            </div>
            <div class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold text-label-md">
                <?= htmlspecialchars($userInitial) ?>
            </div>
        </div>
    </header>

    <main class="app-main flex-1 p-margin-mobile md:p-margin-desktop space-y-lg">
        <?php if (!empty($success)): ?>
            <div class="bg-secondary-fixed/30 border border-secondary text-primary rounded-lg px-lg py-md text-body-sm">
                <?= htmlspecialchars((string) $success) ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="bg-error-container border border-error text-on-error-container rounded-lg px-lg py-md text-body-sm">
                <?= htmlspecialchars((string) $error) ?>
            </div>
        <?php endif; ?>
        <?= $content ?>
    </main>
</div>
</body>
</html>
