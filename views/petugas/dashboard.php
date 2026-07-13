<?php
use App\Core\App;
use App\Models\PengajuanKip;

$twBadge = static function (string $cls): string {
    return match ($cls) {
        'badge-warn' => 'inline-block px-sm py-1 bg-surface-container-high text-on-surface-variant rounded text-[10px] font-bold uppercase tracking-wider',
        'badge-danger' => 'inline-block px-sm py-1 bg-error-container text-on-error-container rounded text-[10px] font-bold uppercase tracking-wider',
        default => 'inline-block px-sm py-1 bg-primary text-on-primary rounded text-[10px] font-bold uppercase tracking-wider',
    };
};
?>

<div class="space-y-xs mb-lg">
    <h2 class="text-headline-md text-on-surface">Dashboard Petugas KIP</h2>
    <p class="text-body-md text-on-surface-variant">
        Ringkasan data seleksi penerima KIP Kuliah T.A. <?= date('Y') ?>/<?= date('Y') + 1 ?>
    </p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-lg">
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-xl">
        <p class="text-section-label text-outline uppercase mb-sm">Total Pendaftar</p>
        <p class="text-[40px] font-bold text-primary leading-none"><?= (int) $stats['total'] ?></p>
        <p class="text-body-sm text-on-surface-variant mt-sm">Tahun <?= date('Y') ?></p>
    </div>
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-xl">
        <p class="text-section-label text-outline uppercase mb-sm">Dikonfirmasi</p>
        <p class="text-[40px] font-bold text-primary leading-none"><?= (int) $stats['dikonfirmasi'] ?></p>
        <p class="text-body-sm text-on-surface-variant mt-sm">Berkas diverifikasi</p>
    </div>
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-xl">
        <p class="text-section-label text-outline uppercase mb-sm">Menunggu</p>
        <p class="text-[40px] font-bold text-secondary leading-none"><?= (int) $stats['menunggu'] ?></p>
        <p class="text-body-sm text-on-surface-variant mt-sm">Belum dikonfirmasi</p>
    </div>
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-xl">
        <p class="text-section-label text-outline uppercase mb-sm">Diterima KIP</p>
        <p class="text-[40px] font-bold text-primary leading-none"><?= (int) $stats['diterima'] ?></p>
        <p class="text-body-sm text-on-surface-variant mt-sm">Peringkat teratas</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-lg">
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
        <div class="px-lg py-md bg-surface-container-low border-b border-outline-variant flex items-center gap-sm">
            <span class="material-symbols-outlined text-primary text-[20px]">group</span>
            <h3 class="text-headline-sm text-primary">Pendaftar Terbaru</h3>
        </div>
        <?php if ($recent === []): ?>
            <p class="p-xl text-body-sm text-on-surface-variant">Belum ada pengajuan masuk.</p>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low/50">
                            <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Nama</th>
                            <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                    <?php foreach ($recent as $row): ?>
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="px-lg py-md text-label-md text-on-surface"><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                            <td class="px-lg py-md">
                                <span class="<?= $twBadge(PengajuanKip::statusBadgeClass($row['status'])) ?>">
                                    <?= htmlspecialchars(PengajuanKip::statusLabel($row['status'])) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
        <div class="px-lg py-md bg-surface-container-low border-b border-outline-variant flex items-center gap-sm">
            <span class="material-symbols-outlined text-primary text-[20px]">tune</span>
            <h3 class="text-headline-sm text-primary">Distribusi Bobot Kriteria</h3>
        </div>
        <div class="p-xl space-y-md">
            <?php foreach ($kriteria as $k): ?>
                <div>
                    <div class="flex justify-between gap-md mb-xs">
                        <span class="text-label-md text-on-surface">
                            <?= htmlspecialchars($k['kode']) ?> — <?= htmlspecialchars($k['nama']) ?>
                        </span>
                        <span class="text-label-md font-bold text-primary"><?= number_format((float) $k['bobot'], 0) ?>%</span>
                    </div>
                    <div class="h-2 bg-surface-container-high rounded-full overflow-hidden">
                        <div class="h-full bg-secondary rounded-full" style="width: <?= (float) $k['bobot'] ?>%"></div>
                    </div>
                </div>
            <?php endforeach; ?>
            <p class="text-body-sm text-on-surface-variant pt-sm">
                Total Bobot: <strong class="text-on-surface">100%</strong>
            </p>
        </div>
    </section>
</div>

<?php if ($ranking !== []): ?>
<section class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
    <div class="px-lg py-md bg-surface-container-low border-b border-outline-variant flex items-center gap-sm">
        <span class="material-symbols-outlined text-primary text-[20px]">leaderboard</span>
        <h3 class="text-headline-sm text-primary">Hasil Peringkat SAW — Pratinjau</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low/50">
                    <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Peringkat</th>
                    <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Nama</th>
                    <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Nilai SAW (V)</th>
                    <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Keterangan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
            <?php foreach ($ranking as $r): ?>
                <tr class="hover:bg-surface-container-low transition-colors">
                    <td class="px-lg py-md text-label-md text-on-surface"><?= (int) $r['ranking'] ?></td>
                    <td class="px-lg py-md text-label-md text-on-surface"><?= htmlspecialchars($r['nama_lengkap']) ?></td>
                    <td class="px-lg py-md text-label-md text-secondary font-bold"><?= number_format((float) $r['nilai_akhir'], 4) ?></td>
                    <td class="px-lg py-md">
                        <span class="inline-block px-sm py-1 bg-primary text-on-primary rounded text-[10px] font-bold uppercase tracking-wider">Diterima</span>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php endif; ?>
