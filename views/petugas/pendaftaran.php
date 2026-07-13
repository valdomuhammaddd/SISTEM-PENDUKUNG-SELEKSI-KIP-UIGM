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
    <h2 class="text-headline-md text-on-surface">Manajemen Pendaftaran</h2>
    <p class="text-body-md text-on-surface-variant">Daftar pengajuan KIP Kuliah — verifikasi dan konfirmasi berkas</p>
</div>

<form method="GET" action="<?= htmlspecialchars(App::url('/petugas/pendaftaran')) ?>"
      class="bg-surface-container-lowest border border-outline-variant rounded-xl p-lg flex flex-wrap items-center gap-md">
    <div class="relative flex-1 min-w-[200px]">
        <span class="material-symbols-outlined absolute left-md top-1/2 -translate-y-1/2 text-outline text-[20px]">search</span>
        <input class="w-full pl-3xl pr-md py-sm rounded-lg border border-outline-variant bg-white text-body-md input-focus-state"
               type="search" name="q" placeholder="Cari nama / NIM..." value="<?= htmlspecialchars($search) ?>">
    </div>
    <button type="submit" class="px-xl py-md border border-outline-variant rounded-lg text-label-md font-bold hover:bg-surface-container-high transition-colors">
        Cari
    </button>
    <span class="text-label-sm text-on-surface-variant">Menampilkan <?= count($list) ?> data</span>
</form>

<section class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low/50">
                    <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">No</th>
                    <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Nama Camaba</th>
                    <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">NIM</th>
                    <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Program Studi</th>
                    <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Tgl. Daftar</th>
                    <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Status</th>
                    <th class="px-lg py-md text-section-label text-outline uppercase border-b border-outline-variant">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
            <?php if ($list === []): ?>
                <tr>
                    <td colspan="7" class="px-lg py-2xl text-center text-body-sm text-on-surface-variant">
                        Belum ada pengajuan yang masuk.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($list as $i => $row): ?>
                    <tr class="hover:bg-surface-container-low transition-colors">
                        <td class="px-lg py-md text-body-sm text-on-surface"><?= $i + 1 ?></td>
                        <td class="px-lg py-md text-label-md text-on-surface"><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                        <td class="px-lg py-md text-body-sm text-on-surface-variant"><?= htmlspecialchars($row['nim']) ?></td>
                        <td class="px-lg py-md text-body-sm text-on-surface-variant"><?= htmlspecialchars($row['program_studi'] ?? '-') ?></td>
                        <td class="px-lg py-md text-body-sm text-on-surface-variant">
                            <?= $row['tanggal_kirim'] ? date('d/m/Y', strtotime($row['tanggal_kirim'])) : '-' ?>
                        </td>
                        <td class="px-lg py-md">
                            <span class="<?= $twBadge(PengajuanKip::statusBadgeClass($row['status'])) ?>">
                                <?= htmlspecialchars(PengajuanKip::statusLabel($row['status'])) ?>
                            </span>
                        </td>
                        <td class="px-lg py-md">
                            <div class="flex flex-wrap items-center gap-sm">
                                <a href="<?= htmlspecialchars(App::url('/petugas/detail') . '&id=' . $row['id']) ?>"
                                   class="px-md py-sm border border-outline-variant rounded-lg text-label-sm font-bold hover:bg-surface-container-high transition-colors">
                                    Detail
                                </a>
                                <?php if ($row['status'] === 'menunggu'): ?>
                                    <form method="POST" action="<?= htmlspecialchars(App::url('/petugas/konfirmasi')) ?>" class="inline">
                                        <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                        <button type="submit" class="px-md py-sm bg-primary text-on-primary font-bold rounded-lg text-label-sm hover:bg-primary-container transition-colors">
                                            Konfirmasi
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
