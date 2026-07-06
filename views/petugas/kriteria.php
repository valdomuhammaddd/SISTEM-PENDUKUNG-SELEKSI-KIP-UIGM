<?php use App\Core\App; ?>

<div class="page-header">
    <h1>Kriteria &amp; Bobot Penilaian</h1>
    <p>Kelola kriteria dan bobot yang digunakan dalam metode SAW</p>
</div>

<div class="info-box">
    <strong>Metode SAW (Simple Additive Weighting)</strong>
    <p>Setiap kriteria memiliki bobot yang menunjukkan tingkat kepentingan. Total bobot harus sama dengan <strong>100%</strong>. Tipe <em>Benefit</em> berarti nilai lebih tinggi lebih baik.</p>
</div>

<form method="POST" action="<?= htmlspecialchars(App::url('/petugas/kriteria')) ?>">
    <div class="table-panel" style="padding:0">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Kriteria</th>
                        <th>Bobot (%)</th>
                        <th>Tipe</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($kriteria as $i => $k): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($k['kode']) ?></td>
                        <td><?= htmlspecialchars($k['nama']) ?></td>
                        <td>
                            <div class="bobot-input-wrap">
                                <input class="form-input bobot-input" type="number" name="bobot[<?= (int) $k['id'] ?>]"
                                       value="<?= number_format((float) $k['bobot'], 0, '.', '') ?>"
                                       min="0" max="100" step="1" required>
                                <span>%</span>
                            </div>
                        </td>
                        <td><span class="badge-status badge-muted"><?= htmlspecialchars(ucfirst($k['tipe'])) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="text-align:right;font-weight:700">Total Bobot</td>
                        <td>
                            <strong><?= number_format($totalBobot, 0) ?>%</strong>
                            <span class="badge-status <?= $valid ? 'badge-ok' : 'badge-danger' ?>">
                                <?= $valid ? 'Valid' : 'Tidak Valid' ?>
                            </span>
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="form-footer-actions">
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </div>
</form>
