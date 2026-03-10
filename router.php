<?php
// Router for PHP built-in server (must be used with: php -S localhost:8000 router.php)
$requested_file = __DIR__ . $_SERVER['REQUEST_URI'];

// If it's a real file or directory, serve it
if (is_file($requested_file) || is_dir($requested_file)) {
    return false;
}

// Otherwise, route to index.php
require __DIR__ . '/index.php';
