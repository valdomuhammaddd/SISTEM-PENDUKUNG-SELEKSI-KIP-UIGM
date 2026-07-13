<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\App;
use App\Core\Controller;
use App\Core\Session;
use App\Middleware\AuthMiddleware;
use App\Models\DokumenPengajuan;
use App\Models\HasilSeleksi;
use App\Models\Kriteria;
use App\Models\PengajuanKip;
use App\Models\PengaturanSistem;
use App\Models\PenilaianAlternatif;
use App\Services\FileUploadService;
use App\Services\SawEngine;

class PetugasController extends Controller
{
    public function dashboard(): void
    {
        AuthMiddleware::requireRole('petugas_kip');

        $stats = PengajuanKip::getStats();
        $recent = PengajuanKip::getRecent(5);
        $kriteria = Kriteria::all();
        $ranking = HasilSeleksi::getRankingAll();

        $this->view('petugas.dashboard', [
            'title'    => 'Dashboard Petugas KIP',
            'stats'    => $stats,
            'recent'   => $recent,
            'kriteria' => $kriteria,
            'ranking'  => array_slice($ranking, 0, 5),
            'success'  => Session::getFlash('success'),
            'error'    => Session::getFlash('error'),
        ], 'app');
    }

    public function pendaftaran(): void
    {
        AuthMiddleware::requireRole('petugas_kip');

        $search = $this->inputString('q');
        $list = PengajuanKip::getAllWithProfile($search ?: null);

        $this->view('petugas.pendaftaran', [
            'title'  => 'Manajemen Pendaftaran',
            'list'   => $list,
            'search' => $search,
            'success'=> Session::getFlash('success'),
            'error'  => Session::getFlash('error'),
        ], 'app');
    }

    public function detailValidasi(): void
    {
        AuthMiddleware::requireRole('petugas_kip');

        $id = (int) $this->inputString('id');
        $detail = PengajuanKip::findDetail($id);

        if ($detail === null) {
            Session::flash('error', 'Data pengajuan tidak ditemukan.');
            $this->redirect('/petugas/pendaftaran');
        }

        $dokumen = DokumenPengajuan::findByPengajuan($id);
        $kriteria = Kriteria::all();
        $docLabels = FileUploadService::labels();

        $this->view('petugas.detail_validasi', [
            'title'     => 'Detail Pendaftaran',
            'detail'    => $detail,
            'dokumen'   => $dokumen,
            'kriteria'  => $kriteria,
            'docLabels' => $docLabels,
            'success'   => Session::getFlash('success'),
            'error'     => Session::getFlash('error'),
        ], 'app');
    }

    public function konfirmasi(): void
    {
        AuthMiddleware::requireRole('petugas_kip');

        $id = (int) $this->inputString('id');
        $pengajuan = PengajuanKip::findById($id);

        if ($pengajuan === null) {
            Session::flash('error', 'Pengajuan tidak ditemukan.');
            $this->redirect('/petugas/pendaftaran');
        }

        if ($pengajuan['status'] !== 'menunggu') {
            Session::flash('error', 'Hanya pengajuan berstatus menunggu yang dapat dikonfirmasi.');
            $this->redirect('/petugas/detail?id=' . $id);
        }

        PengajuanKip::update($id, [
            'status' => 'dikonfirmasi',
            'catatan_tolak' => null,
        ]);

        Session::flash('success', 'Pengajuan berhasil dikonfirmasi.');
        $this->redirect('/petugas/pendaftaran');
    }

    public function tolak(): void
    {
        AuthMiddleware::requireRole('petugas_kip');

        $id = (int) $this->inputString('id');
        $catatan = $this->inputString('catatan_tolak');
        $pengajuan = PengajuanKip::findById($id);

        if ($pengajuan === null) {
            Session::flash('error', 'Pengajuan tidak ditemukan.');
            $this->redirect('/petugas/pendaftaran');
        }

        if (!in_array($pengajuan['status'], ['menunggu', 'dikonfirmasi'], true)) {
            Session::flash('error', 'Status pengajuan tidak dapat ditolak.');
            $this->redirect('/petugas/detail?id=' . $id);
        }

        if ($catatan === '') {
            Session::flash('error', 'Alasan penolakan wajib diisi.');
            $this->redirect('/petugas/detail?id=' . $id);
        }

        PengajuanKip::update($id, [
            'status' => 'ditolak',
            'catatan_tolak' => $catatan,
        ]);

        Session::flash('success', 'Pengajuan ditolak.');
        $this->redirect('/petugas/pendaftaran');
    }

    public function saveJadwalTes(): void
    {
        AuthMiddleware::requireRole('petugas_kip');

        $id = (int) $this->inputString('id');
        $pengajuan = PengajuanKip::findById($id);

        if ($pengajuan === null) {
            Session::flash('error', 'Pengajuan tidak ditemukan.');
            $this->redirect('/petugas/pendaftaran');
        }

        if ($pengajuan['status'] !== 'dikonfirmasi') {
            Session::flash('error', 'Jadwal tes hanya dapat diatur untuk pengajuan berstatus Dikonfirmasi.');
            $this->redirect('/petugas/detail?id=' . $id);
        }

        $jadwalRaw = trim($this->inputString('jadwal_tes'));
        $lokasi = trim($this->inputString('lokasi_tes'));

        if ($jadwalRaw === '' || $lokasi === '') {
            Session::flash('error', 'Jadwal dan lokasi tes wajib diisi.');
            $this->redirect('/petugas/detail?id=' . $id);
        }

        $jadwalTes = str_replace('T', ' ', $jadwalRaw);
        if (strlen($jadwalTes) === 16) {
            $jadwalTes .= ':00';
        }

        $dt = \DateTime::createFromFormat('Y-m-d H:i:s', $jadwalTes)
            ?: \DateTime::createFromFormat('Y-m-d H:i', $jadwalTes);

        if ($dt === false) {
            Session::flash('error', 'Format jadwal tes tidak valid.');
            $this->redirect('/petugas/detail?id=' . $id);
        }

        PengajuanKip::updateJadwalTes($id, $dt->format('Y-m-d H:i:s'), $lokasi);

        Session::flash('success', 'Jadwal tes berhasil disimpan.');
        $this->redirect('/petugas/detail?id=' . $id);
    }

    public function kriteria(): void
    {
        AuthMiddleware::requireRole('petugas_kip');

        $kriteria = Kriteria::all();
        $totalBobot = Kriteria::totalBobot();

        $this->view('petugas.kriteria', [
            'title'      => 'Kriteria & Bobot Penilaian',
            'kriteria'   => $kriteria,
            'totalBobot' => $totalBobot,
            'valid'      => abs($totalBobot - 100) < 0.01,
            'success'    => Session::getFlash('success'),
            'error'      => Session::getFlash('error'),
        ], 'app');
    }

    public function saveKriteria(): void
    {
        AuthMiddleware::requireRole('petugas_kip');

        $bobotInput = $_POST['bobot'] ?? [];
        if (!is_array($bobotInput)) {
            Session::flash('error', 'Data bobot tidak valid.');
            $this->redirect('/petugas/kriteria');
        }

        $total = 0.0;
        foreach ($bobotInput as $id => $bobot) {
            $total += (float) $bobot;
        }

        if (abs($total - 100) > 0.01) {
            Session::flash('error', 'Total bobot harus tepat 100%. Saat ini: ' . number_format($total, 2) . '%');
            $this->redirect('/petugas/kriteria');
        }

        foreach ($bobotInput as $id => $bobot) {
            $kriteriaId = (int) $id;
            $nilai = (float) $bobot;

            if ($nilai < 0 || $nilai > 100) {
                Session::flash('error', 'Bobot harus antara 0–100%.');
                $this->redirect('/petugas/kriteria');
            }

            Kriteria::updateBobot($kriteriaId, $nilai);
        }

        Session::flash('success', 'Bobot kriteria berhasil disimpan.');
        $this->redirect('/petugas/kriteria');
    }

    public function viewDokumen(): void
    {
        AuthMiddleware::requireRole('petugas_kip');

        $id = (int) $this->inputString('id');
        $stmt = \App\Core\Database::getConnection()->prepare(
            'SELECT * FROM dokumen_pengajuan WHERE id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $doc = $stmt->fetch();

        if ($doc === false) {
            http_response_code(404);
            echo 'Dokumen tidak ditemukan.';
            return;
        }

        $path = dirname(__DIR__, 2) . '/storage/' . ltrim($doc['file_path'], '/');

        if (!is_file($path)) {
            http_response_code(404);
            echo 'File tidak ditemukan di server.';
            return;
        }

        header('Content-Type: ' . ($doc['mime_type'] ?: 'application/octet-stream'));
        header('Content-Disposition: inline; filename="' . basename($doc['file_name']) . '"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit;
    }

    public function hasilPenilaian(): void
    {
        AuthMiddleware::requireRole('petugas_kip');

        $alternatif = SawEngine::getAlternatifDikonfirmasi();
        $kriteria = Kriteria::all();
        $penilaianMap = [];

        foreach ($alternatif as $alt) {
            $penilaianMap[$alt['pengajuan_id']] = PenilaianAlternatif::findByPengajuan((int) $alt['pengajuan_id']);
        }

        $sawResult = SawEngine::getLastResult();

        $this->view('petugas.hasil_penilaian', [
            'title'       => 'Hasil Penilaian SAW',
            'alternatif'  => $alternatif,
            'kriteria'    => $kriteria,
            'penilaianMap'=> $penilaianMap,
            'sawResult'   => $sawResult,
            'subC3'       => Kriteria::subkriteriaByKode('C3'),
            'subC4'       => Kriteria::subkriteriaByKode('C4'),
            'success'     => Session::getFlash('success'),
            'error'       => Session::getFlash('error'),
        ], 'app');
    }

    public function savePenilaianPetugas(): void
    {
        AuthMiddleware::requireRole('petugas_kip');

        $nilai = $_POST['nilai'] ?? [];
        if (!is_array($nilai)) {
            Session::flash('error', 'Data penilaian tidak valid.');
            $this->redirect('/petugas/hasil-penilaian');
        }

        foreach ($nilai as $pengajuanId => $kriteriaNilai) {
            if (!is_array($kriteriaNilai)) {
                continue;
            }
            $pid = (int) $pengajuanId;

            foreach (['C3', 'C4'] as $kode) {
                if (!isset($kriteriaNilai[$kode]) || $kriteriaNilai[$kode] === '') {
                    continue;
                }
                $kriteria = Kriteria::findByKode($kode);
                if ($kriteria === null) {
                    continue;
                }
                PenilaianAlternatif::upsert(
                    $pid,
                    (int) $kriteria['id'],
                    (float) $kriteriaNilai[$kode],
                    'petugas'
                );
            }
        }

        Session::flash('success', 'Nilai wawancara dan tes tertulis berhasil disimpan.');
        $this->redirect('/petugas/hasil-penilaian');
    }

    public function hitungSaw(): void
    {
        AuthMiddleware::requireRole('petugas_kip');

        try {
            SawEngine::calculate();
            Session::flash('success', 'Perhitungan SAW berhasil. Hasil ranking telah disimpan.');
        } catch (\Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        $this->redirect('/petugas/hasil-penilaian');
    }

    public function laporan(): void
    {
        AuthMiddleware::requireRole('petugas_kip');

        $ranking = HasilSeleksi::getRankingAll();
        $stats = HasilSeleksi::getLaporanStats();
        $meta = PengaturanSistem::laporanMeta();
        $kuota = HasilSeleksi::getKuota();

        $this->view('petugas.laporan', [
            'title'   => 'Laporan Seleksi KIP Kuliah',
            'ranking' => $ranking,
            'stats'   => $stats,
            'meta'    => $meta,
            'kuota'   => $kuota,
            'success' => Session::getFlash('success'),
            'error'   => Session::getFlash('error'),
        ], 'app');
    }
}
