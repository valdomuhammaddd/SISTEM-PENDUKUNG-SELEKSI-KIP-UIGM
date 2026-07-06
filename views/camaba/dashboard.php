<?php
use App\Core\App;
use App\Models\HasilSeleksi;
use App\Models\PengajuanKip;

$status = $pengajuan['status'] ?? null;
$statusLabel = $status ? PengajuanKip::statusLabel($status) : 'Belum Mengajukan';
$noPengajuan = $pengajuan['no_pengajuan'] ?? '-';
$tglDaftar = !empty($pengajuan['tanggal_daftar'])
    ? date('d M Y', strtotime($pengajuan['tanggal_daftar']))
    : '-';
$docLengkap = $docCount >= $docTotal;
?>

<div class="page-header">
    <h1>Dashboard</h1>
    <p>Selamat datang, <?= htmlspecialchars((string) $nama) ?> — pantau status pengajuan KIP Kuliah Anda.</p>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-error"><?= htmlspecialchars((string) $error) ?></div>
<?php endif; ?>

<?php if ($pengajuan === null): ?>
    <div class="status-banner">
        <div class="status-banner-body">
            <span class="card-label">Status Pengajuan KIP</span>
            <p class="status-message">Anda belum mengajukan KIP Kuliah.</p>
        </div>
        <div class="status-banner-meta">
            <a href="<?= htmlspecialchars(App::url('/camaba/pengajuan')) ?>" class="btn btn-primary btn-sm">Ajukan Sekarang &rarr;</a>
        </div>
    </div>
<?php else: ?>
    <div class="status-banner">
        <div class="status-banner-body">
            <span class="card-label">Status Pengajuan KIP</span>
            <?php if ($status === 'diterima' || ($hasil && (int) $hasil['ranking'] <= $kuota)): ?>
                <p class="status-message highlight">Selamat Anda terpilih sebagai camaba penerima KIP tahun <?= date('Y') ?>.</p>
            <?php elseif ($status === 'ditolak'): ?>
                <p class="status-message">Pengajuan Anda ditolak. <?= htmlspecialchars($pengajuan['catatan_tolak'] ?? '') ?></p>
            <?php elseif ($status === 'menunggu'): ?>
                <p class="status-message">Pengajuan sedang menunggu verifikasi petugas KIP.</p>
            <?php elseif ($status === 'dikonfirmasi'): ?>
                <p class="status-message">Berkas telah dikonfirmasi. Menunggu proses seleksi SAW.</p>
            <?php else: ?>
                <p class="status-message">Lengkapi form pengajuan dan kirim sebelum batas waktu.</p>
            <?php endif; ?>
        </div>
        <div class="status-banner-meta">
            <div><span class="meta-label">No. Pengajuan</span><br><strong><?= htmlspecialchars($noPengajuan) ?></strong></div>
            <div><span class="meta-label">Didaftarkan</span><br><strong><?= htmlspecialchars($tglDaftar) ?></strong></div>
        </div>
    </div>

    <div class="stat-grid">
        <div class="stat-card">
            <span class="card-label">Kelengkapan Berkas</span>
            <div class="stat-value"><?= $docCount ?> / <?= $docTotal ?></div>
            <p class="stat-sub"><?= $docLengkap ? 'Semua dokumen telah diupload' : 'Lengkapi dokumen yang belum diupload' ?></p>
            <?php if (!$docLengkap && PengajuanKip::isEditable($status)): ?>
                <a href="<?= htmlspecialchars(App::url('/camaba/pengajuan')) ?>" class="link-sm">Upload dokumen &rarr;</a>
            <?php endif; ?>
        </div>

        <div class="stat-card">
            <span class="card-label">Status Pengajuan</span>
            <div class="stat-value"><?= htmlspecialchars(strtoupper($statusLabel)) ?></div>
            <p class="stat-sub">
                <?php if ($hasil): ?>
                    Peringkat SAW: #<?= (int) $hasil['ranking'] ?> — Nilai: <?= number_format((float) $hasil['nilai_akhir'], 4) ?>
                <?php else: ?>
                    Tahap verifikasi &amp; seleksi petugas
                <?php endif; ?>
            </p>
            <?php if ($hasil): ?>
                <a href="<?= htmlspecialchars(App::url('/camaba/hasil')) ?>" class="link-sm">Lihat hasil lengkap &rarr;</a>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>
