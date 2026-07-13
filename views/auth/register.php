<?php
use App\Core\App;
$old = is_array($old ?? null) ? $old : [];
$val = static fn(string $key, string $default = '') => htmlspecialchars($old[$key] ?? $default);
?>

<div class="flex-grow flex items-start justify-center py-2xl px-margin-mobile md:px-margin-desktop">
    <div class="w-full max-w-5xl bg-surface-container-lowest border border-outline-variant rounded-lg overflow-hidden shadow-[0_4px_6px_-1px_rgb(0_0_0/0.05)]">
        <header class="px-xl py-lg border-b border-outline-variant bg-surface-container-lowest">
            <div class="flex items-center gap-md mb-sm">
                <img src="<?= htmlspecialchars(App::asset('asset/logo_uigm.png')) ?>" alt="UIGM Logo" class="h-10 w-auto object-contain">
            </div>
            <h1 class="text-headline-md text-primary">Pendaftaran Akun KIP Kuliah</h1>
            <p class="text-body-sm text-on-surface-variant mt-xs">Silakan lengkapi formulir di bawah ini dengan data yang valid.</p>
        </header>

        <?php if (!empty($error)): ?>
            <div class="mx-xl mt-lg bg-error-container border border-error text-on-error-container rounded-lg px-lg py-md text-body-sm">
                <?= htmlspecialchars((string) $error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= htmlspecialchars(App::url('/register')) ?>" class="flex flex-col">
            <section class="p-xl bg-surface-container-lowest">
                <div class="flex items-center gap-sm mb-lg">
                    <span class="material-symbols-outlined text-primary">person</span>
                    <h2 class="text-headline-sm text-on-surface">Data Pribadi</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg">
                    <div class="flex flex-col gap-xs">
                        <label class="text-label-md text-on-surface-variant" for="nama_lengkap">Nama Lengkap</label>
                        <input class="w-full px-md py-sm rounded-lg border border-outline-variant bg-white input-focus-state text-body-md" id="nama_lengkap" name="nama_lengkap" type="text" required placeholder="Sesuai Ijazah" value="<?= $val('nama_lengkap') ?>">
                    </div>
                    <div class="flex flex-col gap-xs">
                        <label class="text-label-md text-on-surface-variant" for="nik">NIK</label>
                        <input class="w-full px-md py-sm rounded-lg border border-outline-variant bg-white input-focus-state text-body-md" id="nik" name="nik" type="text" maxlength="16" required placeholder="16 Digit NIK" value="<?= $val('nik') ?>">
                    </div>
                    <div class="flex flex-col gap-xs">
                        <label class="text-label-md text-on-surface-variant" for="no_kk">Nomor Kartu Keluarga</label>
                        <input class="w-full px-md py-sm rounded-lg border border-outline-variant bg-white input-focus-state text-body-md" id="no_kk" name="no_kk" type="text" maxlength="16" required placeholder="16 Digit No. KK" value="<?= $val('no_kk') ?>">
                    </div>
                    <div class="flex flex-col gap-xs">
                        <label class="text-label-md text-on-surface-variant" for="tempat_lahir">Tempat Lahir</label>
                        <input class="w-full px-md py-sm rounded-lg border border-outline-variant bg-white input-focus-state text-body-md" id="tempat_lahir" name="tempat_lahir" type="text" required value="<?= $val('tempat_lahir') ?>">
                    </div>
                    <div class="flex flex-col gap-xs">
                        <label class="text-label-md text-on-surface-variant" for="tanggal_lahir">Tanggal Lahir</label>
                        <input class="w-full px-md py-sm rounded-lg border border-outline-variant bg-white input-focus-state text-body-md" id="tanggal_lahir" name="tanggal_lahir" type="date" required value="<?= $val('tanggal_lahir') ?>">
                    </div>
                    <div class="flex flex-col gap-xs">
                        <label class="text-label-md text-on-surface-variant" for="no_hp">Nomor Handphone</label>
                        <input class="w-full px-md py-sm rounded-lg border border-outline-variant bg-white input-focus-state text-body-md" id="no_hp" name="no_hp" type="tel" required value="<?= $val('no_hp') ?>">
                    </div>
                    <div class="flex flex-col gap-xs md:col-span-2">
                        <label class="text-label-md text-on-surface-variant" for="email">Email Aktif</label>
                        <input class="w-full px-md py-sm rounded-lg border border-outline-variant bg-white input-focus-state text-body-md" id="email" name="email" type="email" required value="<?= $val('email') ?>">
                    </div>
                    <div class="flex flex-col gap-xs lg:col-span-3">
                        <label class="text-label-md text-on-surface-variant" for="alamat">Alamat Lengkap</label>
                        <textarea class="w-full px-md py-sm rounded-lg border border-outline-variant bg-white input-focus-state text-body-md" id="alamat" name="alamat" required rows="3"><?= $val('alamat') ?></textarea>
                    </div>
                </div>
            </section>

            <div class="h-md bg-surface-container-low border-y border-outline-variant"></div>

            <section class="p-xl bg-surface-container-lowest">
                <div class="flex items-center gap-sm mb-lg">
                    <span class="material-symbols-outlined text-primary">school</span>
                    <h2 class="text-headline-sm text-on-surface">Data Akademik</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg">
                    <div class="flex flex-col gap-xs">
                        <label class="text-label-md text-on-surface-variant" for="asal_sekolah">Asal Sekolah</label>
                        <input class="w-full px-md py-sm rounded-lg border border-outline-variant bg-white input-focus-state text-body-md" id="asal_sekolah" name="asal_sekolah" type="text" required value="<?= $val('asal_sekolah') ?>">
                    </div>
                    <div class="flex flex-col gap-xs">
                        <label class="text-label-md text-on-surface-variant" for="tahun_lulus">Tahun Lulus</label>
                        <input class="w-full px-md py-sm rounded-lg border border-outline-variant bg-white input-focus-state text-body-md" id="tahun_lulus" name="tahun_lulus" type="number" min="2000" max="2099" required value="<?= $val('tahun_lulus') ?>">
                    </div>
                    <div class="flex flex-col gap-xs">
                        <label class="text-label-md text-on-surface-variant" for="program_studi">Prodi Pilihan</label>
                        <select class="w-full px-md py-sm rounded-lg border border-outline-variant bg-white input-focus-state text-body-md" id="program_studi" name="program_studi" required>
                            <option value="">Pilih Program Studi</option>
                            <?php foreach ($programStudi as $prodi): ?>
                                <option value="<?= htmlspecialchars($prodi) ?>" <?= ($old['program_studi'] ?? '') === $prodi ? 'selected' : '' ?>><?= htmlspecialchars($prodi) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="flex flex-col gap-xs">
                        <label class="text-label-md text-on-surface-variant" for="jalur_masuk">Jalur Masuk</label>
                        <select class="w-full px-md py-sm rounded-lg border border-outline-variant bg-white input-focus-state text-body-md" id="jalur_masuk" name="jalur_masuk" required>
                            <option value="">Pilih Jalur</option>
                            <?php foreach ($jalurMasuk as $jalur): ?>
                                <option value="<?= htmlspecialchars($jalur) ?>" <?= ($old['jalur_masuk'] ?? '') === $jalur ? 'selected' : '' ?>><?= htmlspecialchars($jalur) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </section>

            <div class="h-md bg-surface-container-low border-y border-outline-variant"></div>

            <section class="p-xl bg-surface-container-lowest">
                <div class="flex items-center gap-sm mb-lg">
                    <span class="material-symbols-outlined text-primary">lock</span>
                    <h2 class="text-headline-sm text-on-surface">Keamanan Akun</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-lg max-w-3xl">
                    <div class="flex flex-col gap-xs">
                        <label class="text-label-md text-on-surface-variant" for="password">Password</label>
                        <input class="w-full px-md py-sm rounded-lg border border-outline-variant bg-white input-focus-state text-body-md" id="password" name="password" type="password" minlength="8" required placeholder="Minimal 8 Karakter">
                    </div>
                    <div class="flex flex-col gap-xs">
                        <label class="text-label-md text-on-surface-variant" for="password_confirm">Konfirmasi Password</label>
                        <input class="w-full px-md py-sm rounded-lg border border-outline-variant bg-white input-focus-state text-body-md" id="password_confirm" name="password_confirm" type="password" minlength="8" required placeholder="Ulangi Password">
                    </div>
                </div>
            </section>

            <footer class="p-xl border-t border-outline-variant bg-surface-container-low flex flex-col md:flex-row justify-end items-center gap-md">
                <a href="<?= htmlspecialchars(App::url('/login')) ?>" class="w-full md:w-auto px-lg py-md text-primary text-label-md hover:bg-surface-container-high transition-colors rounded-lg flex items-center justify-center gap-sm">
                    <span class="material-symbols-outlined text-[20px]">arrow_back</span>
                    Kembali ke Login
                </a>
                <button class="w-full md:w-auto px-3xl py-md bg-primary text-white text-label-md font-bold rounded-lg hover:opacity-90 transition-opacity shadow-sm" type="submit">
                    DAFTAR SEKARANG
                </button>
            </footer>
        </form>
    </div>
</div>
