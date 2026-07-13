<?php use App\Core\App; ?>

<section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-xl flex justify-between items-center relative overflow-hidden">
    <div class="relative z-10">
        <h2 class="text-headline-md text-primary mb-xs">Dashboard Bimawa</h2>
        <p class="text-body-md text-on-surface-variant max-w-xl">
            Monitoring &amp; persetujuan akhir hasil seleksi KIP Kuliah T.A. <?= htmlspecialchars($tahun) ?>
        </p>
    </div>
    <div class="hidden lg:flex w-24 h-24 bg-primary/5 rounded-full items-center justify-center">
        <span class="material-symbols-outlined text-primary text-5xl" style="font-variation-settings:'FILL' 1;">verified_user</span>
    </div>
</section>

<?php if ($pending && $hasResult): ?>
<div class="bg-secondary-fixed/20 border-l-4 border-primary p-lg rounded-r-lg flex flex-col sm:flex-row sm:items-center justify-between gap-md">
    <div class="flex gap-md items-start">
        <span class="material-symbols-outlined text-primary mt-xs">notification_important</span>
        <div>
            <p class="text-section-label text-outline uppercase mb-xs">Menunggu Konfirmasi Anda</p>
            <p class="text-body-md text-on-surface">
                Hasil seleksi telah dihitung dengan metode SAW. Silakan tinjau dan berikan konfirmasi akhir.
            </p>
        </div>
    </div>
    <a href="<?= htmlspecialchars(App::url('/bimawa/persetujuan')) ?>"
       class="shrink-0 px-xl py-md bg-primary text-on-primary font-bold rounded-lg hover:bg-primary-container transition-colors text-center">
        Tinjau Sekarang
    </a>
</div>
<?php endif; ?>

<?php if (!$hasResult): ?>
<section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-2xl text-center max-w-xl">
    <span class="material-symbols-outlined text-outline text-5xl mb-md">hourglass_empty</span>
    <h2 class="text-headline-sm text-on-surface mb-sm">Hasil Belum Tersedia</h2>
    <p class="text-body-sm text-on-surface-variant">
        Petugas KIP belum menyelesaikan perhitungan SAW. Dashboard akan terisi setelah proses seleksi selesai.
    </p>
</section>
<?php else: ?>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-lg">
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-xl">
        <p class="text-section-label text-outline uppercase mb-sm">Total Peserta</p>
        <p class="text-[40px] font-bold text-primary leading-none"><?= (int) $stats['total'] ?></p>
        <p class="text-body-sm text-on-surface-variant mt-sm">T.A. <?= htmlspecialchars($tahun) ?></p>
    </div>
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-xl">
        <p class="text-section-label text-outline uppercase mb-sm">Penerima KIP</p>
        <p class="text-[40px] font-bold text-secondary leading-none"><?= (int) $stats['penerima'] ?></p>
        <p class="text-body-sm text-on-surface-variant mt-sm">Direkomendasikan sistem</p>
    </div>
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-xl">
        <p class="text-section-label text-outline uppercase mb-sm">Tidak Diterima</p>
        <p class="text-[40px] font-bold text-on-surface leading-none"><?= (int) $stats['tidak'] ?></p>
        <p class="text-body-sm text-on-surface-variant mt-sm">Di bawah kuota</p>
    </div>
</div>

<section class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
    <div class="px-lg py-md bg-surface-container-low border-b border-outline-variant flex items-center gap-sm">
        <span class="material-symbols-outlined text-primary text-[20px]">emoji_events</span>
        <h3 class="text-headline-sm text-primary">Calon Penerima KIP (Peringkat Teratas)</h3>
    </div>
    <?php if ($top3 === []): ?>
        <p class="p-xl text-body-sm text-on-surface-variant">Belum ada data peringkat.</p>
    <?php else: ?>
        <div class="divide-y divide-outline-variant">
            <?php foreach ($top3 as $row): ?>
                <div class="p-xl flex items-center gap-lg">
                    <div class="w-14 h-14 rounded-lg bg-primary text-on-primary flex items-center justify-center text-headline-sm font-bold shrink-0">
                        <?= (int) $row['ranking'] ?>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-label-md font-bold text-on-surface truncate"><?= htmlspecialchars($row['nama_lengkap']) ?></p>
                        <p class="text-body-sm text-on-surface-variant"><?= htmlspecialchars($row['program_studi'] ?? '-') ?></p>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="text-section-label text-outline uppercase">Nilai SAW</p>
                        <p class="text-headline-sm font-bold text-secondary"><?= number_format((float) $row['nilai_akhir'], 4) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php endif; ?>
