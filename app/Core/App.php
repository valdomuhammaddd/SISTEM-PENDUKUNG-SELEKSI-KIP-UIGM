<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Application bootstrap — loads config, timezone, autoloader.
 */
class App
{
    private static bool $booted = false;

    public static function boot(): void
    {
        if (self::$booted) {
            return;
        }

        $config = require dirname(__DIR__, 2) . '/config/app.php';

        date_default_timezone_set($config['timezone']);

        if (!$config['debug']) {
            ini_set('display_errors', '0');
            error_reporting(0);
        }

        spl_autoload_register(static function (string $class): void {
            $prefix = 'App\\';
            if (!str_starts_with($class, $prefix)) {
                return;
            }

            $relative = str_replace('\\', DIRECTORY_SEPARATOR, substr($class, strlen($prefix)));
            $file = dirname(__DIR__) . DIRECTORY_SEPARATOR . $relative . '.php';

            if (is_file($file)) {
                require $file;
            }
        });

        self::$booted = true;
    }

    public static function config(string $key, mixed $default = null): mixed
    {
        static $config = null;
        $config ??= require dirname(__DIR__, 2) . '/config/app.php';

        return $config[$key] ?? $default;
    }

    /** Base URL path saat diakses via subfolder (MAMP htdocs). */
    public static function basePath(): string
    {
        $configured = self::config('base_path');
        if (is_string($configured) && $configured !== '') {
            return rtrim($configured, '/');
        }

        $script = dirname($_SERVER['SCRIPT_NAME'] ?? '/');
        return rtrim(str_replace('\\', '/', $script), '/') ?: '';
    }

    public static function url(string $path = ''): string
    {
        $base = rtrim((string) self::config('base_url'), '/');
        $path = '/' . ltrim($path, '/');

        if (self::config('use_query_router')) {
            if ($path === '/') {
                return $base . '/index.php';
            }

            return $base . '/index.php?url=' . ltrim($path, '/');
        }

        return $base . ($path === '/' ? '' : $path);
    }

    /** URL untuk asset statis (CSS, JS, gambar). */
    public static function asset(string $path): string
    {
        $base = rtrim((string) self::config('base_url'), '/');
        return $base . '/' . ltrim($path, '/');
    }
}
