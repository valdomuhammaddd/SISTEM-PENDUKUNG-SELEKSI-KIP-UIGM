<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class PengaturanSistem
{
    public static function get(string $kunci, string $default = ''): string
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT nilai FROM pengaturan_sistem WHERE kunci = :kunci LIMIT 1'
        );
        $stmt->execute(['kunci' => $kunci]);
        $val = $stmt->fetchColumn();

        return $val !== false ? (string) $val : $default;
    }

    /** @return array<string, string> */
    public static function laporanMeta(): array
    {
        return [
            'institusi'       => self::get('nama_institusi', 'Universitas Indo Global Mandiri'),
            'tahun_akademik'  => self::get('tahun_akademik', date('Y') . '/' . (date('Y') + 1)),
            'periode_seleksi' => self::get('periode_seleksi', ''),
            'metode_seleksi'  => self::get('metode_seleksi', 'Simple Additive Weighting (SAW)'),
            'jumlah_kriteria' => (string) count(Kriteria::all()),
            'tanggal_cetak'   => date('d F Y'),
        ];
    }
}
