<?php
use App\Core\App;
use App\Models\PengajuanKip;
?>

<div class="page-header">
    <h1>Manajemen Pendaftaran</h1>
    <p>Daftar pengajuan KIP Kuliah — verifikasi dan konfirmasi berkas</p>
</div>

        <form method="GET" action="<?= htmlspecialchars(App::url('/petugas/pendaftaran')) ?>" class="toolbar">
    <input class="form-input toolbar-search" type="search" name="q"
           placeholder="Cari nama / NIM..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit" class="btn btn-outline btn-sm">Cari</button>
    <span class="toolbar-meta">Menampilkan <?= count($list) ?> data</span>
</form>

<div class="table-panel" style="padding:0">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Camaba</th>
                    <th>NIM</th>
                    <th>Program Studi</th>
                    <th>Tgl. Daftar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($list === []): ?>
                <tr><td colspan="7" class="empty-cell">Belum ada pengajuan yang masuk.</td></tr>
            <?php else: ?>
                <?php foreach ($list as $i => $row): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                        <td><?= htmlspecialchars($row['nim']) ?></td>
                        <td><?= htmlspecialchars($row['program_studi'] ?? '-') ?></td>
                        <td><?= $row['tanggal_kirim'] ? date('d/m/Y', strtotime($row['tanggal_kirim'])) : '-' ?></td>
                        <td>
                            <span class="badge-status <?= PengajuanKip::statusBadgeClass($row['status']) ?>">
                                <?= htmlspecialchars(PengajuanKip::statusLabel($row['status'])) ?>
                            </span>
                        </td>
                        <td class="action-cell">
                            <a href="<?= htmlspecialchars(App::url('/petugas/detail') . '&id=' . $row['id']) ?>"
                               class="btn btn-outline btn-sm">Detail</a>
                            <?php if ($row['status'] === 'menunggu'): ?>
                                <form method="POST" action="<?= htmlspecialchars(App::url('/petugas/konfirmasi')) ?>" class="inline-form">
                                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                    <button type="submit" class="btn btn-primary btn-sm">Konfirmasi</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
