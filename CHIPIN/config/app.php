<?php

// ── Environment ──────────────────────────────────────────────
define('APP_NAME',    'ChipIN');
define('APP_URL',     'http://localhost/CHIPIN/public');
define('APP_ENV',     'development'); // ganti 'production' saat deploy

// ── Session ──────────────────────────────────────────────────
define('SESSION_NAME',    'chipin_session');
define('SESSION_LIFETIME', 60 * 60 * 24 * 30); // 30 hari

// ── Upload ───────────────────────────────────────────────────
define('UPLOAD_PATH', ROOT_PATH . '/public/uploads/');
define('UPLOAD_URL',  APP_URL   . '/uploads/');
define('MAX_FILE_SIZE', 2 * 1024 * 1024); // 2MB

// ── Timezone ─────────────────────────────────────────────────
date_default_timezone_set('Asia/Jakarta');

// ── Error reporting ──────────────────────────────────────────
if (APP_ENV === 'development') {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}

// ── Mulai session ────────────────────────────────────────────
ini_set('session.name', SESSION_NAME);
ini_set('session.gc_maxlifetime', SESSION_LIFETIME);
session_start();