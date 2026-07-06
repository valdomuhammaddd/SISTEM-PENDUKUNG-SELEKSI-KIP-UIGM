<?php
use App\Core\App;
use App\Core\Session;

$role = Session::get('role', '');
$currentUrl = (string) ($_GET['url'] ?? '');

$navItems = match ($role) {
    'camaba' => [
        ['label' => 'Dashboard',      'url' => '/camaba/dashboard',  'active' => str_starts_with($currentUrl, 'camaba/dashboard')],
        ['label' => 'Form Pengajuan', 'url' => '/camaba/pengajuan',  'active' => str_starts_with($currentUrl, 'camaba/pengajuan')],
        ['label' => 'Cek Hasil',      'url' => '/camaba/hasil',      'active' => str_starts_with($currentUrl, 'camaba/hasil')],
    ],
    'petugas_kip' => [
        ['label' => 'Dashboard',       'url' => '/petugas/dashboard',    'active' => str_starts_with($currentUrl, 'petugas/dashboard')],
        ['label' => 'Pendaftaran',     'url' => '/petugas/pendaftaran',  'active' => str_starts_with($currentUrl, 'petugas/pendaftaran') || str_starts_with($currentUrl, 'petugas/detail')],
        ['label' => 'Kriteria & Bobot','url' => '/petugas/kriteria',     'active' => str_starts_with($currentUrl, 'petugas/kriteria')],
        ['label' => 'Hasil Penilaian', 'url' => '/petugas/hasil-penilaian', 'active' => str_starts_with($currentUrl, 'petugas/hasil-penilaian') || str_starts_with($currentUrl, 'petugas/hitung-saw') || str_starts_with($currentUrl, 'petugas/save-penilaian')],
        ['label' => 'Laporan',         'url' => '/petugas/laporan',      'active' => str_starts_with($currentUrl, 'petugas/laporan')],
    ],
    'bimawa' => [
        ['label' => 'Dashboard',     'url' => '/bimawa/dashboard',    'active' => str_starts_with($currentUrl, 'bimawa/dashboard')],
        ['label' => 'Hasil Seleksi', 'url' => '/bimawa/persetujuan',  'active' => str_starts_with($currentUrl, 'bimawa/persetujuan') || str_starts_with($currentUrl, 'bimawa/setujui')],
    ],
    default => [],
};

$roleLabel = match ($role) {
    'camaba'      => 'Camaba',
    'petugas_kip' => 'Petugas KIP',
    'bimawa'      => 'Bimawa',
    default       => 'User',
};
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Dashboard') ?> — SPK KIP Kuliah</title>
    <link rel="stylesheet" href="<?= htmlspecialchars(App::asset('assets/css/app.css')) ?>">
</head>
<body>
<div class="app-layout">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <h2>SPK KIP KULIAH</h2>
            <p><?= htmlspecialchars(App::config('institution')) ?></p>
        </div>

        <div class="sidebar-user">
            <div class="sidebar-user-avatar"><?= strtoupper(substr((string) Session::get('nama', 'U'), 0, 1)) ?></div>
            <div>
                <strong><?= htmlspecialchars($roleLabel) ?></strong>
                <span><?= htmlspecialchars((string) Session::get('nama')) ?> &bull; <?= htmlspecialchars((string) Session::get('username')) ?></span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <?php foreach ($navItems as $item): ?>
                <a href="<?= $item['url'] === '#' ? '#' : htmlspecialchars(App::url($item['url'])) ?>"
                   class="nav-item <?= $item['active'] ? 'active' : '' ?>">
                    <?= htmlspecialchars($item['label']) ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="sidebar-footer">
            <a href="<?= htmlspecialchars(App::url('/logout')) ?>" class="logout-link">Logout</a>
        </div>
    </aside>

    <main class="main-content">
        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?= htmlspecialchars((string) $success) ?></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="alert alert-error"><?= htmlspecialchars((string) $error) ?></div>
        <?php endif; ?>
        <?= $content ?>
    </main>
</div>
</body>
</html>
