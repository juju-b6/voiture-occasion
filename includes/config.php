<?php
// Configuration de session AVANT session_start
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);

define('DB_HOST', 'localhost');
define('DB_NAME', 'voitures_occasion');
define('DB_USER', 'root');
define('DB_PASS', 'testprojetphp');

define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', '/voitures-occasion/uploads/');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}