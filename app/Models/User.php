<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class User
{
    public static function findByUsername(string $username): ?array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT u.*, cp.nama_lengkap
             FROM users u
             LEFT JOIN camaba_profiles cp ON cp.user_id = u.id
             WHERE u.username = :username AND u.is_active = 1
             LIMIT 1'
        );
        $stmt->execute(['username' => $username]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public static function findById(int $id): ?array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT u.*, cp.nama_lengkap
             FROM users u
             LEFT JOIN camaba_profiles cp ON cp.user_id = u.id
             WHERE u.id = :id AND u.is_active = 1
             LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public static function usernameExists(string $username): bool
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT 1 FROM users WHERE username = :username LIMIT 1'
        );
        $stmt->execute(['username' => $username]);

        return (bool) $stmt->fetchColumn();
    }

    public static function emailExists(string $email): bool
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT 1 FROM camaba_profiles WHERE email = :email LIMIT 1'
        );
        $stmt->execute(['email' => $email]);

        return (bool) $stmt->fetchColumn();
    }

    public static function nikExists(string $nik): bool
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT 1 FROM camaba_profiles WHERE nik = :nik LIMIT 1'
        );
        $stmt->execute(['nik' => $nik]);

        return (bool) $stmt->fetchColumn();
    }

    public static function generateNim(): string
    {
        $pdo = Database::getConnection();
        $prefix = date('Y');
        $stmt = $pdo->prepare(
            "SELECT MAX(CAST(username AS UNSIGNED)) AS max_nim
             FROM users
             WHERE role = 'camaba' AND username REGEXP :pattern"
        );
        $stmt->execute(['pattern' => '^' . $prefix . '[0-9]{3}$']);
        $max = (int) ($stmt->fetchColumn() ?: 0);

        if ($max === 0) {
            return $prefix . '001';
        }

        return (string) ($max + 1);
    }

    /** @param array<string, mixed> $userData */
    public static function createCamaba(array $userData, array $profileData): int
    {
        $pdo = Database::getConnection();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password, role) VALUES (:username, :password, :role)'
            );
            $stmt->execute([
                'username' => $userData['username'],
                'password' => $userData['password'],
                'role'     => 'camaba',
            ]);

            $userId = (int) $pdo->lastInsertId();

            CamabaProfile::create($userId, $profileData);

            $pdo->commit();
            return $userId;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function verifyPassword(string $plain, string $hash): bool
    {
        return password_verify($plain, $hash);
    }

    public static function hashPassword(string $plain): string
    {
        return password_hash($plain, PASSWORD_BCRYPT);
    }
}
