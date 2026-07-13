<?php use App\Core\App; ?>

<div class="space-y-xs mb-lg">
    <h2 class="text-headline-md text-on-surface">Kriteria &amp; Bobot Penilaian</h2>
    <p class="text-body-md text-on-surface-variant">Kelola kriteria dan bobot yang digunakan dalam metode SAW</p>
</div>

<div class="bg-secondary-fixed/20 border-l-4 border-primary p-lg rounded-r-lg flex gap-md items-start">
    <span class="material-symbols-outlined text-primary mt-xs">info</span>
    <div>
        <p class="text-label-md font-bold text-primary mb-xs">Metode SAW (Simple Additive Weighting)</p>
        <p class="text-body-sm text-on-surface-variant">
            Setiap kriteria memiliki bobot yang menunjukkan tingkat kepentingan. Total bobot harus sama dengan
            <strong class="text-on-surface">100%</strong>. Tipe <em>Benefit</em> berarti nilai lebih tinggi lebih baik.
        </p>
    </div>
</div>

<form method="POST" action="<?= htmlspecialchars(App::url('/petugas/kriteria')) ?>" class="space-y-lg">
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low/50">
                        <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">No</th>
                        <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Kode</th>
                        <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Nama Kriteria</th>
                        <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Bobot (%)</th>
                        <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Tipe</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                <?php foreach ($kriteria as $i => $k): ?>
                    <tr class="hover:bg-surface-container-low transition-colors">
                        <td class="px-lg py-md text-body-sm text-on-surface"><?= $i + 1 ?></td>
                        <td class="px-lg py-md text-label-md font-bold text-primary"><?= htmlspecialchars($k['kode']) ?></td>
                        <td class="px-lg py-md text-body-sm text-on-surface"><?= htmlspecialchars($k['nama']) ?></td>
                        <td class="px-lg py-md">
                            <div class="flex items-center gap-sm max-w-[140px]">
                                <input class="w-full px-md py-sm rounded-lg border border-outline-variant bg-white text-body-md input-focus-state"
                                       type="number" name="bobot[<?= (int) $k['id'] ?>]"
                                       value="<?= number_format((float) $k['bobot'], 0, '.', '') ?>"
                                       min="0" max="100" step="1" required>
                                <span class="text-label-md text-on-surface-variant">%</span>
                            </div>
                        </td>
                        <td class="px-lg py-md">
                            <span class="inline-block px-sm py-1 bg-surface-container-high text-on-surface-variant rounded text-[10px] font-bold uppercase tracking-wider">
                                <?= htmlspecialchars(ucfirst($k['tipe'])) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="bg-surface-container-low">
                        <td colspan="3" class="px-lg py-md text-right text-label-md font-bold text-on-surface">Total Bobot</td>
                        <td class="px-lg py-md">
                            <strong class="text-label-md text-on-surface"><?= number_format($totalBobot, 0) ?>%</strong>
                            <?php if ($valid): ?>
                                <span class="ml-sm inline-block px-sm py-1 bg-primary text-on-primary rounded text-[10px] font-bold uppercase tracking-wider">Valid</span>
                            <?php else: ?>
                                <span class="ml-sm inline-block px-sm py-1 bg-error-container text-on-error-container rounded text-[10px] font-bold uppercase tracking-wider">Tidak Valid</span>
                            <?php endif; ?>
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>

    <div class="flex justify-end">
        <button type="submit" class="px-xl py-md bg-primary text-on-primary font-bold rounded-lg hover:bg-primary-container transition-colors">
            Simpan Perubahan
        </button>
    </div>
</form>
