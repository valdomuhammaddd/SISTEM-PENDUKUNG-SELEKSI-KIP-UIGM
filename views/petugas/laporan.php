<?php
use App\Core\App;
use App\Models\HasilSeleksi;
?>

<div class="page-header no-print">
    <h1>Laporan Seleksi KIP Kuliah</h1>
    <p>Ringkasan dan laporan hasil seleksi penerima KIP Kuliah T.A. <?= htmlspecialchars($meta['tahun_akademik']) ?></p>
</div>

<div class="laporan-actions no-print">
    <button type="button" class="btn btn-primary" onclick="window.print()">Cetak Laporan</button>
    <?php if ($ranking === []): ?>
        <a href="<?= htmlspecialchars(App::url('/petugas/hasil-penilaian')) ?>" class="btn btn-outline">Hitung SAW Dulu</a>
    <?php endif; ?>
</div>

<div class="stat-grid stat-grid-4 no-print">
    <div class="stat-card">
        <span class="card-label">Total Pendaftar</span>
        <div class="stat-value"><?= (int) $stats['total'] ?></div>
    </div>
    <div class="stat-card">
        <span class="card-label">Lolos Seleksi Awal</span>
        <div class="stat-value"><?= (int) $stats['lolos'] ?></div>
    </div>
    <div class="stat-card">
        <span class="card-label">Penerima KIP</span>
        <div class="stat-value"><?= (int) $stats['penerima'] ?></div>
    </div>
    <div class="stat-card">
        <span class="card-label">Tidak Diterima</span>
        <div class="stat-value"><?= (int) $stats['tidak'] ?></div>
    </div>
</div>

<div class="laporan-meta">
    <div class="meta-grid">
        <div><span class="meta-label">Institusi</span><?= htmlspecialchars($meta['institusi']) ?></div>
        <div><span class="meta-label">Tahun Akademik</span><?= htmlspecialchars($meta['tahun_akademik']) ?></div>
        <div><span class="meta-label">Periode Seleksi</span><span><?= htmlspecialchars($meta['periode_seleksi']) ?></span></div>
        <div><span class="meta-label">Metode Seleksi</span><?= htmlspecialchars($meta['metode_seleksi']) ?></div>
        <div><span class="meta-label">Jumlah Kriteria</span><?= htmlspecialchars($meta['jumlah_kriteria']) ?> Kriteria</div>
        <div><span class="meta-label">Tanggal Cetak</span><?= htmlspecialchars($meta['tanggal_cetak']) ?></div>
    </div>
</div>

<section class="table-panel print-section">
    <h3 class="panel-title">Hasil Peringkat Seleksi Lengkap</h3>

    <?php if ($ranking === []): ?>
        <p class="empty-text">Belum ada hasil perhitungan SAW. Silakan hitung di menu Hasil Penilaian.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Peringkat</th>
                        <th>Nama Camaba</th>
                        <th>NIM</th>
                        <th>Program Studi</th>
                        <th>Nilai SAW (V)</th>
                        <th>Keterangan</th>
                        <th class="no-print">Konfirmasi Bimawa</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($ranking as $row): ?>
                    <?php
                    $status = HasilSeleksi::statusLabel($row, $kuota);
                    $accepted = in_array($status, ['Diterima', 'Calon Penerima'], true);
                    ?>
                    <tr>
                        <td><?= (int) $row['ranking'] ?></td>
                        <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                        <td><?= htmlspecialchars($row['nim']) ?></td>
                        <td><?= htmlspecialchars($row['program_studi'] ?? '-') ?></td>
                        <td><?= number_format((float) $row['nilai_akhir'], 4) ?></td>
                        <td>
                            <span class="badge-status <?= $accepted ? 'badge-ok' : 'badge-warn' ?>">
                                <?= htmlspecialchars($status) ?>
                            </span>
                        </td>
                        <td class="no-print">
                            <span class="badge-status <?= $row['konfirmasi_bimawa'] ? 'badge-ok' : 'badge-warn' ?>">
                                <?= $row['konfirmasi_bimawa'] ? 'Dikonfirmasi' : 'Menunggu' ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="table-footnote">
            Penerima KIP Kuliah adalah <?= $kuota ?> camaba dengan nilai SAW tertinggi (Peringkat 1–<?= $kuota ?>).
        </p>
    <?php endif; ?>
</section>
