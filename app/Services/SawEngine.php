<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Models\HasilSeleksi;
use App\Models\Kriteria;
use App\Models\PenilaianAlternatif;
use RuntimeException;

/**
 * Engine perhitungan metode SAW (Simple Additive Weighting).
 */
class SawEngine
{
    /**
     * @return array{
     *   alternatif: list<array>,
     *   kriteria: list<array>,
     *   matrix_x: array<int, array<string, float>>,
     *   matrix_r: array<int, array<string, float>>,
     *   hasil: list<array>,
     *   kuota: int
     * }
     */
    public static function calculate(): array
    {
        $kriteria = Kriteria::all();
        $totalBobot = Kriteria::totalBobot();

        if (abs($totalBobot - 100) > 0.01) {
            throw new RuntimeException('Total bobot kriteria harus 100% sebelum perhitungan SAW.');
        }

        $alternatif = self::getAlternatifDikonfirmasi();

        if ($alternatif === []) {
            throw new RuntimeException('Tidak ada pengajuan dikonfirmasi untuk dihitung.');
        }

        $matrixX = [];
        $missing = [];

        foreach ($alternatif as $alt) {
            $pid = (int) $alt['pengajuan_id'];
            $penilaian = PenilaianAlternatif::findByPengajuan($pid);
            $matrixX[$pid] = [];

            foreach ($kriteria as $k) {
                $kode = $k['kode'];
                $nilai = isset($penilaian[$kode])
                    ? (float) $penilaian[$kode]['nilai_konversi']
                    : 0.0;

                if ($nilai <= 0) {
                    $missing[] = $alt['nama_lengkap'] . ' — ' . $kode;
                }

                $matrixX[$pid][$kode] = $nilai;
            }
        }

        if ($missing !== []) {
            throw new RuntimeException(
                'Nilai kriteria belum lengkap: ' . implode(', ', array_slice($missing, 0, 3))
                . (count($missing) > 3 ? '...' : '')
            );
        }

        $maxPerKriteria = [];
        foreach ($kriteria as $k) {
            $kode = $k['kode'];
            $maxPerKriteria[$kode] = 0.0;
            foreach ($matrixX as $row) {
                $maxPerKriteria[$kode] = max($maxPerKriteria[$kode], $row[$kode]);
            }
        }

        $matrixR = [];
        $hasil = [];

        foreach ($alternatif as $alt) {
            $pid = (int) $alt['pengajuan_id'];
            $matrixR[$pid] = [];
            $vi = 0.0;
            $weighted = [];

            foreach ($kriteria as $k) {
                $kode = $k['kode'];
                $max = $maxPerKriteria[$kode];
                $rij = $max > 0 ? $matrixX[$pid][$kode] / $max : 0.0;
                $matrixR[$pid][$kode] = round($rij, 4);

                $wj = (float) $k['bobot'] / 100;
                $weighted[$kode] = round($wj * $rij, 4);
                $vi += $wj * $rij;
            }

            $hasil[] = [
                'pengajuan_id'  => $pid,
                'nama_lengkap'  => $alt['nama_lengkap'],
                'nim'           => $alt['nim'],
                'no_pengajuan'  => $alt['no_pengajuan'],
                'program_studi' => $alt['program_studi'],
                'nilai_akhir'   => round($vi, 4),
                'weighted'      => $weighted,
                'matrix_x'      => $matrixX[$pid],
                'matrix_r'      => $matrixR[$pid],
            ];
        }

        usort($hasil, static fn($a, $b) => $b['nilai_akhir'] <=> $a['nilai_akhir']);

        $kuota = HasilSeleksi::getKuota();
        $periode = date('Y') . '/' . (date('Y') + 1);

        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try {
            $pdo->exec('DELETE FROM hasil_seleksi');

            $rank = 1;
            foreach ($hasil as &$row) {
                $row['ranking'] = $rank;
                $statusPenerima = $rank <= $kuota ? 'calon' : 'tidak_diterima';

                $stmt = $pdo->prepare(
                    'INSERT INTO hasil_seleksi
                     (pengajuan_id, nilai_akhir, ranking, status_penerima, periode_hitung)
                     VALUES (:pid, :nilai, :ranking, :status, :periode)'
                );
                $stmt->execute([
                    'pid'     => $row['pengajuan_id'],
                    'nilai'   => $row['nilai_akhir'],
                    'ranking' => $rank,
                    'status'  => $statusPenerima,
                    'periode' => $periode,
                ]);

                $rank++;
            }
            unset($row);

            $pdo->commit();
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }

        return [
            'alternatif' => $alternatif,
            'kriteria'   => $kriteria,
            'matrix_x'   => $matrixX,
            'matrix_r'   => $matrixR,
            'hasil'      => $hasil,
            'kuota'      => $kuota,
        ];
    }

    public static function getAlternatifDikonfirmasi(): array
    {
        return Database::getConnection()->query(
            "SELECT pk.id AS pengajuan_id, pk.no_pengajuan, cp.nama_lengkap,
                    cp.program_studi, u.username AS nim
             FROM pengajuan_kip pk
             JOIN users u ON u.id = pk.user_id
             JOIN camaba_profiles cp ON cp.user_id = u.id
             WHERE pk.status IN ('dikonfirmasi', 'diterima')
             ORDER BY cp.nama_lengkap ASC"
        )->fetchAll();
    }

    /** @return array<string, mixed>|null */
    public static function getLastResult(): ?array
    {
        $ranking = HasilSeleksi::getRankingAll();
        if ($ranking === []) {
            return null;
        }

        $kriteria = Kriteria::all();
        $matrixX = [];
        $matrixR = [];
        $hasil = [];

        foreach ($ranking as $row) {
            $pid = (int) $row['pengajuan_id'];
            $penilaian = PenilaianAlternatif::findByPengajuan($pid);
            $matrixX[$pid] = [];
            foreach ($kriteria as $k) {
                $matrixX[$pid][$k['kode']] = (float) ($penilaian[$k['kode']]['nilai_konversi'] ?? 0);
            }
        }

        foreach ($kriteria as $k) {
            $kode = $k['kode'];
            $max = 0.0;
            foreach ($matrixX as $row) {
                $max = max($max, $row[$kode]);
            }
            foreach ($matrixX as $pid => $row) {
                $matrixR[$pid][$kode] = $max > 0 ? round($row[$kode] / $max, 4) : 0.0;
            }
        }

        foreach ($ranking as $row) {
            $pid = (int) $row['pengajuan_id'];
            $weighted = [];
            foreach ($kriteria as $k) {
                $wj = (float) $k['bobot'] / 100;
                $weighted[$k['kode']] = round($wj * ($matrixR[$pid][$k['kode']] ?? 0), 4);
            }
            $hasil[] = [
                'pengajuan_id'  => $pid,
                'nama_lengkap'  => $row['nama_lengkap'],
                'nim'           => $row['nim'],
                'no_pengajuan'  => $row['no_pengajuan'],
                'program_studi' => $row['program_studi'],
                'nilai_akhir'   => (float) $row['nilai_akhir'],
                'ranking'       => (int) $row['ranking'],
                'status_penerima' => $row['status_penerima'],
                'weighted'      => $weighted,
                'matrix_x'      => $matrixX[$pid],
                'matrix_r'      => $matrixR[$pid],
            ];
        }

        return [
            'kriteria' => $kriteria,
            'matrix_x' => $matrixX,
            'matrix_r' => $matrixR,
            'hasil'    => $hasil,
            'kuota'    => HasilSeleksi::getKuota(),
        ];
    }
}
