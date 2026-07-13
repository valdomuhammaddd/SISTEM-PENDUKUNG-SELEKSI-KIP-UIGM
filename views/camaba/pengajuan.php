<?php
use App\Core\App;

$p = $profile;
$val = static fn(string $key, string $default = '') => htmlspecialchars((string) ($p[$key] ?? $default));
$sel = static fn(string $key, string $value) => (($p[$key] ?? '') === $value) ? 'selected' : '';
$pen = static fn(string $kode) => (string) ($penilaian[$kode]['nilai_konversi'] ?? '');
$inputCls = 'w-full px-md py-sm rounded-lg border border-outline-variant bg-white text-body-md input-focus-state transition-all';
$labelCls = 'text-label-md font-label-md text-on-surface-variant';
?>

<div class="space-y-xs mb-lg">
    <h2 class="text-headline-md text-on-surface">Form Pengajuan KIP Kuliah</h2>
    <p class="text-body-md text-on-surface-variant">
        Isi data dengan benar dan sesuai dokumen asli. Kriteria C3 (Wawancara) dan C4 (Tes Tertulis) akan diisi petugas.
    </p>
</div>

<?php if (!empty($error)): ?>
    <div class="bg-error-container border border-error text-on-error-container rounded-lg px-lg py-md text-body-sm">
        <?= htmlspecialchars((string) $error) ?>
    </div>
<?php endif; ?>

<?php if (!$editable): ?>
    <div class="bg-secondary-fixed/20 border-l-4 border-primary p-lg rounded-r-lg flex gap-md items-start">
        <span class="material-symbols-outlined text-primary mt-xs">info</span>
        <div class="space-y-xs">
            <p class="text-body-md text-on-surface">
                Pengajuan berstatus <strong><?= htmlspecialchars($pengajuan['status']) ?></strong> — form tidak dapat diubah.
            </p>
            <a href="<?= htmlspecialchars(App::url('/camaba/dashboard')) ?>" class="text-secondary text-label-md font-bold hover:underline">
                Kembali ke dashboard
            </a>
        </div>
    </div>
<?php endif; ?>

<form method="POST" action="<?= htmlspecialchars(App::url('/camaba/pengajuan')) ?>"
      enctype="multipart/form-data" class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-[0_4px_6px_-1px_rgb(0_0_0/0.05)]">

    <!-- A. DATA PRIBADI -->
    <section class="p-xl">
        <div class="flex items-center gap-sm mb-lg">
            <span class="material-symbols-outlined text-primary">person</span>
            <h3 class="text-headline-sm text-on-surface">A. Data Pribadi</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg">
            <div class="flex flex-col gap-xs md:col-span-2 lg:col-span-3">
                <label class="<?= $labelCls ?>">Nama Lengkap</label>
                <input class="<?= $inputCls ?>" type="text" name="nama_lengkap" placeholder="Sesuai KTP"
                       value="<?= $val('nama_lengkap') ?>" <?= $editable ? '' : 'readonly' ?>>
            </div>
            <div class="flex flex-col gap-xs">
                <label class="<?= $labelCls ?>">NIK</label>
                <input class="<?= $inputCls ?>" type="text" name="nik" maxlength="16" placeholder="16 digit"
                       value="<?= $val('nik') ?>" <?= $editable ? '' : 'readonly' ?>>
            </div>
            <div class="flex flex-col gap-xs">
                <label class="<?= $labelCls ?>">No. KK</label>
                <input class="<?= $inputCls ?>" type="text" name="no_kk" maxlength="16" placeholder="16 digit"
                       value="<?= $val('no_kk') ?>" <?= $editable ? '' : 'readonly' ?>>
            </div>
            <div class="flex flex-col gap-xs">
                <label class="<?= $labelCls ?>">Tempat Lahir</label>
                <input class="<?= $inputCls ?>" type="text" name="tempat_lahir" value="<?= $val('tempat_lahir') ?>"
                       <?= $editable ? '' : 'readonly' ?>>
            </div>
            <div class="flex flex-col gap-xs">
                <label class="<?= $labelCls ?>">Tanggal Lahir</label>
                <input class="<?= $inputCls ?>" type="date" name="tanggal_lahir" value="<?= $val('tanggal_lahir') ?>"
                       <?= $editable ? '' : 'readonly' ?>>
            </div>
            <div class="flex flex-col gap-xs">
                <label class="<?= $labelCls ?>">Jenis Kelamin</label>
                <select class="<?= $inputCls ?>" name="jenis_kelamin" <?= $editable ? '' : 'disabled' ?>>
                    <option value="">— Pilih —</option>
                    <option value="L" <?= $sel('jenis_kelamin', 'L') ?>>Laki-laki</option>
                    <option value="P" <?= $sel('jenis_kelamin', 'P') ?>>Perempuan</option>
                </select>
            </div>
            <div class="flex flex-col gap-xs">
                <label class="<?= $labelCls ?>">Agama</label>
                <input class="<?= $inputCls ?>" type="text" name="agama" value="<?= $val('agama') ?>"
                       <?= $editable ? '' : 'readonly' ?>>
            </div>
            <div class="flex flex-col gap-xs">
                <label class="<?= $labelCls ?>">No. HP</label>
                <input class="<?= $inputCls ?>" type="tel" name="no_hp" value="<?= $val('no_hp') ?>"
                       <?= $editable ? '' : 'readonly' ?>>
            </div>
            <div class="flex flex-col gap-xs">
                <label class="<?= $labelCls ?>">Email</label>
                <input class="<?= $inputCls ?>" type="email" name="email" value="<?= $val('email') ?>"
                       <?= $editable ? '' : 'readonly' ?>>
            </div>
            <div class="flex flex-col gap-xs md:col-span-2 lg:col-span-3">
                <label class="<?= $labelCls ?>">Alamat Lengkap</label>
                <textarea class="<?= $inputCls ?> min-h-[96px]" name="alamat" <?= $editable ? '' : 'readonly' ?>><?= $val('alamat') ?></textarea>
            </div>
        </div>
    </section>

    <div class="h-md bg-surface-container-low border-y border-outline-variant"></div>

    <!-- B. DATA AKADEMIK -->
    <section class="p-xl">
        <div class="flex items-center gap-sm mb-lg">
            <span class="material-symbols-outlined text-primary">school</span>
            <h3 class="text-headline-sm text-on-surface">B. Data Akademik</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-lg">
            <div class="flex flex-col gap-xs md:col-span-2">
                <label class="<?= $labelCls ?>">Asal SMA/SMK/MA</label>
                <input class="<?= $inputCls ?>" type="text" name="asal_sekolah" value="<?= $val('asal_sekolah') ?>"
                       <?= $editable ? '' : 'readonly' ?>>
            </div>
            <div class="flex flex-col gap-xs">
                <label class="<?= $labelCls ?>">NPSN Sekolah</label>
                <input class="<?= $inputCls ?>" type="text" name="npsn_sekolah" value="<?= $val('npsn_sekolah') ?>"
                       <?= $editable ? '' : 'readonly' ?>>
            </div>
            <div class="flex flex-col gap-xs">
                <label class="<?= $labelCls ?>">Tahun Lulus</label>
                <input class="<?= $inputCls ?>" type="number" name="tahun_lulus" value="<?= $val('tahun_lulus') ?>"
                       <?= $editable ? '' : 'readonly' ?>>
            </div>
            <div class="flex flex-col gap-xs">
                <label class="<?= $labelCls ?>">Jurusan / Program</label>
                <input class="<?= $inputCls ?>" type="text" name="jurusan" value="<?= $val('jurusan') ?>"
                       <?= $editable ? '' : 'readonly' ?>>
            </div>
            <div class="flex flex-col gap-xs">
                <label class="<?= $labelCls ?>">Program Studi Pilihan</label>
                <select class="<?= $inputCls ?>" name="program_studi" <?= $editable ? '' : 'disabled' ?>>
                    <option value="">— Pilih —</option>
                    <?php foreach ($programStudi as $prodi): ?>
                        <option value="<?= htmlspecialchars($prodi) ?>" <?= $sel('program_studi', $prodi) ?>>
                            <?= htmlspecialchars($prodi) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </section>

    <div class="h-md bg-surface-container-low border-y border-outline-variant"></div>

    <!-- C. KRITERIA PENILAIAN -->
    <section class="p-xl">
        <div class="flex items-center gap-sm mb-lg">
            <span class="material-symbols-outlined text-primary">assessment</span>
            <h3 class="text-headline-sm text-on-surface">C. Kriteria Penilaian</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-lg">
            <div class="flex flex-col gap-xs">
                <label class="<?= $labelCls ?>">C1 — Nilai Rata-rata Rapor / Ijazah</label>
                <select class="<?= $inputCls ?>" name="c1" <?= $editable ? '' : 'disabled' ?>>
                    <option value="">Pilih rentang nilai</option>
                    <?php foreach ($subC1 as $sub): ?>
                        <option value="<?= (int) $sub['nilai_konversi'] ?>"
                            <?= $pen('C1') === (string) $sub['nilai_konversi'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($sub['keterangan'] ?? 'Rating ' . $sub['rating']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="flex flex-col gap-xs">
                <label class="<?= $labelCls ?>">C2 — Tingkat Prestasi</label>
                <select class="<?= $inputCls ?>" name="c2" <?= $editable ? '' : 'disabled' ?>>
                    <option value="">Pilih tingkat prestasi</option>
                    <?php foreach ($subC2 as $sub): ?>
                        <option value="<?= (int) $sub['nilai_konversi'] ?>"
                            <?= $pen('C2') === (string) $sub['nilai_konversi'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($sub['keterangan'] ?? 'Rating ' . $sub['rating']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="flex flex-col gap-xs md:col-span-2">
                <label class="<?= $labelCls ?>">C5 — Kondisi Ekonomi Keluarga (Desil DTKS)</label>
                <select class="<?= $inputCls ?>" name="c5" <?= $editable ? '' : 'disabled' ?>>
                    <option value="">Pilih desil sesuai data DTKS / SKTM</option>
                    <?php foreach ($desilOptions as $opt): ?>
                        <option value="<?= (int) $opt['value'] ?>"
                            <?= $pen('C5') === (string) $opt['value'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($opt['label']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <ul class="mt-md p-md bg-surface-container-low border border-outline-variant rounded-lg text-body-sm text-on-surface-variant space-y-xs">
                    <li class="flex gap-md"><span class="font-bold text-on-surface min-w-[88px]">Desil 1</span> Sangat kurang mampu</li>
                    <li class="flex gap-md"><span class="font-bold text-on-surface min-w-[88px]">Desil 2–3</span> Kurang mampu</li>
                    <li class="flex gap-md"><span class="font-bold text-on-surface min-w-[88px]">Desil 4</span> Menengah bawah</li>
                    <li class="flex gap-md"><span class="font-bold text-on-surface min-w-[88px]">Desil 5–6</span> Menengah</li>
                    <li class="flex gap-md"><span class="font-bold text-on-surface min-w-[88px]">Desil 7–10</span> Mampu ke atas</li>
                </ul>
            </div>
            <div class="flex flex-col gap-xs md:col-span-2">
                <label class="<?= $labelCls ?>">Penghasilan Orang Tua per Bulan</label>
                <select class="<?= $inputCls ?>" name="penghasilan" <?= $editable ? '' : 'disabled' ?>>
                    <?php foreach ($penghasilanOpts as $valKey => $label): ?>
                        <option value="<?= htmlspecialchars($valKey) ?>"><?= htmlspecialchars($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <p class="text-body-sm text-on-surface-variant mt-lg">
            Kriteria C3 (Wawancara) dan C4 (Tes Tertulis) diisi oleh petugas KIP setelah verifikasi berkas.
        </p>
    </section>

    <div class="h-md bg-surface-container-low border-y border-outline-variant"></div>

    <!-- D. UPLOAD DOKUMEN -->
    <section class="p-xl">
        <div class="flex items-center gap-sm mb-lg">
            <span class="material-symbols-outlined text-primary">upload_file</span>
            <h3 class="text-headline-sm text-on-surface">D. Upload Berkas Dokumen</h3>
        </div>
        <div class="space-y-sm">
            <?php foreach ($docTypes as $i => $jenis): ?>
                <?php $doc = $dokumen[$jenis] ?? null; ?>
                <div class="flex items-center gap-md p-md border border-outline-variant rounded-lg bg-surface-container-low/50">
                    <span class="w-8 h-8 rounded-full bg-primary text-on-primary text-label-sm font-bold flex items-center justify-center shrink-0">
                        <?= $i + 1 ?>
                    </span>
                    <div class="flex-1 min-w-0">
                        <p class="text-label-md font-bold text-on-surface"><?= htmlspecialchars($docLabels[$jenis]) ?></p>
                        <?php if ($doc): ?>
                            <p class="text-label-sm text-on-surface-variant truncate">
                                <?= number_format((int) $doc['file_size'] / 1024, 0) ?> KB — <?= htmlspecialchars($doc['file_name']) ?>
                            </p>
                        <?php endif; ?>
                    </div>
                    <?php if ($editable): ?>
                        <label class="cursor-pointer px-md py-sm border border-outline-variant rounded-lg text-label-md font-bold text-on-surface hover:bg-surface-container-high transition-colors">
                            <?= $doc ? 'Ubah' : 'Upload' ?>
                            <input type="file" name="<?= htmlspecialchars($jenis) ?>" accept=".pdf,.jpg,.jpeg,.png" hidden>
                        </label>
                    <?php elseif ($doc): ?>
                        <span class="px-sm py-1 bg-surface-container-high text-on-surface-variant rounded text-[10px] font-bold uppercase tracking-wider">Terupload</span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="text-label-sm text-outline mt-md">Format: PDF, JPG, PNG. Maks. 2 MB per file.</p>
    </section>

    <?php if ($editable): ?>
        <div class="px-xl py-lg border-t border-outline-variant bg-surface-container-low flex flex-wrap justify-end gap-md">
            <button type="submit" name="action" value="draft"
                    class="px-xl py-md border border-outline-variant rounded-lg text-label-md font-bold text-on-surface hover:bg-surface-container-high transition-colors">
                Simpan Draft
            </button>
            <button type="submit" name="action" value="submit"
                    class="px-xl py-md bg-primary text-on-primary font-bold rounded-lg hover:bg-primary-container transition-colors inline-flex items-center gap-sm">
                Kirim Pengajuan
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </button>
        </div>
    <?php endif; ?>
</form>
