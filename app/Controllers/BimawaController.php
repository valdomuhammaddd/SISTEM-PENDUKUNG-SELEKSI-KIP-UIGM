<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Middleware\AuthMiddleware;
use App\Models\HasilSeleksi;
use App\Models\Kriteria;
use App\Models\PengaturanSistem;

class BimawaController extends Controller
{
    public function dashboard(): void
    {
        AuthMiddleware::requireRole('bimawa');

        $kuota = HasilSeleksi::getKuota();
        $stats = HasilSeleksi::getBimawaStats();
        $top3 = HasilSeleksi::getTopCandidates($kuota);
        $pending = HasilSeleksi::isPendingKonfirmasi();
        $hasResult = HasilSeleksi::hasAnyResult();

        $this->view('bimawa.dashboard', [
            'title'     => 'Dashboard Bimawa',
            'stats'     => $stats,
            'top3'      => $top3,
            'kuota'     => $kuota,
            'pending'   => $pending,
            'hasResult' => $hasResult,
            'tahun'     => PengaturanSistem::get('tahun_akademik'),
            'success'   => Session::getFlash('success'),
            'error'     => Session::getFlash('error'),
        ], 'app');
    }

    public function persetujuan(): void
    {
        AuthMiddleware::requireRole('bimawa');

        $kuota = HasilSeleksi::getKuota();
        $ranking = HasilSeleksi::getRankingWithKriteria();
        $kriteria = Kriteria::all();
        $nilaiTertinggi = HasilSeleksi::getNilaiTertinggi();
        $pending = HasilSeleksi::isPendingKonfirmasi();
        $sudahDisetujui = $hasResult = HasilSeleksi::hasAnyResult() && !$pending;

        $this->view('bimawa.persetujuan', [
            'title'          => 'Hasil Seleksi KIP Kuliah',
            'ranking'        => $ranking,
            'kriteria'       => $kriteria,
            'kuota'          => $kuota,
            'nilaiTertinggi' => $nilaiTertinggi,
            'pending'        => $pending,
            'sudahDisetujui' => $sudahDisetujui,
            'success'        => Session::getFlash('success'),
            'error'          => Session::getFlash('error'),
        ], 'app');
    }

    public function setujuiHasil(): void
    {
        AuthMiddleware::requireRole('bimawa');

        if (!HasilSeleksi::hasAnyResult()) {
            Session::flash('error', 'Belum ada hasil SAW untuk disetujui.');
            $this->redirect('/bimawa/persetujuan');
        }

        if (!HasilSeleksi::isPendingKonfirmasi()) {
            Session::flash('error', 'Hasil seleksi sudah pernah disetujui.');
            $this->redirect('/bimawa/persetujuan');
        }

        try {
            HasilSeleksi::setujuiHasilSeleksi((int) AuthMiddleware::userId());
            Session::flash('success', 'Hasil seleksi KIP Kuliah berhasil disetujui. Status camaba penerima diperbarui.');
        } catch (\Throwable $e) {
            Session::flash('error', 'Gagal menyetujui hasil: ' . $e->getMessage());
        }

        $this->redirect('/bimawa/persetujuan');
    }
}
