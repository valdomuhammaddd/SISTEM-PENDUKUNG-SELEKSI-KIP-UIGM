<?php
use App\Core\App;
use App\Models\PengajuanKip;

$d = $detail;
$canAct = $d['status'] === 'menunggu';
?>

<div class="page-header">
    <h1>Detail Pendaftaran — <?= htmlspecialchars($d['nama_lengkap']) ?></h1>
    <p>NIM: <?= htmlspecialchars($d['nim']) ?> | No. Pengajuan: <?= htmlspecialchars($d['no_pengajuan'] ?? '-') ?></p>
</div>

<div class="summary-bar">
    <div><span class="meta-label">Nama Lengkap</span><strong><?= htmlspecialchars($d['nama_lengkap']) ?></strong></div>
    <div><span class="meta-label">NIM</span><strong><?= htmlspecialchars($d['nim']) ?></strong></div>
    <div><span class="meta-label">Program Studi</span><strong><?= htmlspecialchars($d['program_studi'] ?? '-') ?></strong></div>
    <div><span class="meta-label">Tanggal Daftar</span><strong><?= $d['tanggal_kirim'] ? date('d/m/Y', strtotime($d['tanggal_kirim'])) : '-' ?></strong></div>
</div>

<section class="form-panel">
    <h3 class="panel-title">A. Data Pribadi</h3>
    <div class="detail-grid">
        <div><span class="meta-label">NIK</span><?= htmlspecialchars($d['nik']) ?></div>
        <div><span class="meta-label">No. KK</span><?= htmlspecialchars($d['no_kk'] ?? '-') ?></div>
        <div><span class="meta-label">Tempat, Tanggal Lahir</span><?= htmlspecialchars($d['tempat_lahir'] ?? '') ?>, <?= $d['tanggal_lahir'] ? date('d M Y', strtotime($d['tanggal_lahir'])) : '-' ?></div>
        <div><span class="meta-label">Jenis Kelamin</span><?= ($d['jenis_kelamin'] ?? '') === 'L' ? 'Laki-laki' : (($d['jenis_kelamin'] ?? '') === 'P' ? 'Perempuan' : '-') ?></div>
        <div><span class="meta-label">Agama</span><?= htmlspecialchars($d['agama'] ?? '-') ?></div>
        <div><span class="meta-label">No. HP</span><?= htmlspecialchars($d['no_hp'] ?? '-') ?></div>
        <div><span class="meta-label">Email</span><?= htmlspecialchars($d['email'] ?? '-') ?></div>
        <div class="detail-full"><span class="meta-label">Alamat</span><?= htmlspecialchars($d['alamat'] ?? '-') ?></div>
    </div>
</section>

<section class="form-panel">
    <h3 class="panel-title">B. Data Akademik</h3>
    <div class="detail-grid">
        <div><span class="meta-label">Asal Sekolah</span><?= htmlspecialchars($d['asal_sekolah'] ?? '-') ?></div>
        <div><span class="meta-label">NPSN</span><?= htmlspecialchars($d['npsn_sekolah'] ?? '-') ?></div>
        <div><span class="meta-label">Tahun Lulus</span><?= htmlspecialchars((string) ($d['tahun_lulus'] ?? '-')) ?></div>
        <div><span class="meta-label">Jurusan</span><?= htmlspecialchars($d['jurusan'] ?? '-') ?></div>
    </div>
</section>

<section class="form-panel">
    <h3 class="panel-title">C. Kriteria &amp; Bobot Penilaian</h3>
    <table class="data-table">
        <thead><tr><th>Kode</th><th>Kriteria</th><th>Bobot</th></tr></thead>
        <tbody>
        <?php foreach ($kriteria as $k): ?>
            <tr>
                <td><?= htmlspecialchars($k['kode']) ?></td>
                <td><?= htmlspecialchars($k['nama']) ?></td>
                <td><?= number_format((float) $k['bobot'], 0) ?>%</td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

<section class="form-panel">
    <h3 class="panel-title">D. Dokumen yang Diupload</h3>
    <div class="doc-list">
        <?php foreach ($docLabels as $jenis => $label): ?>
            <?php $doc = $dokumen[$jenis] ?? null; ?>
            <div class="doc-item">
                <span class="doc-check <?= $doc ? 'checked' : '' ?>"></span>
                <div class="doc-info"><strong><?= htmlspecialchars($label) ?></strong></div>
                <?php if ($doc): ?>
                    <a href="<?= htmlspecialchars(App::url('/petugas/dokumen') . '&id=' . $doc['id']) ?>"
                       target="_blank" class="btn btn-outline btn-sm">Lihat</a>
                <?php else: ?>
                    <span class="text-muted">Belum upload</span>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<div class="validasi-footer">
    <div>
        <span class="meta-label">Status saat ini</span>
        <span class="badge-status <?= PengajuanKip::statusBadgeClass($d['status']) ?>">
            <?= htmlspecialchars(PengajuanKip::statusLabel($d['status'])) ?>
        </span>
    </div>
    <div class="validasi-actions">
        <?php if ($canAct): ?>
            <form method="POST" action="<?= htmlspecialchars(App::url('/petugas/tolak')) ?>" class="tolak-form"
                  onsubmit="return confirm('Yakin tolak pengajuan ini?')">
                <input type="hidden" name="id" value="<?= (int) $d['id'] ?>">
                <input class="form-input" type="text" name="catatan_tolak" placeholder="Alasan penolakan" required>
                <button type="submit" class="btn btn-outline">Tolak Pengajuan</button>
            </form>
            <form method="POST" action="<?= htmlspecialchars(App::url('/petugas/konfirmasi')) ?>">
                <input type="hidden" name="id" value="<?= (int) $d['id'] ?>">
                <button type="submit" class="btn btn-primary">Konfirmasi Pengajuan</button>
            </form>
        <?php endif; ?>
        <a href="<?= htmlspecialchars(App::url('/petugas/pendaftaran')) ?>" class="btn btn-outline">Kembali</a>
    </div>
</div>
