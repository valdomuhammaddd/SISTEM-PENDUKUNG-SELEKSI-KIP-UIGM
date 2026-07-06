<?php
use App\Core\App;
use App\Models\PengajuanKip;
?>

<div class="page-header">
    <h1>Dashboard Petugas KIP</h1>
    <p>Ringkasan data seleksi penerima KIP Kuliah T.A. <?= date('Y') ?>/<?= date('Y') + 1 ?></p>
</div>

<div class="stat-grid stat-grid-4">
    <div class="stat-card">
        <span class="card-label">Total Pendaftar</span>
        <div class="stat-value"><?= (int) $stats['total'] ?></div>
        <p class="stat-sub">Tahun <?= date('Y') ?></p>
    </div>
    <div class="stat-card">
        <span class="card-label">Dikonfirmasi</span>
        <div class="stat-value"><?= (int) $stats['dikonfirmasi'] ?></div>
        <p class="stat-sub">Berkas diverifikasi</p>
    </div>
    <div class="stat-card">
        <span class="card-label">Menunggu</span>
        <div class="stat-value"><?= (int) $stats['menunggu'] ?></div>
        <p class="stat-sub">Belum dikonfirmasi</p>
    </div>
    <div class="stat-card">
        <span class="card-label">Diterima KIP</span>
        <div class="stat-value"><?= (int) $stats['diterima'] ?></div>
        <p class="stat-sub">Peringkat teratas</p>
    </div>
</div>

<div class="dashboard-panels">
    <div class="panel-box">
        <h3 class="panel-title">Pendaftar Terbaru</h3>
        <?php if ($recent === []): ?>
            <p class="empty-text">Belum ada pengajuan masuk.</p>
        <?php else: ?>
            <table class="data-table data-table-compact">
                <thead><tr><th>Nama</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($recent as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                        <td>
                            <span class="badge-status <?= PengajuanKip::statusBadgeClass($row['status']) ?>">
                                <?= htmlspecialchars(PengajuanKip::statusLabel($row['status'])) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <div class="panel-box">
        <h3 class="panel-title">Distribusi Bobot Kriteria</h3>
        <?php foreach ($kriteria as $k): ?>
            <div class="bobot-row">
                <span class="bobot-label"><?= htmlspecialchars($k['kode']) ?> — <?= htmlspecialchars($k['nama']) ?></span>
                <div class="bobot-bar-wrap">
                    <div class="bobot-bar" style="width: <?= (float) $k['bobot'] ?>%"></div>
                </div>
                <span class="bobot-pct"><?= number_format((float) $k['bobot'], 0) ?>%</span>
            </div>
        <?php endforeach; ?>
        <p class="bobot-total">Total Bobot: <strong>100%</strong></p>
    </div>
</div>

<?php if ($ranking !== []): ?>
<div class="panel-box" style="margin-top:1.25rem">
    <h3 class="panel-title">Hasil Peringkat SAW — Pratinjau</h3>
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th>Peringkat</th><th>Nama</th><th>Nilai SAW (V)</th><th>Keterangan</th></tr></thead>
            <tbody>
            <?php foreach ($ranking as $r): ?>
                <tr>
                    <td><?= (int) $r['ranking'] ?></td>
                    <td><?= htmlspecialchars($r['nama_lengkap']) ?></td>
                    <td><?= number_format((float) $r['nilai_akhir'], 4) ?></td>
                    <td><span class="badge-status badge-ok">Diterima</span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
