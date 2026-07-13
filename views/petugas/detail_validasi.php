<?php
use App\Core\App;
use App\Models\PengajuanKip;

$d = $detail;
$canAct = $d['status'] === 'menunggu';
$inputCls = 'w-full px-md py-sm rounded-lg border border-outline-variant bg-white text-body-md input-focus-state transition-all';
$twBadge = static function (string $cls): string {
    return match ($cls) {
        'badge-warn' => 'inline-block px-sm py-1 bg-surface-container-high text-on-surface-variant rounded text-[10px] font-bold uppercase tracking-wider',
        'badge-danger' => 'inline-block px-sm py-1 bg-error-container text-on-error-container rounded text-[10px] font-bold uppercase tracking-wider',
        default => 'inline-block px-sm py-1 bg-primary text-on-primary rounded text-[10px] font-bold uppercase tracking-wider',
    };
};
?>

<div class="space-y-xs mb-lg">
    <h2 class="text-headline-md text-on-surface">Detail Pendaftaran — <?= htmlspecialchars($d['nama_lengkap']) ?></h2>
    <p class="text-body-md text-on-surface-variant">
        NIM: <?= htmlspecialchars($d['nim']) ?> | No. Pengajuan: <?= htmlspecialchars($d['no_pengajuan'] ?? '-') ?>
    </p>
</div>

<section class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-outline-variant">
        <div class="p-lg">
            <p class="text-section-label text-outline uppercase mb-xs">Nama Lengkap</p>
            <p class="text-label-md font-bold text-on-surface"><?= htmlspecialchars($d['nama_lengkap']) ?></p>
        </div>
        <div class="p-lg">
            <p class="text-section-label text-outline uppercase mb-xs">NIM</p>
            <p class="text-label-md font-bold text-on-surface"><?= htmlspecialchars($d['nim']) ?></p>
        </div>
        <div class="p-lg">
            <p class="text-section-label text-outline uppercase mb-xs">Program Studi</p>
            <p class="text-label-md font-bold text-on-surface"><?= htmlspecialchars($d['program_studi'] ?? '-') ?></p>
        </div>
        <div class="p-lg">
            <p class="text-section-label text-outline uppercase mb-xs">Tanggal Daftar</p>
            <p class="text-label-md font-bold text-on-surface">
                <?= $d['tanggal_kirim'] ? date('d/m/Y', strtotime($d['tanggal_kirim'])) : '-' ?>
            </p>
        </div>
    </div>
</section>

<section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-xl">
    <div class="flex items-center gap-sm mb-lg">
        <span class="material-symbols-outlined text-primary">person</span>
        <h3 class="text-headline-sm text-on-surface">A. Data Pribadi</h3>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-lg">
        <div>
            <p class="text-section-label text-outline uppercase mb-xs">NIK</p>
            <p class="text-body-md text-on-surface"><?= htmlspecialchars($d['nik']) ?></p>
        </div>
        <div>
            <p class="text-section-label text-outline uppercase mb-xs">No. KK</p>
            <p class="text-body-md text-on-surface"><?= htmlspecialchars($d['no_kk'] ?? '-') ?></p>
        </div>
        <div>
            <p class="text-section-label text-outline uppercase mb-xs">Tempat, Tanggal Lahir</p>
            <p class="text-body-md text-on-surface">
                <?= htmlspecialchars($d['tempat_lahir'] ?? '') ?>,
                <?= $d['tanggal_lahir'] ? date('d M Y', strtotime($d['tanggal_lahir'])) : '-' ?>
            </p>
        </div>
        <div>
            <p class="text-section-label text-outline uppercase mb-xs">Jenis Kelamin</p>
            <p class="text-body-md text-on-surface">
                <?= ($d['jenis_kelamin'] ?? '') === 'L' ? 'Laki-laki' : (($d['jenis_kelamin'] ?? '') === 'P' ? 'Perempuan' : '-') ?>
            </p>
        </div>
        <div>
            <p class="text-section-label text-outline uppercase mb-xs">Agama</p>
            <p class="text-body-md text-on-surface"><?= htmlspecialchars($d['agama'] ?? '-') ?></p>
        </div>
        <div>
            <p class="text-section-label text-outline uppercase mb-xs">No. HP</p>
            <p class="text-body-md text-on-surface"><?= htmlspecialchars($d['no_hp'] ?? '-') ?></p>
        </div>
        <div>
            <p class="text-section-label text-outline uppercase mb-xs">Email</p>
            <p class="text-body-md text-on-surface"><?= htmlspecialchars($d['email'] ?? '-') ?></p>
        </div>
        <div class="md:col-span-2">
            <p class="text-section-label text-outline uppercase mb-xs">Alamat</p>
            <p class="text-body-md text-on-surface"><?= htmlspecialchars($d['alamat'] ?? '-') ?></p>
        </div>
    </div>
</section>

<section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-xl">
    <div class="flex items-center gap-sm mb-lg">
        <span class="material-symbols-outlined text-primary">school</span>
        <h3 class="text-headline-sm text-on-surface">B. Data Akademik</h3>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-lg">
        <div>
            <p class="text-section-label text-outline uppercase mb-xs">Asal Sekolah</p>
            <p class="text-body-md text-on-surface"><?= htmlspecialchars($d['asal_sekolah'] ?? '-') ?></p>
        </div>
        <div>
            <p class="text-section-label text-outline uppercase mb-xs">NPSN</p>
            <p class="text-body-md text-on-surface"><?= htmlspecialchars($d['npsn_sekolah'] ?? '-') ?></p>
        </div>
        <div>
            <p class="text-section-label text-outline uppercase mb-xs">Tahun Lulus</p>
            <p class="text-body-md text-on-surface"><?= htmlspecialchars((string) ($d['tahun_lulus'] ?? '-')) ?></p>
        </div>
        <div>
            <p class="text-section-label text-outline uppercase mb-xs">Jurusan</p>
            <p class="text-body-md text-on-surface"><?= htmlspecialchars($d['jurusan'] ?? '-') ?></p>
        </div>
    </div>
</section>

<section class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
    <div class="px-xl py-lg border-b border-outline-variant flex items-center gap-sm">
        <span class="material-symbols-outlined text-primary">assessment</span>
        <h3 class="text-headline-sm text-on-surface">C. Kriteria &amp; Bobot Penilaian</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low/50">
                    <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Kode</th>
                    <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Kriteria</th>
                    <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Bobot</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
            <?php foreach ($kriteria as $k): ?>
                <tr class="hover:bg-surface-container-low transition-colors">
                    <td class="px-lg py-md text-label-md text-on-surface"><?= htmlspecialchars($k['kode']) ?></td>
                    <td class="px-lg py-md text-body-sm text-on-surface"><?= htmlspecialchars($k['nama']) ?></td>
                    <td class="px-lg py-md text-label-md font-bold text-primary"><?= number_format((float) $k['bobot'], 0) ?>%</td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-xl">
    <div class="flex items-center gap-sm mb-lg">
        <span class="material-symbols-outlined text-primary">folder_open</span>
        <h3 class="text-headline-sm text-on-surface">D. Dokumen yang Diupload</h3>
    </div>
    <div class="space-y-sm">
        <?php foreach ($docLabels as $jenis => $label): ?>
            <?php $doc = $dokumen[$jenis] ?? null; ?>
            <div class="flex items-center gap-md p-md border border-outline-variant rounded-lg bg-surface-container-low/50">
                <span class="material-symbols-outlined <?= $doc ? 'text-primary' : 'text-outline' ?>">
                    <?= $doc ? 'check_circle' : 'radio_button_unchecked' ?>
                </span>
                <div class="flex-1 min-w-0">
                    <p class="text-label-md font-bold text-on-surface"><?= htmlspecialchars($label) ?></p>
                </div>
                <?php if ($doc): ?>
                    <a href="<?= htmlspecialchars(App::url('/petugas/dokumen') . '&id=' . $doc['id']) ?>"
                       target="_blank"
                       class="px-md py-sm border border-outline-variant rounded-lg text-label-sm font-bold hover:bg-surface-container-high transition-colors">
                        Lihat
                    </a>
                <?php else: ?>
                    <span class="text-label-sm text-on-surface-variant">Belum upload</span>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php if ($d['status'] === 'dikonfirmasi'): ?>
<section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-xl">
    <div class="flex items-center gap-sm mb-lg">
        <span class="material-symbols-outlined text-primary">event</span>
        <h3 class="text-headline-sm text-on-surface">E. Jadwal Tes Tertulis &amp; Wawancara</h3>
    </div>
    <?php if (!empty($success)): ?>
        <div class="bg-secondary-fixed/30 border border-secondary text-primary rounded-lg px-lg py-md text-body-sm mb-lg">
            <?= htmlspecialchars((string) $success) ?>
        </div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div class="bg-error-container border border-error text-on-error-container rounded-lg px-lg py-md text-body-sm mb-lg">
            <?= htmlspecialchars((string) $error) ?>
        </div>
    <?php endif; ?>
    <form method="POST" action="<?= htmlspecialchars(App::url('/petugas/jadwal-tes')) ?>" class="space-y-lg">
        <input type="hidden" name="id" value="<?= (int) $d['id'] ?>">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-lg">
            <div class="flex flex-col gap-xs">
                <label class="text-label-md text-on-surface-variant" for="jadwal_tes">Tanggal &amp; Waktu</label>
                <input class="<?= $inputCls ?>" type="datetime-local" id="jadwal_tes" name="jadwal_tes" required
                       value="<?= !empty($d['jadwal_tes']) ? date('Y-m-d\TH:i', strtotime($d['jadwal_tes'])) : '' ?>">
            </div>
            <div class="flex flex-col gap-xs">
                <label class="text-label-md text-on-surface-variant" for="lokasi_tes">Lokasi</label>
                <input class="<?= $inputCls ?>" type="text" id="lokasi_tes" name="lokasi_tes" required
                       placeholder="Contoh: Aula UIGM Lt. 2"
                       value="<?= htmlspecialchars((string) ($d['lokasi_tes'] ?? '')) ?>">
            </div>
        </div>
        <button type="submit" class="px-xl py-md bg-primary text-on-primary font-bold rounded-lg hover:bg-primary-container transition-colors">
            Simpan Jadwal Tes
        </button>
    </form>
    <?php if (!empty($d['jadwal_tes'])): ?>
        <p class="text-body-sm text-on-surface-variant mt-lg">
            Terjadwal: <strong class="text-on-surface"><?= date('d M Y H:i', strtotime($d['jadwal_tes'])) ?></strong>
            di <strong class="text-on-surface"><?= htmlspecialchars((string) $d['lokasi_tes']) ?></strong>
        </p>
    <?php endif; ?>
</section>
<?php endif; ?>

<section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-xl flex flex-col lg:flex-row lg:items-center justify-between gap-lg">
    <div>
        <p class="text-section-label text-outline uppercase mb-sm">Status saat ini</p>
        <span class="<?= $twBadge(PengajuanKip::statusBadgeClass($d['status'])) ?>">
            <?= htmlspecialchars(PengajuanKip::statusLabel($d['status'])) ?>
        </span>
    </div>
    <div class="flex flex-wrap items-center gap-md">
        <?php if ($canAct): ?>
            <form method="POST" action="<?= htmlspecialchars(App::url('/petugas/tolak')) ?>"
                  class="flex flex-wrap items-center gap-sm"
                  onsubmit="return confirm('Yakin tolak pengajuan ini?')">
                <input type="hidden" name="id" value="<?= (int) $d['id'] ?>">
                <input class="<?= $inputCls ?> max-w-xs" type="text" name="catatan_tolak" placeholder="Alasan penolakan" required>
                <button type="submit" class="px-xl py-md border border-outline-variant rounded-lg text-label-md font-bold hover:bg-error-container/30 transition-colors">
                    Tolak Pengajuan
                </button>
            </form>
            <form method="POST" action="<?= htmlspecialchars(App::url('/petugas/konfirmasi')) ?>">
                <input type="hidden" name="id" value="<?= (int) $d['id'] ?>">
                <button type="submit" class="px-xl py-md bg-primary text-on-primary font-bold rounded-lg hover:bg-primary-container transition-colors">
                    Konfirmasi Pengajuan
                </button>
            </form>
        <?php endif; ?>
        <a href="<?= htmlspecialchars(App::url('/petugas/pendaftaran')) ?>"
           class="px-xl py-md border border-outline-variant rounded-lg text-label-md font-bold hover:bg-surface-container-high transition-colors">
            Kembali
        </a>
    </div>
</section>
