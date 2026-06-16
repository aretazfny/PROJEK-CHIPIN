<?php

// Definisikan root path project
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH',  ROOT_PATH . '/app');

// Load konfigurasi utama
require_once ROOT_PATH . '/config/app.php';

// Load Core
require_once APP_PATH . '/Core/Router.php';

// Jalankan Router
$router = new Router();
require_once ROOT_PATH . '/config/routes.php';
$router->dispatch();