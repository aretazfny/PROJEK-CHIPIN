<?php

class Middleware
{
    public static function run(string $name): void
    {
        match($name) {
            'auth'  => self::auth(),
            'guest' => self::guest(),
            default => null,
        };
    }

    // ── Harus sudah login ────────────────────────────────────
    private static function auth(): void
    {
        if (empty($_SESSION['user_id'])) {
            $_SESSION['intended_url'] = $_SERVER['REQUEST_URI'];
            header('Location: ' . APP_URL . '/login');
            exit;
        }
    }

    // ── Harus belum login (untuk halaman login/register) ─────
    private static function guest(): void
    {
        if (!empty($_SESSION['user_id'])) {
            header('Location: ' . APP_URL . '/dashboard');
            exit;
        }
    }
}