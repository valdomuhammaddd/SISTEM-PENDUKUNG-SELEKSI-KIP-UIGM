<?php
use App\Core\App;
use App\Models\HasilSeleksi;

$pen = static fn(array $map, string $kode): string => (string) ($map[$kode]['nilai_konversi'] ?? '');
?>

<div class="page-header">
    <h1>Hasil Penilaian SAW</h1>
    <p>Perhitungan lengkap metode Simple Additive Weighting (SAW)</p>
</div>

<div class="info-box formula-box">
    <strong>Rumus Metode SAW</strong>
    <p class="formula-text">Normalisasi: <em>r<sub>ij</sub> = x<sub>ij</sub> / max(x<sub>ij</sub>)</em></p>
    <p class="formula-text">Nilai akhir: <em>V<sub>i</sub> = &Sigma; (w<sub>j</sub> &times; r<sub>ij</sub>)</em></p>
    <p class="form-hint">w<sub>j</sub> = bobot kriteria (desimal), r<sub>ij</sub> = nilai normalisasi, V<sub>i</sub> = nilai preferensi akhir</p>
</div>

<?php if ($alternatif === []): ?>
    <div class="empty-state">
        <h2>Belum Ada Data</h2>
        <p>Konfirmasi pengajuan camaba terlebih dahulu di menu Pendaftaran.</p>
        <a href="<?= htmlspecialchars(App::url('/petugas/pendaftaran')) ?>" class="btn btn-outline">Ke Pendaftaran</a>
    </div>
<?php else: ?>

<form method="POST" action="<?= htmlspecialchars(App::url('/petugas/save-penilaian')) ?>">
    <section class="form-panel">
        <h3 class="panel-title">Input Nilai Petugas (C3 &amp; C4)</h3>
        <p class="form-hint" style="margin-bottom:1rem">C1, C2, C5 diisi camaba. Lengkapi C3 (Wawancara) dan C4 (Tes Tertulis) sebelum hitung SAW.</p>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>NIM</th>
                        <?php foreach ($kriteria as $k): ?>
                            <th><?= htmlspecialchars($k['kode']) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($alternatif as $i => $alt): ?>
                    <?php $p = $penilaianMap[$alt['pengajuan_id']] ?? []; $pid = (int) $alt['pengajuan_id']; ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($alt['nama_lengkap']) ?></td>
                        <td><?= htmlspecialchars($alt['nim']) ?></td>
                        <?php foreach ($kriteria as $k): ?>
                            <?php $kode = $k['kode']; ?>
                            <td>
                                <?php if (in_array($kode, ['C3', 'C4'], true)): ?>
                                    <select class="form-select form-select-sm" name="nilai[<?= $pid ?>][<?= $kode ?>]">
                                        <option value="">-</option>
                                        <?php
                                        $opts = $kode === 'C3' ? $subC3 : $subC4;
                                        foreach ($opts as $sub):
                                        ?>
                                            <option value="<?= (int) $sub['nilai_konversi'] ?>"
                                                <?= $pen($p, $kode) === (string) $sub['nilai_konversi'] ? 'selected' : '' ?>>
                                                <?= (int) $sub['nilai_konversi'] ?> — <?= htmlspecialchars($sub['keterangan'] ?? '') ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                <?php else: ?>
                                    <span class="nilai-readonly"><?= $pen($p, $kode) ?: '-' ?></span>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="form-footer-actions" style="justify-content:flex-start;margin-top:1rem">
            <button type="submit" class="btn btn-outline">Simpan Nilai Petugas</button>
        </div>
    </section>
</form>

<form method="POST" action="<?= htmlspecialchars(App::url('/petugas/hitung-saw')) ?>" class="hitung-form">
    <button type="submit" class="btn btn-primary"
            onclick="return confirm('Jalankan perhitungan SAW? Hasil sebelumnya akan diganti.')">
        Hitung SAW &amp; Simpan Ranking
    </button>
</form>

<?php if ($sawResult !== null): ?>
    <section class="form-panel" style="margin-top:1.25rem">
        <h3 class="panel-title">Matriks Penilaian Alternatif (X<sub>ij</sub>)</h3>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr><th>Nama</th><?php foreach ($sawResult['kriteria'] as $k): ?><th><?= htmlspecialchars($k['kode']) ?></th><?php endforeach; ?></tr>
                </thead>
                <tbody>
                <?php foreach ($sawResult['hasil'] as $h): ?>
                    <tr>
                        <td><?= htmlspecialchars($h['nama_lengkap']) ?></td>
                        <?php foreach ($sawResult['kriteria'] as $k): ?>
                            <td><?= number_format($h['matrix_x'][$k['kode']] ?? 0, 0) ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="form-panel">
        <h3 class="panel-title">Matriks Normalisasi (R<sub>ij</sub>)</h3>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr><th>Nama</th><?php foreach ($sawResult['kriteria'] as $k): ?><th><?= htmlspecialchars($k['kode']) ?></th><?php endforeach; ?></tr>
                </thead>
                <tbody>
                <?php foreach ($sawResult['hasil'] as $h): ?>
                    <tr>
                        <td><?= htmlspecialchars($h['nama_lengkap']) ?></td>
                        <?php foreach ($sawResult['kriteria'] as $k): ?>
                            <td><?= number_format($h['matrix_r'][$k['kode']] ?? 0, 4) ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="form-panel">
        <h3 class="panel-title">Nilai Akhir SAW (V<sub>i</sub>)</h3>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Peringkat</th>
                        <th>Nama</th>
                        <th>No. Pengajuan</th>
                        <?php foreach ($sawResult['kriteria'] as $k): ?>
                            <th>w&times;r<?= htmlspecialchars($k['kode']) ?></th>
                        <?php endforeach; ?>
                        <th>Nilai Akhir (V<sub>i</sub>)</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($sawResult['hasil'] as $h): ?>
                    <?php
                    $kuota = $sawResult['kuota'];
                    $diterima = (int) $h['ranking'] <= $kuota;
                    ?>
                    <tr>
                        <td><?= (int) $h['ranking'] ?></td>
                        <td><?= htmlspecialchars($h['nama_lengkap']) ?></td>
                        <td><?= htmlspecialchars($h['no_pengajuan'] ?? '-') ?></td>
                        <?php foreach ($sawResult['kriteria'] as $k): ?>
                            <td><?= number_format($h['weighted'][$k['kode']] ?? 0, 4) ?></td>
                        <?php endforeach; ?>
                        <td><strong><?= number_format($h['nilai_akhir'], 4) ?></strong></td>
                        <td>
                            <span class="badge-status <?= $diterima ? 'badge-ok' : 'badge-warn' ?>">
                                <?= $diterima ? 'Calon Penerima' : 'Tidak Diterima' ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="table-footnote">
            Kuota penerima KIP Kuliah: <strong><?= (int) $sawResult['kuota'] ?> camaba</strong> (Peringkat 1–<?= (int) $sawResult['kuota'] ?>).
        </p>
    </section>
<?php endif; ?>

<?php endif; ?>
