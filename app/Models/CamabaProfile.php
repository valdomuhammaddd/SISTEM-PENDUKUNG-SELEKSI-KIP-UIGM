<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class CamabaProfile
{
    /** @param array<string, mixed> $data */
    public static function create(int $userId, array $data): int
    {
        $stmt = Database::getConnection()->prepare(
            'INSERT INTO camaba_profiles (
                user_id, nama_lengkap, nik, no_kk, tempat_lahir, tanggal_lahir,
                no_hp, email, alamat, asal_sekolah, tahun_lulus,
                program_studi, jalur_masuk
            ) VALUES (
                :user_id, :nama_lengkap, :nik, :no_kk, :tempat_lahir, :tanggal_lahir,
                :no_hp, :email, :alamat, :asal_sekolah, :tahun_lulus,
                :program_studi, :jalur_masuk
            )'
        );

        $stmt->execute([
            'user_id'       => $userId,
            'nama_lengkap'  => $data['nama_lengkap'],
            'nik'           => $data['nik'],
            'no_kk'         => $data['no_kk'] ?: null,
            'tempat_lahir'  => $data['tempat_lahir'] ?: null,
            'tanggal_lahir' => $data['tanggal_lahir'] ?: null,
            'no_hp'         => $data['no_hp'] ?: null,
            'email'         => $data['email'] ?: null,
            'alamat'        => $data['alamat'] ?: null,
            'asal_sekolah'  => $data['asal_sekolah'] ?: null,
            'tahun_lulus'   => $data['tahun_lulus'] ?: null,
            'program_studi' => $data['program_studi'] ?: null,
            'jalur_masuk'   => $data['jalur_masuk'] ?: null,
        ]);

        return (int) Database::getConnection()->lastInsertId();
    }

    public static function findByUserId(int $userId): ?array
    {
        $stmt = Database::getConnection()->prepare(
            'SELECT * FROM camaba_profiles WHERE user_id = :user_id LIMIT 1'
        );
        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    /** @param array<string, mixed> $data */
    public static function update(int $userId, array $data): void
    {
        $stmt = Database::getConnection()->prepare(
            'UPDATE camaba_profiles SET
                nama_lengkap = :nama_lengkap, nik = :nik, no_kk = :no_kk,
                tempat_lahir = :tempat_lahir, tanggal_lahir = :tanggal_lahir,
                jenis_kelamin = :jenis_kelamin, agama = :agama,
                no_hp = :no_hp, email = :email, alamat = :alamat,
                asal_sekolah = :asal_sekolah, npsn_sekolah = :npsn_sekolah,
                tahun_lulus = :tahun_lulus, jurusan = :jurusan,
                program_studi = :program_studi
             WHERE user_id = :user_id'
        );

        $stmt->execute([
            'user_id'       => $userId,
            'nama_lengkap'  => $data['nama_lengkap'],
            'nik'           => $data['nik'],
            'no_kk'         => $data['no_kk'] ?: null,
            'tempat_lahir'  => $data['tempat_lahir'] ?: null,
            'tanggal_lahir' => $data['tanggal_lahir'] ?: null,
            'jenis_kelamin' => $data['jenis_kelamin'] ?: null,
            'agama'         => $data['agama'] ?: null,
            'no_hp'         => $data['no_hp'] ?: null,
            'email'         => $data['email'] ?: null,
            'alamat'        => $data['alamat'] ?: null,
            'asal_sekolah'  => $data['asal_sekolah'] ?: null,
            'npsn_sekolah'  => $data['npsn_sekolah'] ?: null,
            'tahun_lulus'   => $data['tahun_lulus'] ?: null,
            'jurusan'       => $data['jurusan'] ?: null,
            'program_studi' => $data['program_studi'] ?: null,
        ]);
    }
}
