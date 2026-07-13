<?php
use App\Core\App;
use App\Models\PengajuanKip;

$status = $pengajuan['status'] ?? null;
$statusLabel = $status ? PengajuanKip::statusLabel($status) : 'Belum Mengajukan';
$noPengajuan = $pengajuan['no_pengajuan'] ?? '-';
$tglDaftar = !empty($pengajuan['tanggal_daftar']) ? date('d M Y', strtotime($pengajuan['tanggal_daftar'])) : '-';
$docLengkap = $docCount >= $docTotal;
?>

<section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-xl flex justify-between items-center relative overflow-hidden">
    <div class="relative z-10">
        <h2 class="text-headline-md text-primary mb-xs">Selamat Datang Kembali, <?= htmlspecialchars((string) $nama) ?>!</h2>
        <p class="text-body-md text-on-surface-variant max-w-xl">
            Pantau status pengajuan beasiswa KIP Kuliah Anda secara berkala. Pastikan semua berkas telah terverifikasi oleh tim seleksi.
        </p>
    </div>
    <div class="hidden lg:flex w-24 h-24 bg-primary/5 rounded-full items-center justify-center">
        <span class="material-symbols-outlined text-primary text-5xl" style="font-variation-settings:'FILL' 1;">school</span>
    </div>
</section>

<?php if ($pengajuan === null): ?>
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-xl">
        <p class="text-section-label text-outline uppercase mb-sm">Status Pengajuan KIP</p>
        <p class="text-body-md text-on-surface mb-lg">Anda belum mengajukan KIP Kuliah.</p>
        <a href="<?= htmlspecialchars(App::url('/camaba/pengajuan')) ?>" class="inline-flex items-center gap-sm px-xl py-md bg-primary text-on-primary font-bold rounded-lg hover:bg-primary-container transition-colors">
            Ajukan Sekarang
            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
        </a>
    </section>
<?php else: ?>
    <?php if (!empty($pengajuan['jadwal_tes'])): ?>
        <div class="bg-secondary-fixed/20 border-l-4 border-primary p-lg rounded-r-lg flex gap-md items-start">
            <span class="material-symbols-outlined text-primary mt-xs">info</span>
            <div class="space-y-xs">
                <p class="text-label-md font-bold text-primary">Informasi Penting</p>
                <p class="text-body-md text-on-surface">
                    Jadwal Tes Tertulis &amp; Wawancara Anda:
                    <span class="font-bold"><?= date('d M Y H:i', strtotime($pengajuan['jadwal_tes'])) ?></span>
                    di <span class="font-bold"><?= htmlspecialchars((string) ($pengajuan['lokasi_tes'] ?? '-')) ?></span>.
                </p>
            </div>
        </div>
    <?php endif; ?>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
        <div class="grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-outline-variant">
            <div class="p-xl">
                <p class="text-section-label text-outline uppercase mb-sm">Status Pengajuan</p>
                <?php if ($status === 'diterima' || ($hasil && (int) $hasil['ranking'] <= $kuota)): ?>
                    <p class="text-body-md text-primary font-semibold">Selamat Anda terpilih sebagai camaba penerima KIP tahun <?= date('Y') ?>.</p>
                <?php elseif ($status === 'ditolak'): ?>
                    <p class="text-body-md text-error">Pengajuan Anda ditolak. <?= htmlspecialchars($pengajuan['catatan_tolak'] ?? '') ?></p>
                <?php elseif ($status === 'menunggu'): ?>
                    <p class="text-body-md text-on-surface">Pengajuan sedang menunggu verifikasi petugas KIP.</p>
                <?php elseif ($status === 'dikonfirmasi'): ?>
                    <p class="text-body-md text-on-surface">Berkas telah dikonfirmasi. Menunggu proses seleksi SAW.</p>
                <?php else: ?>
                    <p class="text-body-md text-on-surface">Lengkapi form pengajuan dan kirim sebelum batas waktu.</p>
                <?php endif; ?>
                <div class="mt-lg flex gap-xl text-label-sm text-on-surface-variant">
                    <div><span class="block text-outline uppercase text-[10px] tracking-wide">No. Pengajuan</span><strong class="text-on-surface"><?= htmlspecialchars($noPengajuan) ?></strong></div>
                    <div><span class="block text-outline uppercase text-[10px] tracking-wide">Didaftarkan</span><strong class="text-on-surface"><?= htmlspecialchars($tglDaftar) ?></strong></div>
                </div>
            </div>
            <div class="p-xl">
                <p class="text-section-label text-outline uppercase mb-sm">Kelengkapan Berkas</p>
                <p class="text-[40px] font-bold text-primary leading-none"><?= (int) $docCount ?> / <?= (int) $docTotal ?></p>
                <p class="text-body-sm text-on-surface-variant mt-sm"><?= $docLengkap ? 'Semua dokumen telah diupload' : 'Lengkapi dokumen yang belum diupload' ?></p>
                <?php if (!$docLengkap && PengajuanKip::isEditable((string) $status)): ?>
                    <a href="<?= htmlspecialchars(App::url('/camaba/pengajuan')) ?>" class="inline-block mt-md text-secondary text-label-md font-bold hover:underline">Upload dokumen</a>
                <?php endif; ?>
            </div>
            <div class="p-xl bg-primary-container/5">
                <p class="text-section-label text-outline uppercase mb-sm">Status</p>
                <p class="text-headline-sm font-bold text-primary"><?= htmlspecialchars(strtoupper($statusLabel)) ?></p>
                <p class="text-body-sm text-on-surface-variant mt-sm">
                    <?php if ($hasil): ?>
                        Peringkat SAW: #<?= (int) $hasil['ranking'] ?> — Nilai: <?= number_format((float) $hasil['nilai_akhir'], 4) ?>
                    <?php else: ?>
                        Tahap verifikasi &amp; seleksi petugas
                    <?php endif; ?>
                </p>
                <?php if ($hasil): ?>
                    <a href="<?= htmlspecialchars(App::url('/camaba/hasil')) ?>" class="inline-block mt-md text-secondary text-label-md font-bold hover:underline">Lihat hasil lengkap</a>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
