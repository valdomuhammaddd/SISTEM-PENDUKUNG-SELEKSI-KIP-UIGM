<?php use App\Core\App; ?>

<div class="page-header">
    <h1>Dashboard Bimawa</h1>
    <p>Monitoring &amp; persetujuan akhir hasil seleksi KIP Kuliah T.A. <?= htmlspecialchars($tahun) ?></p>
</div>

<?php if ($pending && $hasResult): ?>
<div class="status-banner">
    <div class="status-banner-body">
        <span class="card-label">Menunggu Konfirmasi Anda</span>
        <p class="status-message">Hasil seleksi telah dihitung dengan metode SAW. Silakan tinjau dan berikan konfirmasi akhir.</p>
    </div>
    <div class="status-banner-meta">
        <a href="<?= htmlspecialchars(App::url('/bimawa/persetujuan')) ?>" class="btn btn-primary btn-sm">Tinjau Sekarang</a>
    </div>
</div>
<?php endif; ?>

<?php if (!$hasResult): ?>
<div class="empty-state">
    <h2>Hasil Belum Tersedia</h2>
    <p>Petugas KIP belum menyelesaikan perhitungan SAW. Dashboard akan terisi setelah proses seleksi selesai.</p>
</div>
<?php else: ?>

<div class="stat-grid stat-grid-3">
    <div class="stat-card">
        <span class="card-label">Total Peserta</span>
        <div class="stat-value"><?= (int) $stats['total'] ?></div>
        <p class="stat-sub">T.A. <?= htmlspecialchars($tahun) ?></p>
    </div>
    <div class="stat-card">
        <span class="card-label">Penerima KIP</span>
        <div class="stat-value"><?= (int) $stats['penerima'] ?></div>
        <p class="stat-sub">Direkomendasikan sistem</p>
    </div>
    <div class="stat-card">
        <span class="card-label">Tidak Diterima</span>
        <div class="stat-value"><?= (int) $stats['tidak'] ?></div>
        <p class="stat-sub">Di bawah kuota</p>
    </div>
</div>

<section class="form-panel" style="margin-top:1.25rem">
    <h3 class="panel-title">Calon Penerima KIP (Peringkat Teratas)</h3>
    <?php if ($top3 === []): ?>
        <p class="empty-text">Belum ada data peringkat.</p>
    <?php else: ?>
        <div class="rank-list">
            <?php foreach ($top3 as $row): ?>
                <div class="rank-list-item">
                    <div class="hasil-rank-box"><?= (int) $row['ranking'] ?></div>
                    <div class="rank-list-info">
                        <strong><?= htmlspecialchars($row['nama_lengkap']) ?></strong>
                        <span><?= htmlspecialchars($row['program_studi'] ?? '-') ?></span>
                    </div>
                    <div class="rank-list-score">
                        <span class="score-label">Nilai SAW</span>
                        <strong><?= number_format((float) $row['nilai_akhir'], 4) ?></strong>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php endif; ?>
