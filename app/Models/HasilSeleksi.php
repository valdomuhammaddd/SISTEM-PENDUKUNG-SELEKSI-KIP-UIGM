<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class HasilSeleksi
{
    public static function getRankingAll(): array
    {
        return Database::getConnection()->query(
            'SELECT hs.*, cp.nama_lengkap, cp.program_studi, u.username AS nim,
                    pk.no_pengajuan, pk.status AS status_pengajuan
             FROM hasil_seleksi hs
             JOIN pengajuan_kip pk ON pk.id = hs.pengajuan_id
             JOIN users u ON u.id = pk.user_id
             JOIN camaba_profiles cp ON cp.user_id = u.id
             ORDER BY hs.ranking ASC'
        )->fetchAll();
    }

    public static function findByUserId(int $userId): ?array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT hs.*, cp.nama_lengkap, cp.program_studi, u.username AS nim,
                    pk.no_pengajuan, pk.status AS status_pengajuan
             FROM hasil_seleksi hs
             JOIN pengajuan_kip pk ON pk.id = hs.pengajuan_id
             JOIN users u ON u.id = pk.user_id
             JOIN camaba_profiles cp ON cp.user_id = u.id
             WHERE pk.user_id = :user_id
             LIMIT 1'
        );
        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public static function getKuota(): int
    {
        $stmt = Database::getConnection()->prepare(
            "SELECT nilai FROM pengaturan_sistem WHERE kunci = 'kuota_kip' LIMIT 1"
        );
        $stmt->execute();

        return (int) ($stmt->fetchColumn() ?: 3);
    }

    public static function statusLabel(array $hasil, int $kuota): string
    {
        if ($hasil['status_penerima'] === 'diterima' || $hasil['status_pengajuan'] === 'diterima') {
            return 'Diterima';
        }

        if ((int) $hasil['ranking'] <= $kuota && $hasil['status_penerima'] === 'calon') {
            return 'Calon Penerima';
        }

        return 'Tidak Diterima';
    }

    /** @return array{total: int, lolos: int, penerima: int, tidak: int} */
    public static function getLaporanStats(): array
    {
        $pdo = Database::getConnection();
        $total = (int) $pdo->query(
            "SELECT COUNT(*) FROM pengajuan_kip WHERE status NOT IN ('draft')"
        )->fetchColumn();

        $lolos = (int) $pdo->query(
            "SELECT COUNT(*) FROM pengajuan_kip WHERE status IN ('dikonfirmasi', 'diterima')"
        )->fetchColumn();

        $kuota = self::getKuota();
        $penerima = (int) $pdo->query(
            "SELECT COUNT(*) FROM hasil_seleksi WHERE ranking <= {$kuota}"
        )->fetchColumn();

        $tidak = max(0, (int) $pdo->query('SELECT COUNT(*) FROM hasil_seleksi')->fetchColumn() - $penerima);

        return [
            'total'    => $total,
            'lolos'    => $lolos,
            'penerima' => $penerima,
            'tidak'    => $tidak,
        ];
    }

    public static function getTopCandidates(int $kuota): array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT hs.*, cp.nama_lengkap, cp.program_studi, u.username AS nim,
                    pk.no_pengajuan, pk.status AS status_pengajuan
             FROM hasil_seleksi hs
             JOIN pengajuan_kip pk ON pk.id = hs.pengajuan_id
             JOIN users u ON u.id = pk.user_id
             JOIN camaba_profiles cp ON cp.user_id = u.id
             WHERE hs.ranking <= :kuota
             ORDER BY hs.ranking ASC'
        );
        $stmt->execute(['kuota' => $kuota]);

        return $stmt->fetchAll();
    }

    public static function isPendingKonfirmasi(): bool
    {
        $kuota = self::getKuota();
        $stmt = Database::getConnection()->prepare(
            'SELECT COUNT(*) FROM hasil_seleksi
             WHERE ranking <= :kuota AND konfirmasi_bimawa = 0'
        );
        $stmt->execute(['kuota' => $kuota]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public static function hasAnyResult(): bool
    {
        return (int) Database::getConnection()
            ->query('SELECT COUNT(*) FROM hasil_seleksi')
            ->fetchColumn() > 0;
    }

    public static function getNilaiTertinggi(): float
    {
        $val = Database::getConnection()
            ->query('SELECT MAX(nilai_akhir) FROM hasil_seleksi')
            ->fetchColumn();

        return $val !== false ? (float) $val : 0.0;
    }

    /** @return list<array> */
    public static function getRankingWithKriteria(): array
    {
        $ranking = self::getRankingAll();
        $kriteria = Kriteria::all();

        foreach ($ranking as &$row) {
            $penilaian = PenilaianAlternatif::findByPengajuan((int) $row['pengajuan_id']);
            $row['nilai_kriteria'] = [];
            foreach ($kriteria as $k) {
                $row['nilai_kriteria'][$k['kode']] = $penilaian[$k['kode']]['nilai_konversi'] ?? '-';
            }
        }
        unset($row);

        return $ranking;
    }

    public static function setujuiHasilSeleksi(int $bimawaUserId): void
    {
        $kuota = self::getKuota();
        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare(
                'UPDATE hasil_seleksi
                 SET konfirmasi_bimawa = 1,
                     konfirmasi_bimawa_at = NOW(),
                     konfirmasi_bimawa_by = :uid,
                     status_penerima = :diterima
                 WHERE ranking <= :kuota'
            );
            $stmt->execute([
                'uid'      => $bimawaUserId,
                'kuota'    => $kuota,
                'diterima' => 'diterima',
            ]);

            $stmt2 = $pdo->prepare(
                "UPDATE hasil_seleksi SET status_penerima = 'tidak_diterima' WHERE ranking > :kuota"
            );
            $stmt2->execute(['kuota' => $kuota]);

            $stmt3 = $pdo->prepare(
                "UPDATE pengajuan_kip pk
                 JOIN hasil_seleksi hs ON hs.pengajuan_id = pk.id
                 SET pk.status = 'diterima'
                 WHERE hs.ranking <= :kuota"
            );
            $stmt3->execute(['kuota' => $kuota]);

            $pdo->commit();
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /** @return array{total: int, penerima: int, tidak: int} */
    public static function getBimawaStats(): array
    {
        $pdo = Database::getConnection();
        $total = (int) $pdo->query('SELECT COUNT(*) FROM hasil_seleksi')->fetchColumn();
        $kuota = self::getKuota();

        $penerima = (int) $pdo->query(
            "SELECT COUNT(*) FROM hasil_seleksi WHERE ranking <= {$kuota}"
        )->fetchColumn();

        return [
            'total'    => $total,
            'penerima' => $penerima,
            'tidak'    => max(0, $total - $penerima),
        ];
    }
}
