<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Middleware\AuthMiddleware;
use App\Models\User;
use App\Models\CamabaProfile;

class AuthController extends Controller
{
    public function showLogin(): void
    {
        AuthMiddleware::guestOnly();

        $this->view('auth.login', [
            'title' => 'Masuk ke Sistem',
            'error' => Session::getFlash('error'),
            'success' => Session::getFlash('success'),
        ]);
    }

    public function login(): void
    {
        AuthMiddleware::guestOnly();

        $username = $this->inputString('username');
        $password = $this->inputString('password');

        if ($username === '' || $password === '') {
            Session::flash('error', 'Username/NIM dan password wajib diisi.');
            $this->redirect('/login');
        }

        $user = User::findByUsername($username);

        if ($user === null || !User::verifyPassword($password, $user['password'])) {
            Session::flash('error', 'Username/NIM atau password salah.');
            $this->redirect('/login');
        }

        $this->setUserSession($user);
        Session::flash('success', 'Login berhasil. Selamat datang!');
        AuthMiddleware::redirectToDashboard();
    }

    public function demoLogin(): void
    {
        AuthMiddleware::guestOnly();

        $role = $this->inputString('role');
        $demoMap = [
            'camaba'      => '2024001',
            'petugas_kip' => 'petugas',
            'bimawa'      => 'bimawa',
        ];

        if (!isset($demoMap[$role])) {
            Session::flash('error', 'Role demo tidak valid.');
            $this->redirect('/login');
        }

        $user = User::findByUsername($demoMap[$role]);

        if ($user === null) {
            Session::flash('error', 'Akun demo belum tersedia. Jalankan seed demo users.');
            $this->redirect('/login');
        }

        $this->setUserSession($user);
        Session::flash('success', 'Demo login sebagai ' . str_replace('_', ' ', $role) . '.');
        AuthMiddleware::redirectToDashboard();
    }

    public function showRegister(): void
    {
        AuthMiddleware::guestOnly();

        $this->view('auth.register', [
            'title' => 'Pendaftaran Akun Camaba',
            'error' => Session::getFlash('error'),
            'old' => Session::getFlash('old') ?? [],
            'programStudi' => ['Sistem Informasi', 'Teknik Informatika', 'Manajemen', 'Akuntansi'],
            'jalurMasuk' => ['SNBP', 'SNBT', 'Mandiri', 'Prestasi'],
        ]);
    }

    public function register(): void
    {
        AuthMiddleware::guestOnly();

        $data = [
            'nama_lengkap'  => $this->inputString('nama_lengkap'),
            'nik'           => $this->inputString('nik'),
            'no_kk'         => $this->inputString('no_kk'),
            'tempat_lahir'  => $this->inputString('tempat_lahir'),
            'tanggal_lahir' => $this->inputString('tanggal_lahir'),
            'no_hp'         => $this->inputString('no_hp'),
            'email'         => $this->inputString('email'),
            'alamat'        => $this->inputString('alamat'),
            'asal_sekolah'  => $this->inputString('asal_sekolah'),
            'tahun_lulus'   => $this->inputString('tahun_lulus'),
            'program_studi' => $this->inputString('program_studi'),
            'jalur_masuk'   => $this->inputString('jalur_masuk'),
            'password'      => $this->inputString('password'),
            'password_confirm' => $this->inputString('password_confirm'),
        ];

        $errors = $this->validateRegistration($data);

        if ($errors !== []) {
            Session::flash('error', implode(' ', $errors));
            Session::flash('old', $data);
            $this->redirect('/register');
        }

        $nim = User::generateNim();

        try {
            User::createCamaba(
                [
                    'username' => $nim,
                    'password' => User::hashPassword($data['password']),
                ],
                $data
            );
        } catch (\Throwable $e) {
            Session::flash('error', 'Registrasi gagal. Silakan coba lagi.');
            Session::flash('old', $data);
            $this->redirect('/register');
        }

        Session::flash('success', "Registrasi berhasil! NIM Anda: {$nim}. Silakan login.");
        $this->redirect('/login');
    }

    public function logout(): void
    {
        Session::destroy();
        Session::start();
        Session::flash('success', 'Anda telah logout.');
        $this->redirect('/login');
    }

    /** @param array<string, mixed> $user */
    private function setUserSession(array $user): void
    {
        Session::set('user_id', (int) $user['id']);
        Session::set('username', $user['username']);
        Session::set('role', $user['role']);
        Session::set('nama', $user['nama_lengkap'] ?? $user['username']);
    }

    /** @param array<string, string> $data @return list<string> */
    private function validateRegistration(array $data): array
    {
        $errors = [];
        $required = [
            'nama_lengkap' => 'Nama lengkap',
            'nik' => 'NIK',
            'no_kk' => 'No. KK',
            'tempat_lahir' => 'Tempat lahir',
            'tanggal_lahir' => 'Tanggal lahir',
            'no_hp' => 'No. HP',
            'email' => 'Email',
            'alamat' => 'Alamat',
            'asal_sekolah' => 'Asal sekolah',
            'tahun_lulus' => 'Tahun lulus',
            'program_studi' => 'Program studi',
            'jalur_masuk' => 'Jalur masuk',
            'password' => 'Password',
        ];

        foreach ($required as $field => $label) {
            if ($data[$field] === '') {
                $errors[] = "{$label} wajib diisi.";
            }
        }

        if (strlen($data['nik']) !== 16 || !ctype_digit($data['nik'])) {
            $errors[] = 'NIK harus 16 digit angka.';
        }

        if ($data['no_kk'] !== '' && (strlen($data['no_kk']) !== 16 || !ctype_digit($data['no_kk']))) {
            $errors[] = 'No. KK harus 16 digit angka.';
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Format email tidak valid.';
        }

        if (strlen($data['password']) < 8) {
            $errors[] = 'Password minimal 8 karakter.';
        }

        if ($data['password'] !== $data['password_confirm']) {
            $errors[] = 'Konfirmasi password tidak cocok.';
        }

        if (User::nikExists($data['nik'])) {
            $errors[] = 'NIK sudah terdaftar.';
        }

        if (User::emailExists($data['email'])) {
            $errors[] = 'Email sudah terdaftar.';
        }

        return $errors;
    }
}
