<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Base controller — render view & redirect helpers.
 */
abstract class Controller
{
    protected function view(string $view, array $data = [], string $layout = 'guest'): void
    {
        extract($data, EXTR_SKIP);

        $viewFile   = dirname(__DIR__, 2) . '/views/' . str_replace('.', '/', $view) . '.php';
        $layoutFile = dirname(__DIR__, 2) . '/views/layouts/' . $layout . '.php';

        if (!is_file($viewFile)) {
            throw new \RuntimeException("View tidak ditemukan: {$view}");
        }

        ob_start();
        require $viewFile;
        $content = ob_get_clean() ?: '';

        if (is_file($layoutFile)) {
            require $layoutFile;
            return;
        }

        echo $content;
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . App::url($path));
        exit;
    }

    protected function back(): never
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? App::url('/login');
        header('Location: ' . $referer);
        exit;
    }

    /** @return array<string, mixed> */
    protected function input(): array
    {
        return array_merge($_GET, $_POST);
    }

    protected function inputString(string $key, string $default = ''): string
    {
        $value = $this->input()[$key] ?? $default;
        return is_string($value) ? trim($value) : $default;
    }
}
