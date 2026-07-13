<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\BimawaController;
use App\Controllers\CamabaController;
use App\Controllers\PetugasController;
use App\Core\App;
use App\Core\Database;
use App\Core\Router;

/** @var Router $router */

// ── Public ──────────────────────────────────────────────
$router->get('/', static function (): void {
    $dbStatus = 'unknown';
    $dbError  = null;
    $kriteriaCount = 0;

    try {
        $pdo = Database::getConnection();
        $dbStatus = 'connected';
        $kriteriaCount = (int) $pdo->query('SELECT COUNT(*) FROM kriteria')->fetchColumn();
    } catch (Throwable $e) {
        $dbStatus = 'failed';
        $dbError  = App::config('debug') ? $e->getMessage() : 'Periksa config/database.php';
    }

    require dirname(__DIR__, 2) . '/views/home.php';
});

$router->get('/health', static function (): void {
    header('Content-Type: application/json');
    try {
        Database::getConnection()->query('SELECT 1');
        echo json_encode(['status' => 'ok', 'database' => 'connected']);
    } catch (Throwable $e) {
        http_response_code(503);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
});

// ── Auth ──────────────────────────────────────────────
$auth = new AuthController();

$router->get('/login', [$auth, 'showLogin']);
$router->post('/login', [$auth, 'login']);
$router->get('/register', [$auth, 'showRegister']);
$router->post('/register', [$auth, 'register']);
$router->post('/demo-login', [$auth, 'demoLogin']);
$router->get('/logout', [$auth, 'logout']);

// ── Camaba ────────────────────────────────────────────
$camaba = new CamabaController();
$router->get('/camaba/dashboard', [$camaba, 'dashboard']);
$router->get('/camaba/pengajuan', [$camaba, 'pengajuan']);
$router->post('/camaba/pengajuan', [$camaba, 'savePengajuan']);
$router->get('/camaba/hasil', [$camaba, 'hasil']);

// ── Petugas KIP ───────────────────────────────────────
$petugas = new PetugasController();
$router->get('/petugas/dashboard', [$petugas, 'dashboard']);
$router->get('/petugas/pendaftaran', [$petugas, 'pendaftaran']);
$router->get('/petugas/detail', [$petugas, 'detailValidasi']);
$router->post('/petugas/konfirmasi', [$petugas, 'konfirmasi']);
$router->post('/petugas/tolak', [$petugas, 'tolak']);
$router->post('/petugas/jadwal-tes', [$petugas, 'saveJadwalTes']);
$router->get('/petugas/kriteria', [$petugas, 'kriteria']);
$router->post('/petugas/kriteria', [$petugas, 'saveKriteria']);
$router->get('/petugas/dokumen', [$petugas, 'viewDokumen']);
$router->get('/petugas/hasil-penilaian', [$petugas, 'hasilPenilaian']);
$router->post('/petugas/save-penilaian', [$petugas, 'savePenilaianPetugas']);
$router->post('/petugas/hitung-saw', [$petugas, 'hitungSaw']);
$router->get('/petugas/laporan', [$petugas, 'laporan']);

// ── Bimawa ────────────────────────────────────────────
$bimawa = new BimawaController();
$router->get('/bimawa/dashboard', [$bimawa, 'dashboard']);
$router->get('/bimawa/persetujuan', [$bimawa, 'persetujuan']);
$router->post('/bimawa/setujui', [$bimawa, 'setujuiHasil']);
