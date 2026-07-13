<?php
use App\Core\App;
use App\Core\Session;
use App\Models\HasilSeleksi;

$hasResult = $hasilSaya !== null && count($ranking) > 0;
?>

<div class="flex flex-col gap-xs mb-xl">
    <h2 class="text-headline-md text-on-surface">Hasil Seleksi Beasiswa</h2>
    <p class="text-body-md text-on-surface-variant">Berikut adalah hasil penilaian sistem pendukung keputusan untuk periode pendaftaran <?= date('Y') ?>/<?= date('Y') + 1 ?>.</p>
</div>

<?php if (!$hasResult): ?>
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-2xl text-center">
        <span class="material-symbols-outlined text-outline text-5xl mb-md">hourglass_empty</span>
        <h3 class="text-headline-sm text-primary mb-sm">Hasil Belum Tersedia</h3>
        <p class="text-body-md text-on-surface-variant mb-xl max-w-lg mx-auto">Perhitungan SAW belum dilakukan oleh petugas KIP. Silakan cek kembali setelah proses seleksi selesai.</p>
        <a href="<?= htmlspecialchars(App::url('/camaba/dashboard')) ?>" class="inline-flex px-xl py-md border border-outline-variant rounded-lg text-label-md hover:bg-surface-container-high">Kembali ke Dashboard</a>
    </section>
<?php else: ?>
    <?php
    $statusSaya = HasilSeleksi::statusLabel($hasilSaya, $kuota);
    $diterima = in_array($statusSaya, ['Diterima', 'Calon Penerima'], true);
    $total = count($ranking);
    ?>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
        <div class="grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-outline-variant">
            <div class="p-xl flex flex-col items-center justify-center text-center gap-xs">
                <span class="text-section-label text-outline uppercase">Peringkat Anda</span>
                <div class="flex items-baseline gap-xs">
                    <span class="text-[48px] font-bold text-primary"><?= (int) $hasilSaya['ranking'] ?></span>
                    <span class="text-label-md text-on-surface-variant">dari <?= $total ?></span>
                </div>
            </div>
            <div class="p-xl flex flex-col items-center justify-center text-center gap-xs">
                <span class="text-section-label text-outline uppercase">Nilai Akhir</span>
                <span class="text-[48px] font-bold text-secondary"><?= number_format((float) $hasilSaya['nilai_akhir'], 4) ?></span>
                <span class="text-label-sm text-outline">Metode SAW</span>
            </div>
            <div class="p-xl flex flex-col items-center justify-center text-center gap-md bg-primary-container/5">
                <span class="text-section-label text-outline uppercase">Status Akhir</span>
                <div class="px-xl py-md <?= $diterima ? 'bg-primary text-on-primary' : 'bg-surface-container-high text-on-surface' ?> rounded-full font-bold text-[20px] tracking-widest">
                    <?= htmlspecialchars(strtoupper($statusSaya)) ?>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden">
        <div class="px-lg py-md bg-surface-container-low border-b border-outline-variant">
            <h3 class="text-headline-sm text-primary">Daftar Peringkat Utama</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low text-label-sm text-on-surface-variant uppercase tracking-wide">
                        <th class="px-lg py-md">Peringkat</th>
                        <th class="px-lg py-md">Nama Camaba</th>
                        <th class="px-lg py-md">Program Studi</th>
                        <th class="px-lg py-md">Nilai SAW (V)</th>
                        <th class="px-lg py-md">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ranking as $row): ?>
                        <?php
                        $isMe = (int) $row['pengajuan_id'] === (int) ($hasilSaya['pengajuan_id'] ?? 0)
                            || $row['nim'] === Session::get('username');
                        $status = HasilSeleksi::statusLabel($row, $kuota);
                        $accepted = in_array($status, ['Diterima', 'Calon Penerima'], true);
                        ?>
                        <tr class="border-t border-outline-variant <?= $isMe ? 'bg-secondary-fixed/30' : 'hover:bg-surface-container-low' ?>">
                            <td class="px-lg py-md font-bold text-primary"><?= (int) $row['ranking'] ?></td>
                            <td class="px-lg py-md text-body-sm">
                                <?= htmlspecialchars($row['nama_lengkap']) ?>
                                <?php if ($isMe): ?><span class="ml-sm text-[10px] uppercase tracking-wide bg-primary text-on-primary px-sm py-xs rounded">Anda</span><?php endif; ?>
                            </td>
                            <td class="px-lg py-md text-body-sm text-on-surface-variant"><?= htmlspecialchars($row['program_studi'] ?? '-') ?></td>
                            <td class="px-lg py-md text-body-sm font-semibold"><?= number_format((float) $row['nilai_akhir'], 4) ?></td>
                            <td class="px-lg py-md">
                                <span class="inline-flex px-md py-xs rounded-full text-label-sm font-bold <?= $accepted ? 'bg-primary text-on-primary' : 'bg-surface-container-high text-on-surface-variant' ?>">
                                    <?= htmlspecialchars($status) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="px-lg py-md text-label-sm text-on-surface-variant border-t border-outline-variant">
            Kuota penerima KIP Kuliah: <strong><?= (int) $kuota ?> camaba</strong> (Peringkat 1–<?= (int) $kuota ?>).
        </p>
    </section>
<?php endif; ?>
