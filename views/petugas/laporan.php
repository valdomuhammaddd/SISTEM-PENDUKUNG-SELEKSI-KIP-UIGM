<?php
use App\Core\App;
use App\Models\HasilSeleksi;
?>

<div class="space-y-xs mb-lg no-print">
    <h2 class="text-headline-md text-on-surface">Laporan Seleksi KIP Kuliah</h2>
    <p class="text-body-md text-on-surface-variant">
        Ringkasan dan laporan hasil seleksi penerima KIP Kuliah T.A. <?= htmlspecialchars($meta['tahun_akademik']) ?>
    </p>
</div>

<div class="flex flex-wrap gap-md no-print mb-lg">
    <button type="button" onclick="window.print()"
            class="no-print px-xl py-md bg-primary text-on-primary font-bold rounded-lg hover:bg-primary-container transition-colors inline-flex items-center gap-sm">
        <span class="material-symbols-outlined text-[18px]">print</span>
        Cetak Laporan
    </button>
    <?php if ($ranking === []): ?>
        <a href="<?= htmlspecialchars(App::url('/petugas/hasil-penilaian')) ?>"
           class="px-xl py-md border border-outline-variant rounded-lg text-label-md font-bold hover:bg-surface-container-high transition-colors">
            Hitung SAW Dulu
        </a>
    <?php endif; ?>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-lg no-print">
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-xl">
        <p class="text-section-label text-outline uppercase mb-sm">Total Pendaftar</p>
        <p class="text-[40px] font-bold text-primary leading-none"><?= (int) $stats['total'] ?></p>
    </div>
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-xl">
        <p class="text-section-label text-outline uppercase mb-sm">Lolos Seleksi Awal</p>
        <p class="text-[40px] font-bold text-primary leading-none"><?= (int) $stats['lolos'] ?></p>
    </div>
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-xl">
        <p class="text-section-label text-outline uppercase mb-sm">Penerima KIP</p>
        <p class="text-[40px] font-bold text-secondary leading-none"><?= (int) $stats['penerima'] ?></p>
    </div>
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-xl">
        <p class="text-section-label text-outline uppercase mb-sm">Tidak Diterima</p>
        <p class="text-[40px] font-bold text-on-surface leading-none"><?= (int) $stats['tidak'] ?></p>
    </div>
</div>

<!-- Print letterhead -->
<div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-xl print:border-0 print:rounded-none">
    <div class="flex items-center gap-md pb-lg mb-lg border-b border-outline-variant">
        <img src="<?= htmlspecialchars(App::asset('asset/logo_uigm.png')) ?>" alt="UIGM Logo" class="h-10 w-auto object-contain print-logo">
        <div>
            <p class="text-headline-sm font-bold text-primary">Universitas Indo Global Mandiri</p>
            <p class="text-body-sm text-on-surface-variant">Laporan Hasil Seleksi KIP Kuliah</p>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-lg mb-xl">
        <div>
            <p class="text-section-label text-outline uppercase mb-xs">Institusi</p>
            <p class="text-body-md text-on-surface"><?= htmlspecialchars($meta['institusi']) ?></p>
        </div>
        <div>
            <p class="text-section-label text-outline uppercase mb-xs">Tahun Akademik</p>
            <p class="text-body-md text-on-surface"><?= htmlspecialchars($meta['tahun_akademik']) ?></p>
        </div>
        <div>
            <p class="text-section-label text-outline uppercase mb-xs">Periode Seleksi</p>
            <p class="text-body-md text-on-surface"><?= htmlspecialchars($meta['periode_seleksi']) ?></p>
        </div>
        <div>
            <p class="text-section-label text-outline uppercase mb-xs">Metode Seleksi</p>
            <p class="text-body-md text-on-surface"><?= htmlspecialchars($meta['metode_seleksi']) ?></p>
        </div>
        <div>
            <p class="text-section-label text-outline uppercase mb-xs">Jumlah Kriteria</p>
            <p class="text-body-md text-on-surface"><?= htmlspecialchars($meta['jumlah_kriteria']) ?> Kriteria</p>
        </div>
        <div>
            <p class="text-section-label text-outline uppercase mb-xs">Tanggal Cetak</p>
            <p class="text-body-md text-on-surface"><?= htmlspecialchars($meta['tanggal_cetak']) ?></p>
        </div>
    </div>

    <h3 class="text-headline-sm text-primary mb-md">Hasil Peringkat Seleksi Lengkap</h3>

    <?php if ($ranking === []): ?>
        <p class="text-body-sm text-on-surface-variant">
            Belum ada hasil perhitungan SAW. Silakan hitung di menu Hasil Penilaian.
        </p>
    <?php else: ?>
        <div class="overflow-x-auto border border-outline-variant rounded-xl">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low/50">
                        <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Peringkat</th>
                        <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Nama Camaba</th>
                        <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">NIM</th>
                        <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Program Studi</th>
                        <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Nilai SAW (V)</th>
                        <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Keterangan</th>
                        <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant no-print">Konfirmasi Bimawa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                <?php foreach ($ranking as $row): ?>
                    <?php
                    $status = HasilSeleksi::statusLabel($row, $kuota);
                    $accepted = in_array($status, ['Diterima', 'Calon Penerima'], true);
                    ?>
                    <tr class="hover:bg-surface-container-low transition-colors">
                        <td class="px-lg py-md text-label-md text-on-surface"><?= (int) $row['ranking'] ?></td>
                        <td class="px-lg py-md text-label-md text-on-surface"><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                        <td class="px-lg py-md text-body-sm text-on-surface-variant"><?= htmlspecialchars($row['nim']) ?></td>
                        <td class="px-lg py-md text-body-sm text-on-surface-variant"><?= htmlspecialchars($row['program_studi'] ?? '-') ?></td>
                        <td class="px-lg py-md text-label-md font-bold text-secondary"><?= number_format((float) $row['nilai_akhir'], 4) ?></td>
                        <td class="px-lg py-md">
                            <?php if ($accepted): ?>
                                <span class="inline-block px-sm py-1 bg-primary text-on-primary rounded text-[10px] font-bold uppercase tracking-wider">
                                    <?= htmlspecialchars($status) ?>
                                </span>
                            <?php else: ?>
                                <span class="inline-block px-sm py-1 bg-surface-container-high text-on-surface-variant rounded text-[10px] font-bold uppercase tracking-wider">
                                    <?= htmlspecialchars($status) ?>
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-lg py-md no-print">
                            <?php if ($row['konfirmasi_bimawa']): ?>
                                <span class="inline-block px-sm py-1 bg-primary text-on-primary rounded text-[10px] font-bold uppercase tracking-wider">Dikonfirmasi</span>
                            <?php else: ?>
                                <span class="inline-block px-sm py-1 bg-surface-container-high text-on-surface-variant rounded text-[10px] font-bold uppercase tracking-wider">Menunggu</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="text-body-sm text-on-surface-variant mt-md">
            Penerima KIP Kuliah adalah <?= $kuota ?> camaba dengan nilai SAW tertinggi (Peringkat 1–<?= $kuota ?>).
        </p>
    <?php endif; ?>
</div>
