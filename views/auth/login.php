<?php
$old = is_array($old ?? null) ? $old : [];
$val = static fn(string $key, string $default = '') => htmlspecialchars($old[$key] ?? $default);
?>

<?php if (!empty($error)): ?>
    <div class="alert alert-error"><?= htmlspecialchars((string) $error) ?></div>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <div class="alert alert-success"><?= htmlspecialchars((string) $success) ?></div>
<?php endif; ?>

<div class="auth-card">
    <div class="auth-card-header">Masuk ke Sistem</div>
    <div class="auth-card-body">
        <form method="POST" action="<?= htmlspecialchars(\App\Core\App::url('/login')) ?>">
            <div class="form-group">
                <label class="form-label" for="username">Username / NIM</label>
                <input class="form-input" type="text" id="username" name="username"
                       placeholder="Masukkan username atau NIM" required autofocus
                       value="<?= $val('username') ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input class="form-input" type="password" id="password" name="password"
                       placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Login</button>
        </form>

        <p class="auth-link">
            Belum punya akun? <a href="<?= htmlspecialchars(\App\Core\App::url('/register')) ?>">Daftar Sekarang</a>
        </p>
    </div>
</div>

<div class="demo-box">
    <div class="demo-title">Demo Akses Cepat</div>
    <form method="POST" action="<?= htmlspecialchars(\App\Core\App::url('/demo-login')) ?>">
        <input type="hidden" name="role" value="camaba">
        <button type="submit" class="demo-btn">
            Masuk sebagai Camaba (Calon Mahasiswa Baru) <span>&rsaquo;</span>
        </button>
    </form>
    <form method="POST" action="<?= htmlspecialchars(\App\Core\App::url('/demo-login')) ?>">
        <input type="hidden" name="role" value="petugas_kip">
        <button type="submit" class="demo-btn">
            Masuk sebagai Petugas KIP <span>&rsaquo;</span>
        </button>
    </form>
    <form method="POST" action="<?= htmlspecialchars(\App\Core\App::url('/demo-login')) ?>">
        <input type="hidden" name="role" value="bimawa">
        <button type="submit" class="demo-btn">
            Masuk sebagai Bimawa (Biro Kemahasiswaan) <span>&rsaquo;</span>
        </button>
    </form>
</div>
