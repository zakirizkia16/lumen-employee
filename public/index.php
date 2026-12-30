<?php
// Native PHP sessions: Lumen does not enable Laravel's web session stack by default.
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
    'path' => '/',
]);
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$app = require __DIR__ . '/../bootstrap/app.php';
$app->run();
