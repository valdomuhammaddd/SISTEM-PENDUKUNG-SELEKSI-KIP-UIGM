<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class PenilaianAlternatif
{
    public static function findByPengajuan(int $pengajuanId): array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT pa.*, k.kode, k.nama AS kriteria_nama
             FROM penilaian_alternatif pa
             JOIN kriteria k ON k.id = pa.kriteria_id
             WHERE pa.pengajuan_id = :id'
        );
        $stmt->execute(['id' => $pengajuanId]);

        $result = [];
        foreach ($stmt->fetchAll() as $row) {
            $result[$row['kode']] = $row;
        }

        return $result;
    }

    public static function upsert(int $pengajuanId, int $kriteriaId, float $nilaiKonversi, string $diisiOleh = 'camaba'): void
    {
        $stmt = Database::getConnection()->prepare(
            'INSERT INTO penilaian_alternatif
             (pengajuan_id, kriteria_id, nilai_asli, nilai_konversi, diisi_oleh)
             VALUES (:pengajuan_id, :kriteria_id, :nilai_asli, :nilai_konversi, :diisi_oleh)
             ON DUPLICATE KEY UPDATE
             nilai_asli = VALUES(nilai_asli),
             nilai_konversi = VALUES(nilai_konversi),
             diisi_oleh = VALUES(diisi_oleh),
             updated_at = NOW()'
        );
        $stmt->execute([
            'pengajuan_id'    => $pengajuanId,
            'kriteria_id'     => $kriteriaId,
            'nilai_asli'      => $nilaiKonversi,
            'nilai_konversi'  => $nilaiKonversi,
            'diisi_oleh'      => $diisiOleh,
        ]);
    }
}
