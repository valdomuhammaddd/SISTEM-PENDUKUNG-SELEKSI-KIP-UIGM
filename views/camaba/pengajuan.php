<?php
use App\Core\App;

$p = $profile;
$val = static fn(string $key, string $default = '') => htmlspecialchars((string) ($p[$key] ?? $default));
$sel = static fn(string $key, string $value) => (($p[$key] ?? '') === $value) ? 'selected' : '';
$pen = static fn(string $kode) => (string) ($penilaian[$kode]['nilai_konversi'] ?? '');
?>

<div class="page-header">
    <h1>Form Pengajuan KIP Kuliah</h1>
    <p>Isi data dengan benar dan sesuai dokumen asli. Kriteria C3 (Wawancara) dan C4 (Tes Tertulis) akan diisi petugas.</p>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-error"><?= htmlspecialchars((string) $error) ?></div>
<?php endif; ?>

<?php if (!$editable): ?>
    <div class="alert alert-info">
        Pengajuan berstatus <strong><?= htmlspecialchars($pengajuan['status']) ?></strong> — form tidak dapat diubah.
        <a href="<?= htmlspecialchars(App::url('/camaba/dashboard')) ?>">Kembali ke dashboard</a>
    </div>
<?php endif; ?>

<form method="POST" action="<?= htmlspecialchars(App::url('/camaba/pengajuan')) ?>"
      enctype="multipart/form-data" class="form-pengajuan">

    <!-- A. DATA PRIBADI -->
    <section class="form-panel">
        <h3 class="panel-title">A. Data Pribadi</h3>
        <div class="form-group">
            <label class="form-label">Nama Lengkap</label>
            <input class="form-input" type="text" name="nama_lengkap" placeholder="Sesuai KTP"
                   value="<?= $val('nama_lengkap') ?>" <?= $editable ? '' : 'readonly' ?>>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">NIK</label>
                <input class="form-input" type="text" name="nik" maxlength="16" placeholder="16 digit"
                       value="<?= $val('nik') ?>" <?= $editable ? '' : 'readonly' ?>>
            </div>
            <div class="form-group">
                <label class="form-label">No. KK</label>
                <input class="form-input" type="text" name="no_kk" maxlength="16" placeholder="16 digit"
                       value="<?= $val('no_kk') ?>" <?= $editable ? '' : 'readonly' ?>>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Tempat Lahir</label>
                <input class="form-input" type="text" name="tempat_lahir" value="<?= $val('tempat_lahir') ?>"
                       <?= $editable ? '' : 'readonly' ?>>
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal Lahir</label>
                <input class="form-input" type="date" name="tanggal_lahir" value="<?= $val('tanggal_lahir') ?>"
                       <?= $editable ? '' : 'readonly' ?>>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Jenis Kelamin</label>
                <select class="form-select" name="jenis_kelamin" <?= $editable ? '' : 'disabled' ?>>
                    <option value="">— Pilih —</option>
                    <option value="L" <?= $sel('jenis_kelamin', 'L') ?>>Laki-laki</option>
                    <option value="P" <?= $sel('jenis_kelamin', 'P') ?>>Perempuan</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Agama</label>
                <input class="form-input" type="text" name="agama" value="<?= $val('agama') ?>"
                       <?= $editable ? '' : 'readonly' ?>>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">No. HP</label>
                <input class="form-input" type="tel" name="no_hp" value="<?= $val('no_hp') ?>"
                       <?= $editable ? '' : 'readonly' ?>>
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input class="form-input" type="email" name="email" value="<?= $val('email') ?>"
                       <?= $editable ? '' : 'readonly' ?>>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Alamat Lengkap</label>
            <textarea class="form-textarea" name="alamat" <?= $editable ? '' : 'readonly' ?>><?= $val('alamat') ?></textarea>
        </div>
    </section>

    <!-- B. DATA AKADEMIK -->
    <section class="form-panel">
        <h3 class="panel-title">B. Data Akademik</h3>
        <div class="form-group">
            <label class="form-label">Asal SMA/SMK/MA</label>
            <input class="form-input" type="text" name="asal_sekolah" value="<?= $val('asal_sekolah') ?>"
                   <?= $editable ? '' : 'readonly' ?>>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">NPSN Sekolah</label>
                <input class="form-input" type="text" name="npsn_sekolah" value="<?= $val('npsn_sekolah') ?>"
                       <?= $editable ? '' : 'readonly' ?>>
            </div>
            <div class="form-group">
                <label class="form-label">Tahun Lulus</label>
                <input class="form-input" type="number" name="tahun_lulus" value="<?= $val('tahun_lulus') ?>"
                       <?= $editable ? '' : 'readonly' ?>>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label class="form-label">Jurusan / Program</label>
                <input class="form-input" type="text" name="jurusan" value="<?= $val('jurusan') ?>"
                       <?= $editable ? '' : 'readonly' ?>>
            </div>
            <div class="form-group">
                <label class="form-label">Program Studi Pilihan</label>
                <select class="form-select" name="program_studi" <?= $editable ? '' : 'disabled' ?>>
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

    <!-- C. KRITERIA PENILAIAN -->
    <section class="form-panel">
        <h3 class="panel-title">C. Kriteria Penilaian</h3>

        <div class="form-row">
            <div class="form-group">
                <label class="form-label">C1 — Nilai Rata-rata Rapor / Ijazah</label>
                <select class="form-select" name="c1" <?= $editable ? '' : 'disabled' ?>>
                    <option value="">Pilih rentang nilai</option>
                    <?php foreach ($subC1 as $sub): ?>
                        <option value="<?= (int) $sub['nilai_konversi'] ?>"
                            <?= $pen('C1') === (string) $sub['nilai_konversi'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($sub['keterangan'] ?? 'Rating ' . $sub['rating']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">C2 — Tingkat Prestasi</label>
                <select class="form-select" name="c2" <?= $editable ? '' : 'disabled' ?>>
                    <option value="">Pilih tingkat prestasi</option>
                    <?php foreach ($subC2 as $sub): ?>
                        <option value="<?= (int) $sub['nilai_konversi'] ?>"
                            <?= $pen('C2') === (string) $sub['nilai_konversi'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($sub['keterangan'] ?? 'Rating ' . $sub['rating']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-group desil-group">
            <label class="form-label">C5 — Kondisi Ekonomi Keluarga (Desil DTKS)</label>
            <select class="form-select form-select-desil" name="c5" <?= $editable ? '' : 'disabled' ?>>
                <option value="">Pilih desil sesuai data DTKS / SKTM</option>
                <?php foreach ($desilOptions as $opt): ?>
                    <option value="<?= (int) $opt['value'] ?>"
                        <?= $pen('C5') === (string) $opt['value'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($opt['label']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <ul class="desil-legend">
                <li><span>Desil 1</span> Sangat kurang mampu</li>
                <li><span>Desil 2–3</span> Kurang mampu</li>
                <li><span>Desil 4</span> Menengah bawah</li>
                <li><span>Desil 5–6</span> Menengah</li>
                <li><span>Desil 7–10</span> Mampu ke atas</li>
            </ul>
        </div>

        <div class="form-group">
            <label class="form-label">Penghasilan Orang Tua per Bulan</label>
            <select class="form-select" name="penghasilan" <?= $editable ? '' : 'disabled' ?>>
                <?php foreach ($penghasilanOpts as $valKey => $label): ?>
                    <option value="<?= htmlspecialchars($valKey) ?>"><?= htmlspecialchars($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <p class="form-note">Kriteria C3 (Wawancara) dan C4 (Tes Tertulis) diisi oleh petugas KIP setelah verifikasi berkas.</p>
    </section>

    <!-- D. UPLOAD DOKUMEN -->
    <section class="form-panel">
        <h3 class="panel-title">D. Upload Berkas Dokumen</h3>
        <div class="doc-list">
            <?php foreach ($docTypes as $i => $jenis): ?>
                <?php $doc = $dokumen[$jenis] ?? null; ?>
                <div class="doc-item">
                    <span class="doc-num"><?= $i + 1 ?></span>
                    <div class="doc-info">
                        <strong><?= htmlspecialchars($docLabels[$jenis]) ?></strong>
                        <?php if ($doc): ?>
                            <span class="doc-size"><?= number_format((int) $doc['file_size'] / 1024, 0) ?> KB — <?= htmlspecialchars($doc['file_name']) ?></span>
                        <?php endif; ?>
                    </div>
                    <?php if ($editable): ?>
                        <label class="btn btn-outline btn-sm doc-upload-btn">
                            <?= $doc ? 'Ubah' : 'Upload' ?>
                            <input type="file" name="<?= htmlspecialchars($jenis) ?>" accept=".pdf,.jpg,.jpeg,.png" hidden>
                        </label>
                    <?php elseif ($doc): ?>
                        <span class="badge-status badge-muted">Terupload</span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="form-hint">Format: PDF, JPG, PNG. Maks. 2 MB per file.</p>
    </section>

    <?php if ($editable): ?>
        <div class="form-footer-actions">
            <button type="submit" name="action" value="draft" class="btn btn-outline">Simpan Draft</button>
            <button type="submit" name="action" value="submit" class="btn btn-primary">Kirim Pengajuan &rarr;</button>
        </div>
    <?php endif; ?>
</form>
