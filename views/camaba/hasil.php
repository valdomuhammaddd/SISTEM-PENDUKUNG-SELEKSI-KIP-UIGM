<?php
use App\Models\HasilSeleksi;

$hasResult = $hasilSaya !== null && count($ranking) > 0;
?>

<div class="page-header">
    <h1>Cek Hasil Pendaftaran</h1>
    <p>Hasil pemeringkatan seleksi KIP Kuliah T.A. <?= date('Y') ?>/<?= date('Y') + 1 ?></p>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-error"><?= htmlspecialchars((string) $error) ?></div>
<?php endif; ?>

<?php if (!$hasResult): ?>
    <div class="empty-state">
        <h2>Hasil Belum Tersedia</h2>
        <p>Perhitungan SAW belum dilakukan oleh petugas KIP. Silakan cek kembali setelah proses seleksi selesai.</p>
        <a href="<?= htmlspecialchars(\App\Core\App::url('/camaba/dashboard')) ?>" class="btn btn-outline">Kembali ke Dashboard</a>
    </div>
<?php else: ?>
    <?php
    $statusSaya = HasilSeleksi::statusLabel($hasilSaya, $kuota);
    $diterima = in_array($statusSaya, ['Diterima', 'Calon Penerima'], true);
    ?>

    <section class="hasil-saya-card">
        <span class="card-label">Hasil Seleksi Anda</span>
        <div class="hasil-saya-inner">
            <div class="hasil-rank-box"><?= (int) $hasilSaya['ranking'] ?></div>
            <div class="hasil-saya-info">
                <strong><?= htmlspecialchars($hasilSaya['nama_lengkap']) ?></strong>
                <span><?= htmlspecialchars($hasilSaya['program_studi'] ?? '-') ?></span>
            </div>
            <div class="hasil-saya-score">
                <span class="score-label">Nilai SAW</span>
                <strong class="score-value"><?= number_format((float) $hasilSaya['nilai_akhir'], 4) ?></strong>
                <span class="badge-status <?= $diterima ? 'badge-ok' : 'badge-warn' ?>">
                    <?= htmlspecialchars($statusSaya) ?>
                </span>
            </div>
        </div>
    </section>

    <section class="table-panel">
        <h3 class="panel-title">Pemeringkatan Seluruh Peserta</h3>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Peringkat</th>
                        <th>Nama Camaba</th>
                        <th>Program Studi</th>
                        <th>Nilai SAW (V)</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ranking as $row): ?>
                        <?php
                        $isMe = (int) $row['pengajuan_id'] === (int) ($hasilSaya['pengajuan_id'] ?? 0)
                            || $row['nim'] === \App\Core\Session::get('username');
                        $status = HasilSeleksi::statusLabel($row, $kuota);
                        $accepted = in_array($status, ['Diterima', 'Calon Penerima'], true);
                        ?>
                        <tr class="<?= $isMe ? 'row-highlight' : '' ?>">
                            <td><?= (int) $row['ranking'] ?></td>
                            <td>
                                <?= htmlspecialchars($row['nama_lengkap']) ?>
                                <?php if ($isMe): ?><span class="tag-anda">Anda</span><?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row['program_studi'] ?? '-') ?></td>
                            <td><?= number_format((float) $row['nilai_akhir'], 4) ?></td>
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
            Kuota penerima KIP Kuliah: <strong><?= $kuota ?> camaba</strong> (Peringkat 1–<?= $kuota ?>).
            Baris yang diarsir adalah posisi Anda.
        </p>
    </section>
<?php endif; ?>
