<?php
use App\Core\App;
$old = is_array($old ?? null) ? $old : [];
$val = static fn(string $key, string $default = '') => htmlspecialchars($old[$key] ?? $default);
$logoUrl = App::asset('asset/logo_uigm.png');
?>

<?php if (!empty($error)): ?>
    <div class="max-w-4xl mx-auto mt-lg px-md">
        <div class="bg-error-container border border-error text-on-error-container rounded-lg px-lg py-md text-body-sm"><?= htmlspecialchars((string) $error) ?></div>
    </div>
<?php endif; ?>
<?php if (!empty($success)): ?>
    <div class="max-w-4xl mx-auto mt-lg px-md">
        <div class="bg-secondary-fixed/30 border border-secondary text-primary rounded-lg px-lg py-md text-body-sm"><?= htmlspecialchars((string) $success) ?></div>
    </div>
<?php endif; ?>

<main class="min-h-[calc(100vh-8rem)] flex items-center justify-center p-md md:p-xl">
    <div class="w-full max-w-4xl bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant flex overflow-hidden min-h-[520px]">
        <div class="hidden md:flex flex-col items-center justify-center w-1/2 bg-primary-container p-2xl text-center">
            <div class="w-32 h-32 mb-xl bg-white rounded-full p-md flex items-center justify-center overflow-hidden">
                <img src="<?= htmlspecialchars($logoUrl) ?>" alt="UIGM Logo" class="h-10 w-auto object-contain scale-[2.2]">
            </div>
            <h1 class="text-on-primary font-bold text-headline-sm tracking-tight leading-tight mb-xs">
                UNIVERSITAS INDO GLOBAL MANDIRI
            </h1>
            <p class="text-on-primary-container opacity-90 text-body-md uppercase tracking-widest mt-md">SPK KIP Kuliah</p>
            <div class="mt-3xl w-12 h-1 bg-on-primary/30 rounded-full"></div>
        </div>

        <div class="w-full md:w-1/2 p-xl md:p-2xl flex flex-col justify-center">
            <div class="mb-xl md:hidden flex justify-center">
                <img src="<?= htmlspecialchars($logoUrl) ?>" alt="UIGM Logo" class="h-10 w-auto object-contain">
            </div>
            <div class="mb-xl">
                <h2 class="text-primary font-headline-md text-headline-md mb-xs">Masuk ke Akun</h2>
                <p class="text-on-surface-variant text-body-sm">Masukkan kredensial Anda untuk melanjutkan ke sistem seleksi.</p>
            </div>

            <form class="space-y-lg" method="POST" action="<?= htmlspecialchars(App::url('/login')) ?>">
                <div class="space-y-xs">
                    <label class="block text-label-md text-on-surface-variant" for="username">Nomor Pendaftaran / NIM</label>
                    <div class="relative">
                        <span class="absolute left-md top-1/2 -translate-y-1/2 material-symbols-outlined text-outline">person</span>
                        <input class="w-full pl-3xl pr-md py-md bg-white border border-outline-variant rounded-lg focus:ring-2 focus:ring-secondary focus:outline-none text-body-md"
                               id="username" name="username" type="text" required autofocus
                               placeholder="Masukkan username atau NIM" value="<?= $val('username') ?>">
                    </div>
                </div>
                <div class="space-y-xs">
                    <label class="block text-label-md text-on-surface-variant" for="password">Kata Sandi</label>
                    <div class="relative">
                        <span class="absolute left-md top-1/2 -translate-y-1/2 material-symbols-outlined text-outline">lock</span>
                        <input class="w-full pl-3xl pr-md py-md bg-white border border-outline-variant rounded-lg focus:ring-2 focus:ring-secondary focus:outline-none text-body-md"
                               id="password" name="password" type="password" required placeholder="••••••••">
                    </div>
                </div>
                <button class="w-full py-md bg-primary-container text-on-primary font-bold text-body-md rounded-lg hover:bg-primary transition-all active:scale-[0.98]" type="submit">
                    LOGIN
                </button>
            </form>

            <div class="mt-2xl text-center">
                <p class="text-on-surface-variant text-body-sm">
                    Belum punya akun?
                    <a class="text-secondary font-bold hover:underline ml-xs" href="<?= htmlspecialchars(App::url('/register')) ?>">Daftar Sekarang</a>
                </p>
            </div>

            <div class="mt-xl pt-lg border-t border-outline-variant/40 space-y-sm">
                <p class="text-label-sm font-bold text-on-surface-variant uppercase tracking-wide">Demo Akses Cepat</p>
                <?php foreach ([
                    'camaba' => 'Masuk sebagai Camaba',
                    'petugas_kip' => 'Masuk sebagai Petugas KIP',
                    'bimawa' => 'Masuk sebagai Bimawa',
                ] as $demoRole => $demoLabel): ?>
                    <form method="POST" action="<?= htmlspecialchars(App::url('/demo-login')) ?>">
                        <input type="hidden" name="role" value="<?= $demoRole ?>">
                        <button type="submit" class="w-full text-left px-md py-sm border border-outline-variant rounded-lg text-label-md text-on-surface hover:bg-surface-container-low transition-colors">
                            <?= htmlspecialchars($demoLabel) ?>
                        </button>
                    </form>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</main>
