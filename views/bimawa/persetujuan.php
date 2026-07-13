<?php
use App\Core\App;
use App\Models\HasilSeleksi;
?>

<div class="space-y-xs mb-lg">
    <h2 class="text-headline-md text-on-surface">Hasil Seleksi KIP Kuliah</h2>
    <p class="text-body-md text-on-surface-variant">Daftar peringkat akhir SAW — tinjau dan berikan konfirmasi</p>
</div>

<?php if ($ranking === []): ?>
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-2xl text-center max-w-xl">
        <span class="material-symbols-outlined text-outline text-5xl mb-md">inbox</span>
        <h2 class="text-headline-sm text-on-surface mb-sm">Hasil Belum Tersedia</h2>
        <p class="text-body-sm text-on-surface-variant mb-lg">Petugas KIP belum menjalankan perhitungan SAW.</p>
        <a href="<?= htmlspecialchars(App::url('/bimawa/dashboard')) ?>"
           class="inline-flex px-xl py-md border border-outline-variant rounded-lg text-label-md font-bold hover:bg-surface-container-high transition-colors">
            Kembali
        </a>
    </section>
<?php else: ?>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-lg">
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-xl">
        <p class="text-section-label text-outline uppercase mb-sm">Total Peserta</p>
        <p class="text-[40px] font-bold text-primary leading-none"><?= count($ranking) ?></p>
    </div>
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-xl">
        <p class="text-section-label text-outline uppercase mb-sm">Kuota Penerima KIP</p>
        <p class="text-[40px] font-bold text-secondary leading-none"><?= $kuota ?></p>
        <p class="text-body-sm text-on-surface-variant mt-sm">Camaba</p>
    </div>
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-xl">
        <p class="text-section-label text-outline uppercase mb-sm">Nilai SAW Tertinggi</p>
        <p class="text-headline-md font-bold text-primary leading-none mt-sm"><?= number_format($nilaiTertinggi, 4) ?></p>
    </div>
</div>

<section class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
    <div class="px-lg py-md bg-surface-container-low border-b border-outline-variant flex items-center gap-sm">
        <span class="material-symbols-outlined text-primary text-[20px]">leaderboard</span>
        <h3 class="text-headline-sm text-primary">Tabel Hasil Peringkat SAW</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low/50">
                    <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Peringkat</th>
                    <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Nama Camaba</th>
                    <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">NIM</th>
                    <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Program Studi</th>
                    <?php foreach ($kriteria as $k): ?>
                        <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">
                            <?= htmlspecialchars($k['kode']) ?>
                        </th>
                    <?php endforeach; ?>
                    <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Nilai SAW (V)</th>
                    <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Keterangan</th>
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
                    <?php foreach ($kriteria as $k): ?>
                        <td class="px-lg py-md text-body-sm text-on-surface">
                            <?= htmlspecialchars((string) ($row['nilai_kriteria'][$k['kode']] ?? '-')) ?>
                        </td>
                    <?php endforeach; ?>
                    <td class="px-lg py-md text-label-md font-bold text-secondary">
                        <?= number_format((float) $row['nilai_akhir'], 4) ?>
                    </td>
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
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="px-xl py-md text-body-sm text-on-surface-variant border-t border-outline-variant">
        Penerima KIP Kuliah adalah <?= $kuota ?> camaba dengan nilai SAW tertinggi (Peringkat 1–<?= $kuota ?>).
        Peringkat di atas kuota dinyatakan tidak diterima.
    </p>
</section>

<section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-xl flex flex-col lg:flex-row lg:items-center justify-between gap-lg">
    <div>
        <?php if ($sudahDisetujui): ?>
            <p class="text-section-label text-outline uppercase mb-sm">Status</p>
            <span class="inline-block px-sm py-1 bg-primary text-on-primary rounded text-[10px] font-bold uppercase tracking-wider">Sudah Disetujui</span>
        <?php elseif ($pending): ?>
            <p class="text-section-label text-outline uppercase mb-sm">Status</p>
            <span class="inline-block px-sm py-1 bg-surface-container-high text-on-surface-variant rounded text-[10px] font-bold uppercase tracking-wider">Menunggu Persetujuan</span>
        <?php endif; ?>
    </div>
    <div class="flex flex-wrap items-center gap-md">
        <?php if ($pending): ?>
            <form method="POST" action="<?= htmlspecialchars(App::url('/bimawa/setujui')) ?>"
                  onsubmit="return confirm('Setujui hasil seleksi KIP Kuliah? Status penerima akan difinalisasi.')">
                <button type="submit" class="px-xl py-md bg-primary text-on-primary font-bold rounded-lg hover:bg-primary-container transition-colors">
                    Setujui Hasil Seleksi
                </button>
            </form>
        <?php endif; ?>
        <a href="<?= htmlspecialchars(App::url('/bimawa/dashboard')) ?>"
           class="px-xl py-md border border-outline-variant rounded-lg text-label-md font-bold hover:bg-surface-container-high transition-colors">
            Kembali
        </a>
    </div>
</section>

<?php endif; ?>
