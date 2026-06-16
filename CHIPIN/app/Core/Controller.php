<?php

class Controller
{
    // ── Render view ──────────────────────────────────────────
    protected function view(string $path, array $data = [], string $layout = 'main'): void
    {
        // Ekstrak data agar bisa dipakai langsung di view
        extract($data);

        $viewFile = APP_PATH . '/Views/' . $path . '.php';

        if (!file_exists($viewFile)) {
            die("View tidak ditemukan: {$path}");
        }

        // Tangkap output view
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        // Load layout yang membungkus view
        $layoutFile = APP_PATH . '/Views/layouts/' . $layout . '.php';

        if (!file_exists($layoutFile)) {
            die("Layout tidak ditemukan: {$layout}");
        }

        require $layoutFile;
    }

    // ── Render view tanpa layout (untuk halaman publik/auth) ─
    protected function viewOnly(string $path, array $data = []): void
    {
        extract($data);

        $viewFile = APP_PATH . '/Views/' . $path . '.php';

        if (!file_exists($viewFile)) {
            die("View tidak ditemukan: {$path}");
        }

        require $viewFile;
    }

    // ── Redirect ─────────────────────────────────────────────
    protected function redirect(string $path): void
    {
        header('Location: ' . APP_URL . $path);
        exit;
    }

    // ── JSON response (untuk AJAX) ───────────────────────────
    protected function json(array $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    // ── Ambil data POST dengan sanitasi ─────────────────────
    protected function input(string $key, mixed $default = null): mixed
    {
        $value = $_POST[$key] ?? $_GET[$key] ?? $default;
        return is_string($value) ? trim(htmlspecialchars($value)) : $value;
    }

    // ── Cek apakah request adalah POST ──────────────────────
    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    // ── Flash message (simpan ke session) ───────────────────
    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = [
            'type'    => $type,   // 'success' | 'error' | 'info'
            'message' => $message,
        ];
    }

    // ── Ambil dan hapus flash message ────────────────────────
    protected function getFlash(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }
}