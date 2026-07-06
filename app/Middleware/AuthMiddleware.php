<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\App;
use App\Core\Session;

/**
 * Guard autentikasi & otorisasi berbasis role.
 */
class AuthMiddleware
{
    public static function guestOnly(): void
    {
        Session::start();

        if (self::check()) {
            self::redirectToDashboard();
        }
    }

    public static function requireAuth(): void
    {
        Session::start();

        if (!self::check()) {
            Session::flash('error', 'Silakan login terlebih dahulu.');
            header('Location: ' . App::url('/login'));
            exit;
        }
    }

    /** @param string ...$roles */
    public static function requireRole(string ...$roles): void
    {
        self::requireAuth();

        $userRole = (string) Session::get('role', '');

        if (!in_array($userRole, $roles, true)) {
            http_response_code(403);
            Session::flash('error', 'Anda tidak memiliki akses ke halaman ini.');
            self::redirectToDashboard();
        }
    }

    public static function check(): bool
    {
        return Session::has('user_id') && Session::has('role');
    }

    public static function role(): ?string
    {
        $role = Session::get('role');
        return is_string($role) ? $role : null;
    }

    public static function userId(): ?int
    {
        $id = Session::get('user_id');
        return is_numeric($id) ? (int) $id : null;
    }

    public static function redirectToDashboard(): never
    {
        $role = self::role();

        $map = [
            'camaba'      => '/camaba/dashboard',
            'petugas_kip' => '/petugas/dashboard',
            'bimawa'      => '/bimawa/dashboard',
        ];

        $path = $map[$role] ?? '/login';
        header('Location: ' . App::url($path));
        exit;
    }
}
