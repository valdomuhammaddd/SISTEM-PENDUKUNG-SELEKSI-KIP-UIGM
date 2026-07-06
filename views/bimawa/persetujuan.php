<?php
use App\Core\App;
use App\Models\HasilSeleksi;
?>

<div class="page-header">
    <h1>Hasil Seleksi KIP Kuliah</h1>
    <p>Daftar peringkat akhir SAW — tinjau dan berikan konfirmasi</p>
</div>

<?php if ($ranking === []): ?>
    <div class="empty-state">
        <h2>Hasil Belum Tersedia</h2>
        <p>Petugas KIP belum menjalankan perhitungan SAW.</p>
        <a href="<?= htmlspecialchars(App::url('/bimawa/dashboard')) ?>" class="btn btn-outline">Kembali</a>
    </div>
<?php else: ?>

<div class="stat-grid stat-grid-3">
    <div class="stat-card">
        <span class="card-label">Total Peserta</span>
        <div class="stat-value"><?= count($ranking) ?></div>
    </div>
    <div class="stat-card">
        <span class="card-label">Kuota Penerima KIP</span>
        <div class="stat-value"><?= $kuota ?></div>
        <p class="stat-sub">Camaba</p>
    </div>
    <div class="stat-card">
        <span class="card-label">Nilai SAW Tertinggi</span>
        <div class="stat-value" style="font-size:1.25rem"><?= number_format($nilaiTertinggi, 4) ?></div>
    </div>
</div>

<section class="table-panel">
    <h3 class="panel-title">Tabel Hasil Peringkat SAW</h3>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Peringkat</th>
                    <th>Nama Camaba</th>
                    <th>NIM</th>
                    <th>Program Studi</th>
                    <?php foreach ($kriteria as $k): ?>
                        <th><?= htmlspecialchars($k['kode']) ?></th>
                    <?php endforeach; ?>
                    <th>Nilai SAW (V)</th>
                    <th>Keterangan</th>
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
                    <?php foreach ($kriteria as $k): ?>
                        <td><?= htmlspecialchars((string) ($row['nilai_kriteria'][$k['kode']] ?? '-')) ?></td>
                    <?php endforeach; ?>
                    <td><strong><?= number_format((float) $row['nilai_akhir'], 4) ?></strong></td>
                    <td>
                        <span class="badge-status <?= $accepted ? 'badge-ok' : 'badge-warn' ?>">
                            <?= htmlspecialchars($status) ?>
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="table-footnote">
        Penerima KIP Kuliah adalah <?= $kuota ?> camaba dengan nilai SAW tertinggi (Peringkat 1–<?= $kuota ?>).
        Peringkat di atas kuota dinyatakan tidak diterima.
    </p>
</section>

<div class="validasi-footer">
    <div>
        <?php if ($sudahDisetujui): ?>
            <span class="meta-label">Status</span>
            <span class="badge-status badge-ok">Sudah Disetujui</span>
        <?php elseif ($pending): ?>
            <span class="meta-label">Status</span>
            <span class="badge-status badge-warn">Menunggu Persetujuan</span>
        <?php endif; ?>
    </div>
    <div class="validasi-actions">
        <?php if ($pending): ?>
            <form method="POST" action="<?= htmlspecialchars(App::url('/bimawa/setujui')) ?>"
                  onsubmit="return confirm('Setujui hasil seleksi KIP Kuliah? Status penerima akan difinalisasi.')">
                <button type="submit" class="btn btn-primary">Setujui Hasil Seleksi</button>
            </form>
        <?php endif; ?>
        <a href="<?= htmlspecialchars(App::url('/bimawa/dashboard')) ?>" class="btn btn-outline">Kembali</a>
    </div>
</div>

<?php endif; ?>
