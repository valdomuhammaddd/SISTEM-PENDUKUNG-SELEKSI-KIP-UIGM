<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\App;
use RuntimeException;

class FileUploadService
{
    private const DOC_LABELS = [
        'ktp'     => 'KTP / Kartu Pelajar',
        'kk'      => 'Kartu Keluarga (KK)',
        'ijazah'  => 'Ijazah / SKL',
        'rapor'   => 'Rapor Semester Terakhir',
        'sktm'    => 'SKTM / Data DTKS',
    ];

    public static function labels(): array
    {
        return self::DOC_LABELS;
    }

    public static function requiredTypes(): array
    {
        return array_keys(self::DOC_LABELS);
    }

    /**
     * @return array{file_path: string, file_name: string, file_size: int, mime_type: string}
     */
    public static function store(array $file, int $pengajuanId, string $jenis): array
    {
        if (!isset(self::DOC_LABELS[$jenis])) {
            throw new RuntimeException('Jenis dokumen tidak valid.');
        }

        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            throw new RuntimeException('Tidak ada file yang diupload.');
        }

        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Upload gagal. Kode error: ' . ($file['error'] ?? 'unknown'));
        }

        $config = App::config('upload');
        $maxSize = (int) ($config['max_size'] ?? 2097152);
        $allowed = $config['allowed'] ?? ['pdf', 'jpg', 'jpeg', 'png'];

        if (($file['size'] ?? 0) > $maxSize) {
            throw new RuntimeException('Ukuran file maksimal 2 MB.');
        }

        $originalName = (string) ($file['name'] ?? 'dokumen');
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed, true)) {
            throw new RuntimeException('Format file tidak diizinkan. Gunakan: ' . implode(', ', $allowed));
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']) ?: 'application/octet-stream';
        $allowedMimes = [
            'pdf'  => ['application/pdf'],
            'jpg'  => ['image/jpeg'],
            'jpeg' => ['image/jpeg'],
            'png'  => ['image/png'],
        ];

        if (!in_array($mime, $allowedMimes[$ext] ?? [], true)) {
            throw new RuntimeException('Tipe file tidak sesuai ekstensi.');
        }

        $baseDir = rtrim((string) $config['path'], '/') . '/' . $pengajuanId;
        if (!is_dir($baseDir) && !mkdir($baseDir, 0755, true) && !is_dir($baseDir)) {
            throw new RuntimeException('Gagal membuat folder upload.');
        }

        $storedName = $jenis . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
        $fullPath = $baseDir . '/' . $storedName;

        if (!move_uploaded_file($file['tmp_name'], $fullPath)) {
            throw new RuntimeException('Gagal menyimpan file.');
        }

        return [
            'file_path'  => 'uploads/' . $pengajuanId . '/' . $storedName,
            'file_name'  => $originalName,
            'file_size'  => (int) $file['size'],
            'mime_type'  => $mime,
        ];
    }

    public static function deleteFile(string $relativePath): void
    {
        $full = dirname(__DIR__, 2) . '/storage/' . ltrim($relativePath, '/');
        if (is_file($full)) {
            unlink($full);
        }
    }
}
