<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Kriteria
{
    public static function all(): array
    {
        return Database::getConnection()
            ->query('SELECT * FROM kriteria ORDER BY urutan ASC')
            ->fetchAll();
    }

    public static function findByKode(string $kode): ?array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT * FROM kriteria WHERE kode = :kode LIMIT 1'
        );
        $stmt->execute(['kode' => $kode]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public static function subkriteriaByKode(string $kode): array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT s.* FROM subkriteria s
             JOIN kriteria k ON k.id = s.kriteria_id
             WHERE k.kode = :kode
             ORDER BY s.rating DESC'
        );
        $stmt->execute(['kode' => $kode]);

        return $stmt->fetchAll();
    }

    public static function updateBobot(int $id, float $bobot): void
    {
        $stmt = Database::getConnection()->prepare(
            'UPDATE kriteria SET bobot = :bobot WHERE id = :id'
        );
        $stmt->execute(['id' => $id, 'bobot' => $bobot]);
    }

    public static function totalBobot(): float
    {
        return (float) Database::getConnection()
            ->query('SELECT COALESCE(SUM(bobot), 0) FROM kriteria')
            ->fetchColumn();
    }

    public static function findById(int $id): ?array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT * FROM kriteria WHERE id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }
}
