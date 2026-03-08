<?php

declare(strict_types=1);

session_start();

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (strpos($class, $prefix) !== 0) {
        return;
    }
    $file = __DIR__ . '/' . str_replace('App\\', '', $class);
    $file = str_replace('\\', '/', $file) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

require __DIR__ . '/helpers/security.php';
