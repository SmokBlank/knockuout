<?php
// Configuración de la aplicación
define('APP', __DIR__ . '/..');
define('BASE_URL', '/martial-arts-academy/public');

// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'martial_arts_academy');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Configuración de la aplicación
define('APP_NAME', 'Academia de Artes Marciales');
define('APP_VERSION', '1.0.0');

// Incluir clases core
require_once APP . '/core/Database.php';
require_once APP . '/core/Router.php';
require_once APP . '/core/Session.php';
require_once APP . '/core/Middleware.php';  // ← AÑADIR ESTA LÍNEA

// Iniciar sesión usando la clase Session
Session::start();
?>