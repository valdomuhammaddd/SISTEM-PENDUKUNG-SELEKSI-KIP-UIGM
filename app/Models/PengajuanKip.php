<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class PengajuanKip
{
    public static function findByUserId(int $userId): ?array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT * FROM pengajuan_kip WHERE user_id = :user_id ORDER BY id DESC LIMIT 1'
        );
        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public static function findById(int $id): ?array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT * FROM pengajuan_kip WHERE id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public static function getOrCreateDraft(int $userId): array
    {
        $existing = self::findByUserId($userId);
        if ($existing !== null) {
            return $existing;
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO pengajuan_kip (user_id, status) VALUES (:user_id, :status)'
        );
        $stmt->execute(['user_id' => $userId, 'status' => 'draft']);

        $id = (int) $pdo->lastInsertId();
        $row = self::findById($id);

        return $row ?: throw new \RuntimeException('Gagal membuat pengajuan.');
    }

    public static function generateNoPengajuan(): string
    {
        $year = date('Y');
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM pengajuan_kip WHERE no_pengajuan LIKE :pattern"
        );
        $stmt->execute(['pattern' => "KIP/{$year}/%"]);
        $count = (int) $stmt->fetchColumn() + 1;

        return sprintf('KIP/%s/%03d', $year, $count);
    }

    public static function update(int $id, array $data): void
    {
        $fields = [];
        $params = ['id' => $id];

        foreach ($data as $key => $value) {
            $fields[] = "{$key} = :{$key}";
            $params[$key] = $value;
        }

        $sql = 'UPDATE pengajuan_kip SET ' . implode(', ', $fields) . ' WHERE id = :id';
        Database::getConnection()->prepare($sql)->execute($params);
    }

    public static function isEditable(string $status): bool
    {
        return in_array($status, ['draft', 'ditolak'], true);
    }

    public static function statusLabel(string $status): string
    {
        return match ($status) {
            'draft'        => 'Draft',
            'menunggu'     => 'Menunggu',
            'dikonfirmasi' => 'Dikonfirmasi',
            'ditolak'      => 'Ditolak',
            'diterima'     => 'Diterima',
            default        => ucfirst($status),
        };
    }

    public static function statusBadgeClass(string $status): string
    {
        return match ($status) {
            'menunggu' => 'badge-warn',
            'ditolak'  => 'badge-danger',
            default    => 'badge-ok',
        };
    }

    /** @return array{total: int, dikonfirmasi: int, menunggu: int, diterima: int} */
    public static function getStats(): array
    {
        $pdo = Database::getConnection();
        $total = (int) $pdo->query(
            "SELECT COUNT(*) FROM pengajuan_kip WHERE status != 'draft'"
        )->fetchColumn();

        $dikonfirmasi = (int) $pdo->query(
            "SELECT COUNT(*) FROM pengajuan_kip WHERE status IN ('dikonfirmasi','diterima')"
        )->fetchColumn();

        $menunggu = (int) $pdo->query(
            "SELECT COUNT(*) FROM pengajuan_kip WHERE status = 'menunggu'"
        )->fetchColumn();

        $diterima = (int) $pdo->query(
            "SELECT COUNT(*) FROM hasil_seleksi WHERE status_penerima IN ('calon','diterima')
             AND ranking <= (SELECT CAST(nilai AS UNSIGNED) FROM pengaturan_sistem WHERE kunci = 'kuota_kip' LIMIT 1)"
        )->fetchColumn();

        return compact('total', 'dikonfirmasi', 'menunggu', 'diterima');
    }

    public static function getAllWithProfile(?string $search = null): array
    {
        $sql = 'SELECT pk.*, cp.nama_lengkap, cp.program_studi, u.username AS nim
                FROM pengajuan_kip pk
                JOIN users u ON u.id = pk.user_id
                JOIN camaba_profiles cp ON cp.user_id = u.id
                WHERE pk.status != :draft';

        $params = ['draft' => 'draft'];

        if ($search !== null && $search !== '') {
            $sql .= ' AND (cp.nama_lengkap LIKE :q OR u.username LIKE :q OR pk.no_pengajuan LIKE :q)';
            $params['q'] = '%' . $search . '%';
        }

        $sql .= ' ORDER BY pk.tanggal_kirim DESC, pk.id DESC';

        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public static function getRecent(int $limit = 5): array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT pk.*, cp.nama_lengkap, u.username AS nim
             FROM pengajuan_kip pk
             JOIN users u ON u.id = pk.user_id
             JOIN camaba_profiles cp ON cp.user_id = u.id
             WHERE pk.status != :draft
             ORDER BY pk.updated_at DESC
             LIMIT :lim'
        );
        $stmt->bindValue('draft', 'draft');
        $stmt->bindValue('lim', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public static function findDetail(int $id): ?array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT
                pk.id, pk.user_id, pk.no_pengajuan, pk.status, pk.catatan_tolak,
                pk.jadwal_tes, pk.lokasi_tes, pk.tanggal_daftar, pk.tanggal_kirim,
                pk.created_at, pk.updated_at,
                cp.nama_lengkap, cp.nik, cp.no_kk, cp.tempat_lahir, cp.tanggal_lahir,
                cp.jenis_kelamin, cp.agama, cp.no_hp, cp.email, cp.alamat,
                cp.asal_sekolah, cp.npsn_sekolah, cp.tahun_lulus, cp.jurusan,
                cp.program_studi, cp.jalur_masuk,
                u.username AS nim
             FROM pengajuan_kip pk
             JOIN users u ON u.id = pk.user_id
             JOIN camaba_profiles cp ON cp.user_id = u.id
             WHERE pk.id = :id
             LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public static function updateJadwalTes(int $id, ?string $jadwalTes, ?string $lokasiTes): void
    {
        self::update($id, [
            'jadwal_tes' => $jadwalTes,
            'lokasi_tes' => $lokasiTes,
        ]);
    }
}
