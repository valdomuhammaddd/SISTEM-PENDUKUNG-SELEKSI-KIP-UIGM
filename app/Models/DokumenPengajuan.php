<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class DokumenPengajuan
{
    public static function findByPengajuan(int $pengajuanId): array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT * FROM dokumen_pengajuan WHERE pengajuan_id = :id ORDER BY jenis_dokumen'
        );
        $stmt->execute(['id' => $pengajuanId]);

        $docs = [];
        foreach ($stmt->fetchAll() as $row) {
            $docs[$row['jenis_dokumen']] = $row;
        }

        return $docs;
    }

    public static function countByPengajuan(int $pengajuanId): int
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT COUNT(*) FROM dokumen_pengajuan WHERE pengajuan_id = :id'
        );
        $stmt->execute(['id' => $pengajuanId]);

        return (int) $stmt->fetchColumn();
    }

    public static function upsert(int $pengajuanId, string $jenis, array $fileData): void
    {
        $existing = self::findOne($pengajuanId, $jenis);

        if ($existing !== null) {
            \App\Services\FileUploadService::deleteFile($existing['file_path']);

            $stmt = Database::getConnection()->prepare(
                'UPDATE dokumen_pengajuan
                 SET file_path = :file_path, file_name = :file_name,
                     file_size = :file_size, mime_type = :mime_type, uploaded_at = NOW()
                 WHERE id = :id'
            );
            $stmt->execute([
                'id'        => $existing['id'],
                'file_path' => $fileData['file_path'],
                'file_name' => $fileData['file_name'],
                'file_size' => $fileData['file_size'],
                'mime_type' => $fileData['mime_type'],
            ]);
            return;
        }

        $stmt = Database::getConnection()->prepare(
            'INSERT INTO dokumen_pengajuan
             (pengajuan_id, jenis_dokumen, file_path, file_name, file_size, mime_type)
             VALUES (:pengajuan_id, :jenis, :file_path, :file_name, :file_size, :mime_type)'
        );
        $stmt->execute([
            'pengajuan_id' => $pengajuanId,
            'jenis'        => $jenis,
            'file_path'    => $fileData['file_path'],
            'file_name'    => $fileData['file_name'],
            'file_size'    => $fileData['file_size'],
            'mime_type'    => $fileData['mime_type'],
        ]);
    }

    public static function findOne(int $pengajuanId, string $jenis): ?array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT * FROM dokumen_pengajuan
             WHERE pengajuan_id = :id AND jenis_dokumen = :jenis LIMIT 1'
        );
        $stmt->execute(['id' => $pengajuanId, 'jenis' => $jenis]);
        $row = $stmt->fetch();

        return $row ?: null;
    }
}
