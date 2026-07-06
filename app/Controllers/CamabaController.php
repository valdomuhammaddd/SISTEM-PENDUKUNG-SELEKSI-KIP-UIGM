<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Middleware\AuthMiddleware;
use App\Models\CamabaProfile;
use App\Models\DokumenPengajuan;
use App\Models\HasilSeleksi;
use App\Models\Kriteria;
use App\Models\PenilaianAlternatif;
use App\Models\PengajuanKip;
use App\Services\FileUploadService;

class CamabaController extends Controller
{
    public function dashboard(): void
    {
        AuthMiddleware::requireRole('camaba');

        $userId = (int) AuthMiddleware::userId();
        $profile = CamabaProfile::findByUserId($userId);
        $pengajuan = PengajuanKip::findByUserId($userId);

        $docCount = 0;
        $docTotal = count(FileUploadService::requiredTypes());

        if ($pengajuan !== null) {
            $docCount = DokumenPengajuan::countByPengajuan((int) $pengajuan['id']);
        }

        $hasil = HasilSeleksi::findByUserId($userId);
        $kuota = HasilSeleksi::getKuota();

        $this->view('camaba.dashboard', [
            'title'       => 'Dashboard',
            'nama'        => $profile['nama_lengkap'] ?? Session::get('nama'),
            'username'    => Session::get('username'),
            'profile'     => $profile,
            'pengajuan'   => $pengajuan,
            'docCount'    => $docCount,
            'docTotal'    => $docTotal,
            'hasil'       => $hasil,
            'kuota'       => $kuota,
            'success'     => Session::getFlash('success'),
            'error'       => Session::getFlash('error'),
        ], 'app');
    }

    public function pengajuan(): void
    {
        AuthMiddleware::requireRole('camaba');

        $userId = (int) AuthMiddleware::userId();
        $profile = CamabaProfile::findByUserId($userId);

        if ($profile === null) {
            Session::flash('error', 'Profil camaba tidak ditemukan.');
            $this->redirect('/camaba/dashboard');
        }

        $pengajuan = PengajuanKip::getOrCreateDraft($userId);
        $editable = PengajuanKip::isEditable($pengajuan['status']);
        $dokumen = DokumenPengajuan::findByPengajuan((int) $pengajuan['id']);
        $penilaian = PenilaianAlternatif::findByPengajuan((int) $pengajuan['id']);

        $this->view('camaba.pengajuan', [
            'title'         => 'Form Pengajuan KIP Kuliah',
            'profile'       => $profile,
            'pengajuan'     => $pengajuan,
            'dokumen'       => $dokumen,
            'penilaian'     => $penilaian,
            'editable'      => $editable,
            'docLabels'     => FileUploadService::labels(),
            'docTypes'      => FileUploadService::requiredTypes(),
            'subC1'         => Kriteria::subkriteriaByKode('C1'),
            'subC2'         => Kriteria::subkriteriaByKode('C2'),
            'desilOptions'  => $this->desilOptions(),
            'penghasilanOpts' => $this->penghasilanOptions(),
            'programStudi'  => ['Sistem Informasi', 'Teknik Informatika', 'Manajemen', 'Akuntansi'],
            'success'       => Session::getFlash('success'),
            'error'         => Session::getFlash('error'),
        ], 'app');
    }

    public function savePengajuan(): void
    {
        AuthMiddleware::requireRole('camaba');

        $userId = (int) AuthMiddleware::userId();
        $pengajuan = PengajuanKip::getOrCreateDraft($userId);
        $pengajuanId = (int) $pengajuan['id'];
        $action = $this->inputString('action', 'draft');

        if (!PengajuanKip::isEditable($pengajuan['status'])) {
            Session::flash('error', 'Pengajuan tidak dapat diubah pada status saat ini.');
            $this->redirect('/camaba/pengajuan');
        }

        $profileData = [
            'nama_lengkap'  => $this->inputString('nama_lengkap'),
            'nik'           => $this->inputString('nik'),
            'no_kk'         => $this->inputString('no_kk'),
            'tempat_lahir'  => $this->inputString('tempat_lahir'),
            'tanggal_lahir' => $this->inputString('tanggal_lahir'),
            'jenis_kelamin' => $this->inputString('jenis_kelamin'),
            'agama'         => $this->inputString('agama'),
            'no_hp'         => $this->inputString('no_hp'),
            'email'         => $this->inputString('email'),
            'alamat'        => $this->inputString('alamat'),
            'asal_sekolah'  => $this->inputString('asal_sekolah'),
            'npsn_sekolah'  => $this->inputString('npsn_sekolah'),
            'tahun_lulus'   => $this->inputString('tahun_lulus'),
            'jurusan'       => $this->inputString('jurusan'),
            'program_studi' => $this->inputString('program_studi'),
        ];

        $errors = $this->validatePengajuan($profileData, $action);

        if ($errors !== []) {
            Session::flash('error', implode(' ', $errors));
            $this->redirect('/camaba/pengajuan');
        }

        try {
            CamabaProfile::update($userId, $profileData);
            $this->savePenilaianCamaba($pengajuanId);
            $this->handleUploads($pengajuanId);

            if ($action === 'submit') {
                $docCount = DokumenPengajuan::countByPengajuan($pengajuanId);
                if ($docCount < count(FileUploadService::requiredTypes())) {
                    throw new \RuntimeException('Semua dokumen wajib diupload sebelum kirim pengajuan.');
                }

                PengajuanKip::update($pengajuanId, [
                    'status'         => 'menunggu',
                    'no_pengajuan'   => $pengajuan['no_pengajuan'] ?: PengajuanKip::generateNoPengajuan(),
                    'tanggal_daftar' => $pengajuan['tanggal_daftar'] ?: date('Y-m-d H:i:s'),
                    'tanggal_kirim'  => date('Y-m-d H:i:s'),
                ]);

                Session::set('nama', $profileData['nama_lengkap']);
                Session::flash('success', 'Pengajuan berhasil dikirim. Menunggu verifikasi petugas.');
            } else {
                PengajuanKip::update($pengajuanId, ['status' => 'draft']);
                Session::flash('success', 'Draft berhasil disimpan.');
            }
        } catch (\Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        $this->redirect('/camaba/pengajuan');
    }

    public function hasil(): void
    {
        AuthMiddleware::requireRole('camaba');

        $userId = (int) AuthMiddleware::userId();
        $profile = CamabaProfile::findByUserId($userId);
        $hasilSaya = HasilSeleksi::findByUserId($userId);
        $ranking = HasilSeleksi::getRankingAll();
        $kuota = HasilSeleksi::getKuota();

        $this->view('camaba.hasil', [
            'title'     => 'Cek Hasil Pendaftaran',
            'profile'   => $profile,
            'hasilSaya' => $hasilSaya,
            'ranking'   => $ranking,
            'kuota'     => $kuota,
            'userId'    => $userId,
            'success'   => Session::getFlash('success'),
            'error'     => Session::getFlash('error'),
        ], 'app');
    }

    private function savePenilaianCamaba(int $pengajuanId): void
    {
        $map = [
            'C1' => $this->inputString('c1'),
            'C2' => $this->inputString('c2'),
            'C5' => $this->inputString('c5'),
        ];

        foreach ($map as $kode => $rating) {
            if ($rating === '') {
                continue;
            }

            $kriteria = Kriteria::findByKode($kode);
            if ($kriteria === null) {
                continue;
            }

            PenilaianAlternatif::upsert(
                $pengajuanId,
                (int) $kriteria['id'],
                (float) $rating,
                'camaba'
            );
        }
    }

    private function handleUploads(int $pengajuanId): void
    {
        foreach (FileUploadService::requiredTypes() as $jenis) {
            if (!isset($_FILES[$jenis]) || ($_FILES[$jenis]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                continue;
            }

            $fileData = FileUploadService::store($_FILES[$jenis], $pengajuanId, $jenis);
            DokumenPengajuan::upsert($pengajuanId, $jenis, $fileData);
        }
    }

    /** @return list<string> */
    private function validatePengajuan(array $data, string $action): array
    {
        $errors = [];
        $required = [
            'nama_lengkap' => 'Nama lengkap',
            'nik' => 'NIK',
            'no_kk' => 'No. KK',
            'tempat_lahir' => 'Tempat lahir',
            'tanggal_lahir' => 'Tanggal lahir',
            'jenis_kelamin' => 'Jenis kelamin',
            'agama' => 'Agama',
            'no_hp' => 'No. HP',
            'email' => 'Email',
            'alamat' => 'Alamat',
            'asal_sekolah' => 'Asal sekolah',
            'tahun_lulus' => 'Tahun lulus',
            'program_studi' => 'Program studi',
        ];

        if ($action === 'submit') {
            foreach ($required as $field => $label) {
                if (($data[$field] ?? '') === '') {
                    $errors[] = "{$label} wajib diisi.";
                }
            }

            if ($this->inputString('c1') === '' || $this->inputString('c2') === '' || $this->inputString('c5') === '') {
                $errors[] = 'Kriteria penilaian C1, C2, dan C5 wajib diisi.';
            }
        }

        if (($data['nik'] ?? '') !== '' && (strlen($data['nik']) !== 16 || !ctype_digit($data['nik']))) {
            $errors[] = 'NIK harus 16 digit.';
        }

        return $errors;
    }

    /** @return list<array{value: int, label: string}> */
    private function desilOptions(): array
    {
        return [
            ['value' => 5, 'label' => 'Desil 1 — Sangat kurang mampu'],
            ['value' => 4, 'label' => 'Desil 2–3 — Kurang mampu'],
            ['value' => 3, 'label' => 'Desil 4 — Menengah bawah'],
            ['value' => 2, 'label' => 'Desil 5–6 — Menengah'],
            ['value' => 1, 'label' => 'Desil 7–10 — Mampu ke atas'],
        ];
    }

    /** @return array<string, string> */
    private function penghasilanOptions(): array
    {
        return [
            ''           => '— Pilih —',
            '<2000000'   => 'Kurang dari Rp 2.000.000',
            '2000000'    => 'Rp 2.000.000 – Rp 3.000.000',
            '3000000'    => 'Rp 3.000.000 – Rp 5.000.000',
            '>5000000'   => 'Lebih dari Rp 5.000.000',
        ];
    }
}
