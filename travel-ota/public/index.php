<?php

declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

use App\Controllers\BookingController;
use App\Controllers\HomeController;
use App\Controllers\PackageController;

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

switch (true) {
    case $uri === '/':
        (new HomeController())->index();
        break;
    case $uri === '/packages':
        (new PackageController())->index();
        break;
    case preg_match('#^/packages/([a-z0-9-]+)$#', $uri, $matches) === 1:
        (new PackageController())->show($matches[1]);
        break;
    case $uri === '/bookings' && $_SERVER['REQUEST_METHOD'] === 'POST':
        (new BookingController())->store();
        break;
    default:
        http_response_code(404);
        echo 'Page not found';
}
