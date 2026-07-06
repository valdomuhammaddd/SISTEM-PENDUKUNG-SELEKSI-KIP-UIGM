<?php
$old = is_array($old ?? null) ? $old : [];
$val = static fn(string $key, string $default = '') => htmlspecialchars($old[$key] ?? $default);
?>

<?php if (!empty($error)): ?>
    <div class="alert alert-error"><?= htmlspecialchars((string) $error) ?></div>
<?php endif; ?>

<div class="auth-card register-card">
    <div class="auth-card-header">Pendaftaran Akun Calon Mahasiswa Baru</div>
    <div class="auth-card-body">
        <form method="POST" action="<?= htmlspecialchars(\App\Core\App::url('/register')) ?>">

            <section class="form-section">
                <h3 class="form-section-title">A. Data Pribadi</h3>

                <div class="form-group">
                    <label class="form-label" for="nama_lengkap">Nama Lengkap <span class="req">*</span></label>
                    <input class="form-input" type="text" id="nama_lengkap" name="nama_lengkap"
                           placeholder="Sesuai KTP" required value="<?= $val('nama_lengkap') ?>">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="nik">NIK <span class="req">*</span></label>
                        <input class="form-input" type="text" id="nik" name="nik"
                               placeholder="16 digit NIK" maxlength="16" required value="<?= $val('nik') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="no_kk">No. KK <span class="req">*</span></label>
                        <input class="form-input" type="text" id="no_kk" name="no_kk"
                               placeholder="16 digit No. KK" maxlength="16" required value="<?= $val('no_kk') ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="tempat_lahir">Tempat Lahir <span class="req">*</span></label>
                        <input class="form-input" type="text" id="tempat_lahir" name="tempat_lahir"
                               placeholder="Kota kelahiran" required value="<?= $val('tempat_lahir') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="tanggal_lahir">Tanggal Lahir <span class="req">*</span></label>
                        <input class="form-input" type="date" id="tanggal_lahir" name="tanggal_lahir"
                               required value="<?= $val('tanggal_lahir') ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="no_hp">No. HP Aktif <span class="req">*</span></label>
                        <input class="form-input" type="tel" id="no_hp" name="no_hp"
                               placeholder="08xxxxxxxxxx" required value="<?= $val('no_hp') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="email">Email <span class="req">*</span></label>
                        <input class="form-input" type="email" id="email" name="email"
                               placeholder="email@example.com" required value="<?= $val('email') ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="alamat">Alamat Lengkap <span class="req">*</span></label>
                    <textarea class="form-textarea" id="alamat" name="alamat"
                              placeholder="Jalan, RT/RW, Kelurahan, Kecamatan, Kab/Kota, Provinsi"
                              required><?= $val('alamat') ?></textarea>
                </div>
            </section>

            <section class="form-section">
                <h3 class="form-section-title">B. Data Akademik</h3>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="asal_sekolah">Asal SMA/SMK/MA <span class="req">*</span></label>
                        <input class="form-input" type="text" id="asal_sekolah" name="asal_sekolah"
                               placeholder="Nama sekolah" required value="<?= $val('asal_sekolah') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="tahun_lulus">Tahun Lulus <span class="req">*</span></label>
                        <input class="form-input" type="number" id="tahun_lulus" name="tahun_lulus"
                               placeholder="YYYY" min="2000" max="2099" required value="<?= $val('tahun_lulus') ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="program_studi">Program Studi Pilihan <span class="req">*</span></label>
                        <select class="form-select" id="program_studi" name="program_studi" required>
                            <option value="">— Pilih —</option>
                            <?php foreach ($programStudi as $prodi): ?>
                                <option value="<?= htmlspecialchars($prodi) ?>" <?= ($old['program_studi'] ?? '') === $prodi ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($prodi) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="jalur_masuk">Jalur Masuk <span class="req">*</span></label>
                        <select class="form-select" id="jalur_masuk" name="jalur_masuk" required>
                            <option value="">— Pilih —</option>
                            <?php foreach ($jalurMasuk as $jalur): ?>
                                <option value="<?= htmlspecialchars($jalur) ?>" <?= ($old['jalur_masuk'] ?? '') === $jalur ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($jalur) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </section>

            <section class="form-section">
                <h3 class="form-section-title">C. Akun &amp; Password</h3>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="password">Password <span class="req">*</span></label>
                        <input class="form-input" type="password" id="password" name="password"
                               placeholder="Min. 8 karakter" minlength="8" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="password_confirm">Konfirmasi Password <span class="req">*</span></label>
                        <input class="form-input" type="password" id="password_confirm" name="password_confirm"
                               placeholder="Ulangi password" minlength="8" required>
                    </div>
                </div>
            </section>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Daftar Sekarang</button>
                <a href="<?= htmlspecialchars(\App\Core\App::url('/login')) ?>" class="btn btn-outline">Kembali ke Login</a>
            </div>
        </form>
    </div>
</div>
