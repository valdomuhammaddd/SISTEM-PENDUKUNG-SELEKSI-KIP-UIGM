<?php
use App\Core\App;
use App\Models\HasilSeleksi;

$pen = static fn(array $map, string $kode): string => (string) ($map[$kode]['nilai_konversi'] ?? '');
$inputCls = 'w-full px-md py-sm rounded-lg border border-outline-variant bg-white text-body-md input-focus-state transition-all';
?>

<div class="space-y-xs mb-lg">
    <h2 class="text-headline-md text-on-surface">Hasil Penilaian SAW</h2>
    <p class="text-body-md text-on-surface-variant">Perhitungan lengkap metode Simple Additive Weighting (SAW)</p>
</div>

<div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-xl">
    <div class="flex items-center gap-sm mb-md">
        <span class="material-symbols-outlined text-primary">functions</span>
        <h3 class="text-headline-sm text-on-surface">Rumus Metode SAW</h3>
    </div>
    <p class="text-body-md text-on-surface mb-xs">Normalisasi: <em>r<sub>ij</sub> = x<sub>ij</sub> / max(x<sub>ij</sub>)</em></p>
    <p class="text-body-md text-on-surface mb-xs">Nilai akhir: <em>V<sub>i</sub> = &Sigma; (w<sub>j</sub> &times; r<sub>ij</sub>)</em></p>
    <p class="text-body-sm text-on-surface-variant">
        w<sub>j</sub> = bobot kriteria (desimal), r<sub>ij</sub> = nilai normalisasi, V<sub>i</sub> = nilai preferensi akhir
    </p>
</div>

<?php if ($alternatif === []): ?>
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-2xl text-center max-w-xl">
        <span class="material-symbols-outlined text-outline text-5xl mb-md">inbox</span>
        <h2 class="text-headline-sm text-on-surface mb-sm">Belum Ada Data</h2>
        <p class="text-body-sm text-on-surface-variant mb-lg">Konfirmasi pengajuan camaba terlebih dahulu di menu Pendaftaran.</p>
        <a href="<?= htmlspecialchars(App::url('/petugas/pendaftaran')) ?>"
           class="inline-flex px-xl py-md border border-outline-variant rounded-lg text-label-md font-bold hover:bg-surface-container-high transition-colors">
            Ke Pendaftaran
        </a>
    </section>
<?php else: ?>

<form method="POST" action="<?= htmlspecialchars(App::url('/petugas/save-penilaian')) ?>">
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
        <div class="px-xl py-lg border-b border-outline-variant">
            <div class="flex items-center gap-sm mb-xs">
                <span class="material-symbols-outlined text-primary">edit_note</span>
                <h3 class="text-headline-sm text-on-surface">Input Nilai Petugas (C3 &amp; C4)</h3>
            </div>
            <p class="text-body-sm text-on-surface-variant">
                C1, C2, C5 diisi camaba. Lengkapi C3 (Wawancara) dan C4 (Tes Tertulis) sebelum hitung SAW.
            </p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low/50">
                        <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">No</th>
                        <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Nama</th>
                        <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">NIM</th>
                        <?php foreach ($kriteria as $k): ?>
                            <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">
                                <?= htmlspecialchars($k['kode']) ?>
                            </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                <?php foreach ($alternatif as $i => $alt): ?>
                    <?php $p = $penilaianMap[$alt['pengajuan_id']] ?? []; $pid = (int) $alt['pengajuan_id']; ?>
                    <tr class="hover:bg-surface-container-low transition-colors">
                        <td class="px-lg py-md text-body-sm text-on-surface"><?= $i + 1 ?></td>
                        <td class="px-lg py-md text-label-md text-on-surface"><?= htmlspecialchars($alt['nama_lengkap']) ?></td>
                        <td class="px-lg py-md text-body-sm text-on-surface-variant"><?= htmlspecialchars($alt['nim']) ?></td>
                        <?php foreach ($kriteria as $k): ?>
                            <?php $kode = $k['kode']; ?>
                            <td class="px-lg py-md">
                                <?php if (in_array($kode, ['C3', 'C4'], true)): ?>
                                    <select class="<?= $inputCls ?> min-w-[140px]" name="nilai[<?= $pid ?>][<?= $kode ?>]">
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
                                    <span class="text-label-md text-on-surface"><?= $pen($p, $kode) ?: '-' ?></span>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="px-xl py-lg border-t border-outline-variant">
            <button type="submit" class="px-xl py-md border border-outline-variant rounded-lg text-label-md font-bold hover:bg-surface-container-high transition-colors">
                Simpan Nilai Petugas
            </button>
        </div>
    </section>
</form>

<form method="POST" action="<?= htmlspecialchars(App::url('/petugas/hitung-saw')) ?>">
    <button type="submit"
            class="px-xl py-md bg-primary text-on-primary font-bold rounded-lg hover:bg-primary-container transition-colors"
            onclick="return confirm('Jalankan perhitungan SAW? Hasil sebelumnya akan diganti.')">
        Hitung SAW &amp; Simpan Ranking
    </button>
</form>

<?php if ($sawResult !== null): ?>
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
        <div class="px-xl py-lg border-b border-outline-variant flex items-center gap-sm">
            <span class="material-symbols-outlined text-primary">grid_on</span>
            <h3 class="text-headline-sm text-on-surface">Matriks Penilaian Alternatif (X<sub>ij</sub>)</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low/50">
                        <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Nama</th>
                        <?php foreach ($sawResult['kriteria'] as $k): ?>
                            <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">
                                <?= htmlspecialchars($k['kode']) ?>
                            </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                <?php foreach ($sawResult['hasil'] as $h): ?>
                    <tr class="hover:bg-surface-container-low transition-colors">
                        <td class="px-lg py-md text-label-md text-on-surface"><?= htmlspecialchars($h['nama_lengkap']) ?></td>
                        <?php foreach ($sawResult['kriteria'] as $k): ?>
                            <td class="px-lg py-md text-body-sm text-on-surface">
                                <?= number_format($h['matrix_x'][$k['kode']] ?? 0, 0) ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
        <div class="px-xl py-lg border-b border-outline-variant flex items-center gap-sm">
            <span class="material-symbols-outlined text-primary">table_chart</span>
            <h3 class="text-headline-sm text-on-surface">Matriks Normalisasi (R<sub>ij</sub>)</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low/50">
                        <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Nama</th>
                        <?php foreach ($sawResult['kriteria'] as $k): ?>
                            <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">
                                <?= htmlspecialchars($k['kode']) ?>
                            </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                <?php foreach ($sawResult['hasil'] as $h): ?>
                    <tr class="hover:bg-surface-container-low transition-colors">
                        <td class="px-lg py-md text-label-md text-on-surface"><?= htmlspecialchars($h['nama_lengkap']) ?></td>
                        <?php foreach ($sawResult['kriteria'] as $k): ?>
                            <td class="px-lg py-md text-body-sm text-on-surface">
                                <?= number_format($h['matrix_r'][$k['kode']] ?? 0, 4) ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
        <div class="px-xl py-lg border-b border-outline-variant flex items-center gap-sm">
            <span class="material-symbols-outlined text-primary">emoji_events</span>
            <h3 class="text-headline-sm text-on-surface">Nilai Akhir SAW (V<sub>i</sub>)</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low/50">
                        <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Peringkat</th>
                        <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Nama</th>
                        <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">No. Pengajuan</th>
                        <?php foreach ($sawResult['kriteria'] as $k): ?>
                            <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">
                                w&times;r<?= htmlspecialchars($k['kode']) ?>
                            </th>
                        <?php endforeach; ?>
                        <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Nilai Akhir (V<sub>i</sub>)</th>
                        <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                <?php foreach ($sawResult['hasil'] as $h): ?>
                    <?php
                    $kuota = $sawResult['kuota'];
                    $diterima = (int) $h['ranking'] <= $kuota;
                    ?>
                    <tr class="hover:bg-surface-container-low transition-colors">
                        <td class="px-lg py-md text-label-md text-on-surface"><?= (int) $h['ranking'] ?></td>
                        <td class="px-lg py-md text-label-md text-on-surface"><?= htmlspecialchars($h['nama_lengkap']) ?></td>
                        <td class="px-lg py-md text-body-sm text-on-surface-variant"><?= htmlspecialchars($h['no_pengajuan'] ?? '-') ?></td>
                        <?php foreach ($sawResult['kriteria'] as $k): ?>
                            <td class="px-lg py-md text-body-sm text-on-surface">
                                <?= number_format($h['weighted'][$k['kode']] ?? 0, 4) ?>
                            </td>
                        <?php endforeach; ?>
                        <td class="px-lg py-md text-label-md font-bold text-secondary">
                            <?= number_format($h['nilai_akhir'], 4) ?>
                        </td>
                        <td class="px-lg py-md">
                            <?php if ($diterima): ?>
                                <span class="inline-block px-sm py-1 bg-primary text-on-primary rounded text-[10px] font-bold uppercase tracking-wider">Calon Penerima</span>
                            <?php else: ?>
                                <span class="inline-block px-sm py-1 bg-surface-container-high text-on-surface-variant rounded text-[10px] font-bold uppercase tracking-wider">Tidak Diterima</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="px-xl py-md text-body-sm text-on-surface-variant border-t border-outline-variant">
            Kuota penerima KIP Kuliah: <strong class="text-on-surface"><?= (int) $sawResult['kuota'] ?> camaba</strong>
            (Peringkat 1–<?= (int) $sawResult['kuota'] ?>).
        </p>
    </section>
<?php endif; ?>

<?php endif; ?>
